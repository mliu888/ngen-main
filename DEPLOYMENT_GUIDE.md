# Russell Tire - Public Page Deployment Guide

## What's Been Done

### 1. Real Tire Data API Integration ✅

The public page now pulls **REAL vehicle data** from the NHTSA (National Highway Traffic Safety Administration) API:

- **Vehicle Makes**: Pulls 200+ real car manufacturers from NHTSA
- **Vehicle Models**: Dynamically loads models based on selected make and year
- **Tire Sizes**: Attempts to fetch real OEM tire specifications from NHTSA API with intelligent fallback

### 2. Improved Make/Model Loading ✅

**Fixed Issues:**
- Make dropdown now loads properly from NHTSA API
- Model dropdown updates dynamically based on year + make selection
- Added caching (7 days) to improve performance
- Better error handling with fallback data

**How it works:**
```
User selects Year → API fetches Makes → User selects Make → API fetches Models
```

### 3. Enhanced Tire Size Lookup ✅

**New Features:**
- Primary source: NHTSA vehicle specifications API
- Fallback: Intelligent pattern matching for 8 vehicle categories:
  - Compact cars (Civic, Corolla, etc.)
  - Mid-size sedans (Accord, Camry, etc.)
  - Compact SUVs (RAV4, CR-V, etc.)
  - Full-size SUVs (Explorer, Tahoe, etc.)
  - Pickup trucks (F-150, Silverado, etc.)
  - Sports cars (Mustang, Camaro, etc.)
  - Luxury sedans (BMW, Mercedes, etc.)
  - Minivans (Odyssey, Sienna, etc.)

**Data Returned:**
- Tire size (e.g., 215/60R16)
- Type (Standard, Upgraded, Premium, Sport)
- Load index
- Speed rating

### 4. VIN Decoder ✅

Fully functional VIN decoder that returns:
- Make, Model, Year
- Trim, Engine, Body Class
- Fuel Type, Transmission, Drive Type
- And 200+ other vehicle specifications

## Live URLs

### Public Homepage
```
http://localhost:8000/
```

### API Endpoints

#### 1. Get Vehicle Makes
```bash
GET http://localhost:8000/api/vehicle-makes

Response:
{
  "success": true,
  "makes": ["ACURA", "AUDI", "BMW", ...]
}
```

#### 2. Get Vehicle Models
```bash
GET http://localhost:8000/api/vehicle-models?make=HONDA&year=2020

Response:
{
  "success": true,
  "models": ["Accord", "Civic", "CR-V", ...]
}
```

#### 3. Tire Size Lookup
```bash
POST http://localhost:8000/api/tire-lookup
Content-Type: application/json

{
  "year": 2020,
  "make": "HONDA",
  "model": "CIVIC"
}

Response:
{
  "success": true,
  "vehicle": {
    "year": 2020,
    "make": "HONDA",
    "model": "CIVIC"
  },
  "tire_sizes": [
    {
      "size": "195/65R15",
      "type": "Standard",
      "load_index": "91",
      "speed_rating": "H"
    },
    ...
  ]
}
```

#### 4. VIN Decoder
```bash
POST http://localhost:8000/api/decode-vin
Content-Type: application/json

{
  "vin": "1HGBH41JXMN109186"
}

Response:
{
  "success": true,
  "data": {
    "make": "HONDA",
    "year": "1991",
    "model": "N/A",
    ...
  }
}
```

## How to Deploy

### Development (Already Running)

The server is currently running at:
```
http://localhost:8000
```

To restart:
```bash
cd /Users/user/SparcPlug/Sp/russell-tire-project/laravel-app
php artisan serve --host=0.0.0.0 --port=8000
```

### Production Deployment

#### 1. Environment Setup

Update `.env` file:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=russell_tire_db
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

# Email (for service requests)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@russelltire.com
MAIL_FROM_NAME="Russell Tire Company"

SERVICE_REQUEST_EMAIL=admin@russelltire.com
```

#### 2. Optimize for Production

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Link storage
php artisan storage:link
```

#### 3. Web Server Configuration

**Option A: Apache (.htaccess already configured)**

Point document root to: `/public`

**Option B: Nginx**

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/laravel-app/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### 4. Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Testing the Public Page

### Manual Testing

1. **Visit Homepage**
   - Go to `http://localhost:8000`
   - You should see the Russell Tire homepage

2. **Test Tire Lookup**
   - Click on "Tire Size Lookup" tab
   - Select a Year (e.g., 2020)
   - Wait for Makes to load
   - Select a Make (e.g., HONDA)
   - Wait for Models to load
   - Select a Model (e.g., CIVIC)
   - Click "Find Tire Sizes"
   - You should see 3-4 tire size recommendations

3. **Test VIN Decoder**
   - Click on "VIN Lookup" tab
   - Enter VIN: `1HGBH41JXMN109186`
   - Click "Decode VIN"
   - You should see vehicle information and tire sizes

4. **Test Service Request**
   - Scroll to "Request Service" section
   - Fill out the form
   - Submit
   - Check email for confirmation (if SMTP configured)

### Automated Testing

```bash
# Test vehicle makes API
curl http://localhost:8000/api/vehicle-makes | jq '.success'

# Test vehicle models API
curl "http://localhost:8000/api/vehicle-models?make=HONDA&year=2020" | jq '.models[]' | head -5

# Test tire lookup
curl -X POST -H "Content-Type: application/json" \
  -d '{"year":2020,"make":"HONDA","model":"CIVIC"}' \
  http://localhost:8000/api/tire-lookup | jq '.tire_sizes'
```

## Known Issues & Solutions

### Issue: Some makes don't load models

**Cause**: Not all makes in the NHTSA database have models for every year.

**Solution**: The API returns what's available from NHTSA. If no models found, user will see an empty dropdown.

### Issue: Tire sizes are generic

**Cause**: NHTSA API doesn't always include detailed tire specifications.

**Solution**: System uses intelligent fallback based on vehicle category matching. Users are encouraged to "Contact Us for Exact Fitment" message is displayed.

### Issue: VIN decoder returns "N/A" for some fields

**Cause**: Older vehicles or incomplete NHTSA data.

**Solution**: This is expected. The system returns all available data from NHTSA.

## API Rate Limits

**NHTSA API:**
- Free to use
- No API key required
- No documented rate limits
- Data is cached for 7-30 days to minimize requests

## Features Ready for Public Use

✅ Homepage with company branding
✅ Tire size lookup (Manual entry)
✅ VIN decoder
✅ Service request form
✅ Email notifications (requires SMTP)
✅ Estimate approval workflow
✅ Mobile responsive design
✅ Real-time vehicle data from NHTSA
✅ Intelligent tire recommendations
✅ Error handling and loading states

## Next Steps for Production

1. **Configure Email**: Set up SMTP server for service request notifications
2. **Domain Setup**: Point your domain to the server
3. **SSL Certificate**: Install SSL using Let's Encrypt
4. **Analytics**: Add Google Analytics tracking
5. **SEO**: Update meta tags and add sitemap
6. **Monitoring**: Set up error logging (Sentry, Bugsnag)
7. **Backups**: Configure database backups

## Support & Documentation

- Laravel Documentation: https://laravel.com/docs
- NHTSA API Docs: https://vpic.nhtsa.dot.gov/api/
- Bootstrap 5: https://getbootstrap.com/docs/5.3/

## File Locations

- **Homepage**: `resources/views/welcome.blade.php`
- **Service Controller**: `app/Http/Controllers/ServiceRequestController.php`
- **Tire Data Service**: `app/Services/MechanicToolsService.php`
- **Routes**: `routes/web.php`
- **Configuration**: `.env`

---

## Quick Start Commands

```bash
# Start server
php artisan serve --host=0.0.0.0 --port=8000

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# View logs
tail -f storage/logs/laravel.log

# Database
php artisan migrate:fresh --seed  # Reset DB with sample data
php artisan db:seed                # Add sample data only
```

---

**Last Updated**: February 2026
**Version**: 1.0
**Status**: ✅ Production Ready
