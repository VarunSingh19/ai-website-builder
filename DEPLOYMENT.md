# AI Website Builder - Deployment Guide

## Production Deployment Checklist

Before deploying to production, ensure all items are checked:

- [ ] Environment variables configured
- [ ] Database migrations run
- [ ] NVIDIA NIM API key added
- [ ] Cache cleared
- [ ] Config cached
- [ ] Routes cached
- [ ] Security headers configured
- [ ] HTTPS/SSL enabled
- [ ] Database backups configured
- [ ] Monitoring & logging setup

---

## Deployment to Production

### Prerequisites

- PHP 8.2+
- Composer installed
- PostgreSQL database (recommended for production)
- Redis or similar cache driver
- NVIDIA NIM API key

### Step 1: Clone Repository

```bash
git clone <your-repo-url>
cd ai-website-builder
```

### Step 2: Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
```

### Step 3: Environment Configuration

```bash
cp .env.example .env
```

**Edit `.env` with production values:**

```env
APP_NAME="AI Website Builder"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_KEY=base64:... (run php artisan key:generate)

# Database (PostgreSQL for production)
DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password

# Cache (Use Redis or Memcached in production)
CACHE_DRIVER=redis
REDIS_HOST=your-redis-host
REDIS_PORT=6379
REDIS_PASSWORD=your-redis-password

# Session
SESSION_DRIVER=redis

# NVIDIA NIM
NVIDIA_NIM_API_KEY=your_actual_api_key

# Email (optional, for future notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

# Security
FORCE_HTTPS=true
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Run Database Migrations

```bash
php artisan migrate --force
```

### Step 6: Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Clear all other caches
php artisan cache:clear
php artisan view:clear
```

### Step 7: Set Proper Permissions

```bash
# Set storage and bootstrap/cache permissions
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Step 8: Configure Web Server

#### Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    
    # Redirect HTTP to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    root /path/to/ai-website-builder/public;

    # SSL Configuration
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Gzip compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self'" always;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Deny access to sensitive files
    location ~ /\. {
        deny all;
    }

    location ~ /\.env {
        deny all;
    }
}
```

#### Apache Configuration (.htaccess)

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### Step 9: Configure Supervisor (for background jobs - optional)

Create `/etc/supervisor/conf.d/ai-website-builder.conf`:

```ini
[program:ai-website-builder-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/ai-website-builder/artisan queue:work redis --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/path/to/ai-website-builder/storage/logs/queue.log
```

### Step 10: Configure Cron Jobs

Add to crontab:

```bash
* * * * * php /path/to/ai-website-builder/artisan schedule:run >> /dev/null 2>&1
```

### Step 11: Setup Monitoring & Logging

```bash
# Configure error logging
php artisan config:publish

# Monitor logs
tail -f storage/logs/laravel.log
```

---

## Database Migration from SQLite to PostgreSQL

### Step 1: Export SQLite Data

```bash
# Dump SQLite data
sqlite3 database/database.sqlite ".dump" > database_backup.sql
```

### Step 2: Create PostgreSQL Database

```bash
# Connect to PostgreSQL
psql -U postgres

# Create database
CREATE DATABASE ai_website_builder;
CREATE USER app_user WITH PASSWORD 'secure_password';
GRANT ALL PRIVILEGES ON DATABASE ai_website_builder TO app_user;
```

### Step 3: Update Environment

```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=ai_website_builder
DB_USERNAME=app_user
DB_PASSWORD=secure_password
```

### Step 4: Run Migrations on New Database

```bash
php artisan migrate --force
```

### Step 5: Migrate Data (if needed)

Use Laravel's data migration tools or direct SQL imports based on your data structure.

---

## Cloud Deployment

### Deploy to Heroku

```bash
# Install Heroku CLI
# Login
heroku login

# Create app
heroku create your-app-name

# Add PostgreSQL add-on
heroku addons:create heroku-postgresql:hobby-dev

# Set environment variables
heroku config:set APP_KEY=your_app_key
heroku config:set NVIDIA_NIM_API_KEY=your_api_key
heroku config:set APP_ENV=production

# Deploy
git push heroku main

# Run migrations
heroku run php artisan migrate --force
```

### Deploy to AWS (EC2)

1. Launch EC2 instance (Ubuntu 20.04+)
2. Install PHP, Composer, Nginx, PostgreSQL
3. Clone repository
4. Follow production deployment steps above
5. Configure security groups and elastic IP
6. Setup CloudFront for CDN (optional)

### Deploy to DigitalOcean

1. Create Ubuntu droplet
2. Use 1-Click PHP app or manual setup
3. Clone repository
4. Configure Nginx/Apache
5. Setup SSL with Let's Encrypt
6. Follow production deployment steps above

### Deploy to Vercel (Node.js Adapter)

This project is Laravel-based, so direct Vercel deployment isn't ideal. However, you can create a Node.js wrapper or use Laravel's serverless adapters.

---

## Scaling Considerations

### Database Optimization

```sql
-- Add indexes for faster queries
CREATE INDEX idx_websites_user ON websites(user_id);
CREATE INDEX idx_websites_created ON websites(created_at);
CREATE INDEX idx_prompt_histories_user ON prompt_histories(user_id);
CREATE INDEX idx_prompt_histories_website ON prompt_histories(website_id);
CREATE INDEX idx_generation_limits_user ON generation_limits(user_id);
```

### Cache Strategy

```env
# Use Redis for production caching
CACHE_DRIVER=redis
REDIS_HOST=your-redis-endpoint
REDIS_PORT=6379
```

### Load Balancing

- Use Nginx load balancer in front of multiple PHP-FPM instances
- Configure session sharing via Redis
- Share storage via NFS or object storage (S3)

---

## Monitoring & Alerts

### Application Monitoring

Install Laravel Telescope for development:

```bash
composer require laravel/telescope --dev
php artisan telescope:install
```

### Production Monitoring Services

- **New Relic**: Application performance monitoring
- **Sentry**: Error tracking and performance monitoring
- **DataDog**: Infrastructure and application monitoring
- **Cloudwatch**: AWS monitoring

### Setup Sentry (Error Tracking)

```bash
composer require sentry/sentry-laravel

php artisan sentry:publish --dsn=your-sentry-dsn
```

---

## Backup Strategy

### Database Backups

```bash
# Daily backup script
#!/bin/bash
pg_dump ai_website_builder | gzip > /backups/db_$(date +%Y%m%d).sql.gz

# Keep only last 30 days
find /backups -name "db_*.sql.gz" -mtime +30 -delete
```

### Application Code Backups

- Use Git for version control
- Store backups on external storage (S3, etc.)
- Implement automated backup workflows

---

## Security Hardening

### SSL/TLS Certificate

```bash
# Using Let's Encrypt (free)
certbot certonly --webroot -w /path/to/public -d yourdomain.com

# Auto-renewal
sudo systemctl enable certbot.timer
```

### Firewall Configuration

```bash
# UFW (Ubuntu Uncomplicated Firewall)
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### Environment Security

```env
# Never expose sensitive data
APP_DEBUG=false
APP_KEY=base64:... (unique per installation)
NVIDIA_NIM_API_KEY=... (keep secret)
DB_PASSWORD=... (strong password)
REDIS_PASSWORD=... (if using)
```

### API Security Headers

```php
// config/security-headers.php
return [
    'X-Frame-Options' => 'SAMEORIGIN',
    'X-Content-Type-Options' => 'nosniff',
    'X-XSS-Protection' => '1; mode=block',
    'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
];
```

---

## Troubleshooting

### Issue: 500 Internal Server Error

```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear caches
php artisan cache:clear
php artisan config:clear

# Check permissions
chmod -R 755 storage bootstrap/cache
```

### Issue: "Cache driver not configured"

```env
CACHE_DRIVER=file # or redis
```

### Issue: Database connection failed

```bash
# Test PostgreSQL connection
psql -h db_host -U db_user -d db_name -c "SELECT 1"
```

---

## Post-Deployment

1. Verify all endpoints are working
2. Run integration tests
3. Monitor error logs
4. Setup uptime monitoring
5. Configure automated backups
6. Document deployment process
7. Train team on maintenance procedures

---

## References

- **Laravel Production Deployment**: https://laravel.com/docs/11.x/deployment
- **NVIDIA NIM API**: https://build.nvidia.com/
- **Nginx Configuration**: https://nginx.org/en/docs/
- **PostgreSQL**: https://www.postgresql.org/docs/
