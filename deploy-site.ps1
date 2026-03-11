# ==============================================================
#  deploy-site.ps1 — Deploy a new Russell Tire site on WAMP
#  Run from PowerShell as Administrator:
#    Right-click PowerShell > "Run as Administrator"
#    cd to your Laravel app folder, then:
#    .\deploy-site.ps1
# ==============================================================

# ─── CONFIG — edit these if your WAMP install differs ────────
$WampDir      = "C:\wamp64"
$WwwRoot      = "C:\wamp64\www"
$MysqlRootUser = "root"
$MysqlRootPass = ""        # leave blank to be prompted
$PhpBin       = "php"      # assumes php is in PATH via WAMP
$ComposerBin  = "composer" # assumes composer is in PATH
# ─────────────────────────────────────────────────────────────

# Source dir = folder this script lives in
$SourceDir = Split-Path -Parent $MyInvocation.MyCommand.Path

# ─── Admin check ─────────────────────────────────────────────
$isAdmin = ([Security.Principal.WindowsPrincipal][Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole(
    [Security.Principal.WindowsBuiltInRole]::Administrator
)
if (-not $isAdmin) {
    Write-Host ""
    Write-Host "  [ERROR] This script must run as Administrator." -ForegroundColor Red
    Write-Host "  Right-click PowerShell and choose 'Run as Administrator'." -ForegroundColor Yellow
    Write-Host ""
    exit 1
}

# ─── Auto-detect WAMP Apache + MySQL paths ───────────────────
$ApacheDirs = Get-ChildItem "$WampDir\bin\apache" -ErrorAction SilentlyContinue |
              Sort-Object Name -Descending
if (-not $ApacheDirs) {
    Write-Host "[ERROR] Could not find Apache in $WampDir\bin\apache" -ForegroundColor Red
    exit 1
}
$VhostsFile = "$($ApacheDirs[0].FullName)\conf\extra\httpd-vhosts.conf"

$MysqlDirs = Get-ChildItem "$WampDir\bin\mysql" -ErrorAction SilentlyContinue |
             Sort-Object Name -Descending
if (-not $MysqlDirs) {
    Write-Host "[ERROR] Could not find MySQL in $WampDir\bin\mysql" -ForegroundColor Red
    exit 1
}
$MysqlExe = "$($MysqlDirs[0].FullName)\bin\mysql.exe"

# ─── Helpers ─────────────────────────────────────────────────
function Hr   { Write-Host ("=" * 54) -ForegroundColor Cyan }
function Info ($msg)    { Write-Host "  [INFO]  $msg" -ForegroundColor Cyan }
function Ok   ($msg)    { Write-Host "  [OK]    $msg" -ForegroundColor Green }
function Warn ($msg)    { Write-Host "  [WARN]  $msg" -ForegroundColor Yellow }
function Err  ($msg)    { Write-Host "  [ERROR] $msg" -ForegroundColor Red; exit 1 }
function Step ($n, $msg){ Write-Host "`n  [$n/$TotalSteps] $msg" -ForegroundColor White }
$TotalSteps = 7

# ─── Gather input ────────────────────────────────────────────
Hr
Write-Host "  Russell Tire — New Site Deployment (WAMP)" -ForegroundColor White
Hr
Write-Host ""

$Subdomain = Read-Host "  Subdomain name (e.g. eastside, client1)"
if ([string]::IsNullOrWhiteSpace($Subdomain)) { Err "Subdomain cannot be empty." }

$BaseDomain = Read-Host "  Base domain [russeltire.com]"
if ([string]::IsNullOrWhiteSpace($BaseDomain)) { $BaseDomain = "russeltire.com" }

$FullDomain = "$Subdomain.$BaseDomain"

# Derive DB names (replace hyphens/dots with underscores)
$SafeName = $Subdomain -replace '[-\.]', '_'
$DbName   = "rt_$SafeName"
$DbUser   = "rt_$SafeName"
$DbPass   = -join ((65..90) + (97..122) + (48..57) | Get-Random -Count 20 | ForEach-Object {[char]$_})

$SiteDir  = "$WwwRoot\$FullDomain"

# MySQL root password
if ([string]::IsNullOrWhiteSpace($MysqlRootPass)) {
    $SecurePass = Read-Host "  MySQL root password" -AsSecureString
    $MysqlRootPass = [Runtime.InteropServices.Marshal]::PtrToStringAuto(
        [Runtime.InteropServices.Marshal]::SecureStringToBSTR($SecurePass)
    )
}

# Confirm
Write-Host ""
Hr
Write-Host "  Review deployment plan:" -ForegroundColor White
Write-Host "  Site URL   : http://$FullDomain" -ForegroundColor Green
Write-Host "  Directory  : $SiteDir"
Write-Host "  Database   : $DbName"
Write-Host "  DB User    : $DbUser"
Write-Host "  Source     : $SourceDir"
Hr
$Confirm = Read-Host "  Proceed? [y/N]"
if ($Confirm -notmatch '^[Yy]$') { Write-Host "  Aborted."; exit 0 }

# ─── Pre-flight checks ───────────────────────────────────────
if (-not (Test-Path $MysqlExe))    { Err "MySQL not found at: $MysqlExe" }
if (-not (Test-Path $VhostsFile))  { Err "Apache vhosts file not found at: $VhostsFile" }
if (-not (Get-Command $PhpBin -ErrorAction SilentlyContinue))       { Err "PHP not found in PATH. Open WAMP tray > PHP > Add PHP to PATH." }
if (-not (Get-Command $ComposerBin -ErrorAction SilentlyContinue))  { Err "Composer not found in PATH." }

if (Test-Path $SiteDir) {
    Warn "Directory $SiteDir already exists."
    $Ow = Read-Host "  Overwrite? [y/N]"
    if ($Ow -notmatch '^[Yy]$') { Write-Host "  Aborted."; exit 0 }
}

# ─── 1. Copy files ───────────────────────────────────────────
Step 1 "Copying files to $SiteDir"
New-Item -ItemType Directory -Force -Path $SiteDir | Out-Null
robocopy $SourceDir $SiteDir /E /XD ".git" "node_modules" "vendor" /XF ".env" "deploy-site.ps1" "deploy-site.sh" /NFL /NDL /NJH /NJS | Out-Null
Ok "Files copied."

# ─── 2. Create .env ──────────────────────────────────────────
Step 2 "Creating .env"
$EnvSource = "$SourceDir\.env.example"
if (-not (Test-Path $EnvSource)) { $EnvSource = "$SourceDir\.env" }
if (-not (Test-Path $EnvSource)) { Err ".env.example not found in $SourceDir" }

Copy-Item $EnvSource "$SiteDir\.env" -Force

$EnvContent = Get-Content "$SiteDir\.env" -Raw
$EnvContent = $EnvContent -replace 'APP_NAME=.*',      "APP_NAME=`"Russell Tire - $Subdomain`""
$EnvContent = $EnvContent -replace 'APP_ENV=.*',       'APP_ENV=local'
$EnvContent = $EnvContent -replace 'APP_DEBUG=.*',     'APP_DEBUG=true'
$EnvContent = $EnvContent -replace 'APP_URL=.*',       "APP_URL=http://$FullDomain"
$EnvContent = $EnvContent -replace 'DB_HOST=.*',       'DB_HOST=127.0.0.1'
$EnvContent = $EnvContent -replace 'DB_PORT=.*',       'DB_PORT=3306'
$EnvContent = $EnvContent -replace 'DB_DATABASE=.*',   "DB_DATABASE=$DbName"
$EnvContent = $EnvContent -replace 'DB_USERNAME=.*',   "DB_USERNAME=$DbUser"
$EnvContent = $EnvContent -replace 'DB_PASSWORD=.*',   "DB_PASSWORD=$DbPass"
$EnvContent | Set-Content "$SiteDir\.env" -Encoding UTF8
Ok ".env created."

# ─── 3. Composer install ─────────────────────────────────────
Step 3 "Installing Composer dependencies"
Push-Location $SiteDir
& $ComposerBin install --no-dev --optimize-autoloader --no-interaction --quiet
if ($LASTEXITCODE -ne 0) { Err "Composer install failed." }
Pop-Location
Ok "Composer done."

# ─── 4. Laravel setup ────────────────────────────────────────
Step 4 "Configuring Laravel"
Push-Location $SiteDir

& $PhpBin artisan key:generate --force

# Ensure storage dirs exist
$StorageDirs = @(
    "storage\app\public",
    "storage\framework\cache\data",
    "storage\framework\sessions",
    "storage\framework\views",
    "storage\logs",
    "bootstrap\cache"
)
foreach ($d in $StorageDirs) {
    New-Item -ItemType Directory -Force -Path "$SiteDir\$d" | Out-Null
}

& $PhpBin artisan storage:link --force

Pop-Location
Ok "Laravel configured."

# ─── 5. Database ─────────────────────────────────────────────
Step 5 "Creating database '$DbName' and user '$DbUser'"

$SqlCommands = @"
CREATE DATABASE IF NOT EXISTS ``$DbName`` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DbUser'@'localhost' IDENTIFIED BY '$DbPass';
GRANT ALL PRIVILEGES ON ``$DbName``.* TO '$DbUser'@'localhost';
FLUSH PRIVILEGES;
"@

$SqlCommands | & $MysqlExe -u $MysqlRootUser -p"$MysqlRootPass" 2>&1
if ($LASTEXITCODE -ne 0) { Err "Database creation failed. Check your MySQL root password." }

Info "Running migrations..."
Push-Location $SiteDir
& $PhpBin artisan migrate --force
if ($LASTEXITCODE -ne 0) { Err "Migration failed." }
Pop-Location
Ok "Database ready."

# ─── 6. Hosts file ───────────────────────────────────────────
Step 6 "Adding $FullDomain to Windows hosts file"
$HostsFile  = "C:\Windows\System32\drivers\etc\hosts"
$HostsEntry = "127.0.0.1`t$FullDomain"
$HostsContent = Get-Content $HostsFile -Raw

if ($HostsContent -match [regex]::Escape($FullDomain)) {
    Warn "$FullDomain already in hosts file — skipping."
} else {
    Add-Content -Path $HostsFile -Value "`n$HostsEntry" -Encoding ASCII
    Ok "Hosts file updated."
}

# ─── 6b. Apache vhost ────────────────────────────────────────
# Use forward slashes for Apache config on Windows
$ApacheDocRoot = $SiteDir.Replace('\', '/')

$VhostBlock = @"

# --- $FullDomain (added $(Get-Date -Format 'yyyy-MM-dd')) ---
<VirtualHost *:80>
    ServerName $FullDomain
    DocumentRoot "$ApacheDocRoot/public"
    <Directory "$ApacheDocRoot/public">
        Options +Indexes +Includes +FollowSymLinks +MultiViews
        AllowOverride All
        Require local
    </Directory>
    ErrorLog "logs/$FullDomain-error.log"
    CustomLog "logs/$FullDomain-access.log" common
</VirtualHost>
"@

$VhostBlock | Add-Content -Path $VhostsFile -Encoding UTF8
Ok "Apache vhost added."

# ─── 7. Restart Apache ───────────────────────────────────────
Step 7 "Restarting Apache service"

# WAMP service name is usually wampapache64 — try a few variants
$ServiceNames = @("wampapache64", "wampapache", "Apache2.4", "Apache")
$Restarted = $false
foreach ($svc in $ServiceNames) {
    if (Get-Service -Name $svc -ErrorAction SilentlyContinue) {
        Restart-Service -Name $svc -Force -ErrorAction SilentlyContinue
        Ok "Apache restarted ($svc)."
        $Restarted = $true
        break
    }
}
if (-not $Restarted) {
    Warn "Could not auto-restart Apache. Please click the WAMP tray icon > Restart All Services."
}

# ─── Done ────────────────────────────────────────────────────
Write-Host ""
Hr
Write-Host "  Deployment complete!" -ForegroundColor Green
Hr
Write-Host "  URL        : http://$FullDomain" -ForegroundColor Green
Write-Host "  Directory  : $SiteDir"
Write-Host "  DB Name    : $DbName"
Write-Host "  DB User    : $DbUser"
Write-Host "  DB Pass    : $DbPass"
Hr
Write-Host ""

# Save credentials
$CredsFile = "$SiteDir\.deploy-info.txt"
@"
Deploy info for $FullDomain — $(Get-Date)
FULL_DOMAIN=$FullDomain
SITE_DIR=$SiteDir
DB_NAME=$DbName
DB_USER=$DbUser
DB_PASS=$DbPass
"@ | Set-Content $CredsFile -Encoding UTF8

Info "Credentials saved to $CredsFile"
Write-Host ""
