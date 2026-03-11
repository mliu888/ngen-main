#!/bin/bash
# ============================================================
#  deploy-site.sh — Deploy a new Russell Tire Laravel instance
#  Usage: bash deploy-site.sh
# ============================================================

set -e

# ─── SERVER CONFIG — edit these for your server ─────────────
SITES_DIR="/var/www"
APACHE_CONF_DIR="/etc/apache2/sites-available"
MYSQL_ROOT_USER="root"
MYSQL_ROOT_PASS=""          # leave blank to be prompted
MYSQL_HOST="127.0.0.1"
MYSQL_PORT="3306"
WEB_USER="www-data"         # Apache runs as this user (www-data on Ubuntu/Debian)
PHP_BIN="php"
COMPOSER_BIN="composer"
CERTBOT_EMAIL="admin@russeltire.com"
# ────────────────────────────────────────────────────────────

# Source dir = directory this script lives in (the Laravel app root)
SOURCE_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

# ─── Colors ─────────────────────────────────────────────────
RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'
CYAN='\033[0;36m'; BOLD='\033[1m'; RESET='\033[0m'

hr() { echo -e "${CYAN}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${RESET}"; }
info()    { echo -e "${CYAN}[INFO]${RESET}  $*"; }
success() { echo -e "${GREEN}[OK]${RESET}    $*"; }
warn()    { echo -e "${YELLOW}[WARN]${RESET}  $*"; }
error()   { echo -e "${RED}[ERROR]${RESET} $*"; exit 1; }
step()    { echo -e "\n${BOLD}${CYAN}[$1/$TOTAL_STEPS]${RESET} $2"; }
TOTAL_STEPS=7

# ─── Prompt helpers ─────────────────────────────────────────
ask() {
  local prompt="$1" default="$2" var_name="$3"
  if [[ -n "$default" ]]; then
    read -rp "$(echo -e "${BOLD}${prompt}${RESET} [${default}]: ")" input
    eval "$var_name=\"${input:-$default}\""
  else
    read -rp "$(echo -e "${BOLD}${prompt}${RESET}: ")" input
    eval "$var_name=\"$input\""
  fi
}

ask_password() {
  local prompt="$1" var_name="$2"
  read -rsp "$(echo -e "${BOLD}${prompt}${RESET}: ")" input; echo
  eval "$var_name=\"$input\""
}

# ─── Root check ─────────────────────────────────────────────
if [[ $EUID -ne 0 ]]; then
  warn "Not running as root — will use sudo for system commands."
  SUDO="sudo"
else
  SUDO=""
fi

# ─── Gather input ───────────────────────────────────────────
hr
echo -e "${BOLD}  Russell Tire — New Site Deployment${RESET}"
hr
echo ""

ask "Subdomain name (e.g. client1, eastside, downtown)" "" SUBDOMAIN
[[ -z "$SUBDOMAIN" ]] && error "Subdomain cannot be empty."

ask "Base domain" "russeltire.com" BASE_DOMAIN
FULL_DOMAIN="${SUBDOMAIN}.${BASE_DOMAIN}"

# Database credentials derived from subdomain
SAFE_NAME="${SUBDOMAIN//-/_}"   # hyphens → underscores
SAFE_NAME="${SAFE_NAME//\./_}"  # dots → underscores
DB_NAME="rt_${SAFE_NAME}"
DB_USER="rt_${SAFE_NAME}"
DB_PASS=$(openssl rand -base64 18 | tr -dc 'a-zA-Z0-9' | head -c 20)

SITE_DIR="${SITES_DIR}/${FULL_DOMAIN}"

# MySQL root password
if [[ -z "$MYSQL_ROOT_PASS" ]]; then
  ask_password "MySQL root password" MYSQL_ROOT_PASS
fi

# Confirm
echo ""
hr
echo -e "  ${BOLD}Review deployment plan:${RESET}"
echo -e "  Site URL   : ${GREEN}https://${FULL_DOMAIN}${RESET}"
echo -e "  Directory  : ${SITE_DIR}"
echo -e "  Database   : ${DB_NAME}"
echo -e "  DB User    : ${DB_USER}"
echo -e "  Source     : ${SOURCE_DIR}"
hr
echo ""
read -rp "$(echo -e "${BOLD}Proceed? [y/N]:${RESET} ")" CONFIRM
[[ "$CONFIRM" =~ ^[Yy]$ ]] || { echo "Aborted."; exit 0; }

# ─── Pre-flight checks ──────────────────────────────────────
command -v "$PHP_BIN"      >/dev/null 2>&1 || error "PHP not found at '${PHP_BIN}'"
command -v "$COMPOSER_BIN" >/dev/null 2>&1 || error "Composer not found at '${COMPOSER_BIN}'"
command -v mysql           >/dev/null 2>&1 || error "mysql client not found"
command -v certbot         >/dev/null 2>&1 || error "certbot not found — install with: sudo apt install certbot python3-certbot-apache"

if [[ -d "$SITE_DIR" ]]; then
  warn "Directory ${SITE_DIR} already exists."
  read -rp "$(echo -e "${YELLOW}Overwrite? [y/N]:${RESET} ")" OW
  [[ "$OW" =~ ^[Yy]$ ]] || { echo "Aborted."; exit 0; }
fi

# ─── 1. Copy files ──────────────────────────────────────────
step 1 "Copying Laravel files to ${SITE_DIR}"
$SUDO mkdir -p "$SITE_DIR"
$SUDO rsync -a \
  --exclude='.git' \
  --exclude='node_modules' \
  --exclude='vendor' \
  --exclude='.env' \
  --exclude='storage/logs/*.log' \
  --exclude='storage/framework/cache/data' \
  --exclude='storage/framework/sessions/*' \
  --exclude='storage/framework/views/*' \
  --exclude='deploy-site.sh' \
  "${SOURCE_DIR}/" "${SITE_DIR}/"
success "Files copied."

# ─── 2. Create .env ─────────────────────────────────────────
step 2 "Creating .env"
ENV_SOURCE="${SOURCE_DIR}/.env.example"
[[ -f "$ENV_SOURCE" ]] || ENV_SOURCE="${SOURCE_DIR}/.env"
[[ -f "$ENV_SOURCE" ]] || error ".env.example not found in ${SOURCE_DIR}"

$SUDO cp "$ENV_SOURCE" "${SITE_DIR}/.env"
$SUDO sed -i \
  -e "s|APP_NAME=.*|APP_NAME=\"Russell Tire - ${SUBDOMAIN}\"|" \
  -e "s|APP_ENV=.*|APP_ENV=production|" \
  -e "s|APP_DEBUG=.*|APP_DEBUG=false|" \
  -e "s|APP_URL=.*|APP_URL=https://${FULL_DOMAIN}|" \
  -e "s|DB_HOST=.*|DB_HOST=${MYSQL_HOST}|" \
  -e "s|DB_PORT=.*|DB_PORT=${MYSQL_PORT}|" \
  -e "s|DB_DATABASE=.*|DB_DATABASE=${DB_NAME}|" \
  -e "s|DB_USERNAME=.*|DB_USERNAME=${DB_USER}|" \
  -e "s|DB_PASSWORD=.*|DB_PASSWORD=${DB_PASS}|" \
  "${SITE_DIR}/.env"
success ".env created."

# ─── 3. Composer install ────────────────────────────────────
step 3 "Installing Composer dependencies (no-dev)"
$SUDO bash -c "cd '${SITE_DIR}' && ${COMPOSER_BIN} install --no-dev --optimize-autoloader --no-interaction --quiet"
success "Composer done."

# ─── 4. Laravel setup ───────────────────────────────────────
step 4 "Configuring Laravel (key, storage, permissions)"

# App key
$SUDO bash -c "cd '${SITE_DIR}' && ${PHP_BIN} artisan key:generate --force"

# Ensure storage dirs exist
$SUDO mkdir -p "${SITE_DIR}/storage/app/public"
$SUDO mkdir -p "${SITE_DIR}/storage/framework/"{cache/data,sessions,views}
$SUDO mkdir -p "${SITE_DIR}/storage/logs"
$SUDO mkdir -p "${SITE_DIR}/bootstrap/cache"

# Permissions
$SUDO chown -R "${WEB_USER}:${WEB_USER}" "${SITE_DIR}/storage" "${SITE_DIR}/bootstrap/cache"
$SUDO chmod -R 775 "${SITE_DIR}/storage" "${SITE_DIR}/bootstrap/cache"

# Storage symlink
$SUDO bash -c "cd '${SITE_DIR}' && ${PHP_BIN} artisan storage:link --force"

success "Laravel configured."

# ─── 5. Database ────────────────────────────────────────────
step 5 "Creating database '${DB_NAME}' and user '${DB_USER}'"
MYSQL="mysql -u${MYSQL_ROOT_USER} -p${MYSQL_ROOT_PASS} -h${MYSQL_HOST} --port=${MYSQL_PORT}"

$SUDO bash -c "${MYSQL} -e \"
  CREATE DATABASE IF NOT EXISTS \\\`${DB_NAME}\\\`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
  GRANT ALL PRIVILEGES ON \\\`${DB_NAME}\\\`.* TO '${DB_USER}'@'localhost';
  FLUSH PRIVILEGES;
\"" || error "Database setup failed. Check your MySQL root password."

info "Running migrations..."
$SUDO bash -c "cd '${SITE_DIR}' && ${PHP_BIN} artisan migrate --force"
success "Database ready."

# ─── 6. Apache vhost ────────────────────────────────────────
step 6 "Creating Apache vhost for ${FULL_DOMAIN}"
CONF_FILE="${APACHE_CONF_DIR}/${FULL_DOMAIN}.conf"

$SUDO bash -c "cat > '${CONF_FILE}' << 'APACHECONF'
<VirtualHost *:80>
    ServerName ${FULL_DOMAIN}
    DocumentRoot ${SITE_DIR}/public

    <Directory ${SITE_DIR}/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog  \${APACHE_LOG_DIR}/${FULL_DOMAIN}-error.log
    CustomLog \${APACHE_LOG_DIR}/${FULL_DOMAIN}-access.log combined
</VirtualHost>
APACHECONF"

$SUDO a2enmod rewrite >/dev/null 2>&1 || true
$SUDO a2ensite "${FULL_DOMAIN}.conf"
$SUDO systemctl reload apache2
success "Apache vhost enabled."

# ─── 7. SSL ─────────────────────────────────────────────────
step 7 "Obtaining SSL certificate via Let's Encrypt"
$SUDO certbot --apache \
  -d "${FULL_DOMAIN}" \
  --non-interactive \
  --agree-tos \
  -m "${CERTBOT_EMAIL}" \
  --redirect \
  --quiet
success "SSL certificate installed."

# ─── Done ───────────────────────────────────────────────────
echo ""
hr
echo -e "  ${GREEN}${BOLD}Deployment complete!${RESET}"
hr
echo -e "  ${BOLD}URL       :${RESET} https://${FULL_DOMAIN}"
echo -e "  ${BOLD}Directory :${RESET} ${SITE_DIR}"
echo -e "  ${BOLD}DB Name   :${RESET} ${DB_NAME}"
echo -e "  ${BOLD}DB User   :${RESET} ${DB_USER}"
echo -e "  ${BOLD}DB Pass   :${RESET} ${DB_PASS}"
hr
echo ""

# Save credentials to a local file (server-side only)
CREDS_FILE="${SITE_DIR}/.deploy-info"
$SUDO bash -c "cat > '${CREDS_FILE}' << EOF
# Deploy info for ${FULL_DOMAIN} — $(date)
FULL_DOMAIN=${FULL_DOMAIN}
SITE_DIR=${SITE_DIR}
DB_NAME=${DB_NAME}
DB_USER=${DB_USER}
DB_PASS=${DB_PASS}
EOF"
$SUDO chmod 600 "${CREDS_FILE}"
info "Credentials saved to ${CREDS_FILE} (chmod 600)"
