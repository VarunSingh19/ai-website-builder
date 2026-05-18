# Docker Deployment Guide - AI Website Builder

Complete guide for deploying the AI Website Builder using Docker in production.

## 📋 Prerequisites

- Docker Engine 20.10+
- Docker Compose 2.0+
- Domain name (with DNS configured)
- SSL Certificate (self-signed or from Let's Encrypt)
- NVIDIA NIM API Key

## 🚀 Quick Start (30 minutes)

### 1. Server Setup

```bash
# SSH into your server
ssh root@your-server-ip

# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Install Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose

# Verify installation
docker --version
docker-compose --version
```

### 2. Clone Repository

```bash
# Create app directory
mkdir -p /opt/apps
cd /opt/apps

# Clone repository
git clone https://github.com/yourusername/ai-website-builder.git
cd ai-website-builder

# Create environment file
cp .env.docker .env
```

### 3. Configure Environment

```bash
# Edit environment file
nano .env

# Key variables to set:
APP_KEY=base64:$(openssl rand -base64 32)
APP_URL=https://yourdomain.com
DB_PASSWORD=$(openssl rand -base64 32)
REDIS_PASSWORD=$(openssl rand -base64 32)
NVIDIA_NIM_API_KEY=your_api_key_here
```

### 4. Start Application

```bash
# Build images
docker-compose build

# Start services
docker-compose up -d

# Verify services
docker-compose ps

# Check logs
docker-compose logs -f app
```

### 5. Initialize Database

```bash
# Run migrations
docker-compose exec app php artisan migrate

# Seed database (optional)
docker-compose exec app php artisan db:seed

# Verify
docker-compose exec app php artisan tinker
```

## 🔐 SSL/TLS Configuration

### Option 1: Let's Encrypt (Recommended)

```bash
# Install Certbot
sudo apt-get install -y certbot python3-certbot-nginx

# Generate certificate
sudo certbot certonly --standalone -d yourdomain.com -d www.yourdomain.com

# Create SSL directory
mkdir -p docker/ssl

# Copy certificates
sudo cp /etc/letsencrypt/live/yourdomain.com/fullchain.pem docker/ssl/cert.pem
sudo cp /etc/letsencrypt/live/yourdomain.com/privkey.pem docker/ssl/key.pem

# Fix permissions
sudo chown $(whoami):$(whoami) docker/ssl/*.pem
chmod 600 docker/ssl/*.pem
```

### Option 2: Self-Signed Certificate

```bash
# Generate self-signed certificate (for testing)
mkdir -p docker/ssl
cd docker/ssl

# Create certificate
openssl req -x509 -newkey rsa:4096 -keyout key.pem -out cert.pem -days 365 -nodes \
  -subj "/C=US/ST=State/L=City/O=Organization/CN=yourdomain.com"

cd ../../
```

### Enable HTTPS in Nginx

Edit `docker/conf.d/default.conf`:

```nginx
# Uncomment and update HTTPS section
server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    
    ssl_certificate /etc/nginx/ssl/cert.pem;
    ssl_certificate_key /etc/nginx/ssl/key.pem;
}

# Add HTTP redirect
server {
    listen 80;
    server_name _;
    return 301 https://$host$request_uri;
}
```

Reload Nginx:

```bash
docker-compose restart nginx
```

## 📊 Production Configuration

### Performance Tuning

```bash
# Update docker-compose.yml for production
COMPOSE_PROJECT_NAME=ai-website-builder

# Increase worker processes (in docker/nginx.conf)
worker_processes auto;

# Increase PHP-FPM workers
docker-compose exec app cp /usr/local/etc/php-fpm.conf.default /usr/local/etc/php-fpm.conf
```

### Database Optimization

```bash
# Connect to PostgreSQL
docker-compose exec postgres psql -U laravel -d laravel

# Create indexes
CREATE INDEX idx_websites_user_id ON websites(user_id);
CREATE INDEX idx_websites_created_at ON websites(created_at);
CREATE INDEX idx_prompt_histories_user_id ON prompt_histories(user_id);
```

### Enable Caching

```bash
# Update .env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Optimize configuration
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

## 🔄 Backups & Recovery

### Automated Backups

Create `docker/backup.sh`:

```bash
#!/bin/bash
BACKUP_DIR="/backups"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
docker-compose exec postgres pg_dump -U laravel -d laravel | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup volumes
docker run --rm -v ai-website-builder_postgres_data:/data \
  -v $BACKUP_DIR:/backup alpine tar czf /backup/storage_$DATE.tar.gz /data

echo "Backup completed: $DATE"
```

Schedule with cron:

```bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * /opt/apps/ai-website-builder/docker/backup.sh
```

### Database Recovery

```bash
# Restore from backup
gunzip -c /backups/db_20240518_100000.sql.gz | \
  docker-compose exec -T postgres psql -U laravel -d laravel
```

## 🐛 Troubleshooting

### Health Check Issues

```bash
# Check container health
docker-compose ps

# View detailed health info
docker inspect ai-website-builder-app | grep -A 10 Health

# Check logs
docker-compose logs app
```

### Database Connection

```bash
# Test database connection
docker-compose exec app php artisan tinker
>>> DB::connection()->getPdo();

# Check database logs
docker-compose logs postgres
```

### Memory Issues

```bash
# Check Docker daemon memory
docker info | grep Memory

# View container memory usage
docker stats

# Increase memory limit in docker-compose.yml
# Under app service:
# mem_limit: 1024m
```

### Performance Issues

```bash
# Check nginx status
docker-compose exec nginx nginx -T

# Check PHP-FPM status
docker-compose exec app php-fpm -T

# Monitor in real-time
docker stats --no-stream

# Check slow queries
docker-compose logs app | grep "slow"
```

## 🔄 Updates & Upgrades

### Update Application

```bash
# Pull latest code
git pull origin main

# Rebuild images
docker-compose build

# Restart services
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate
```

### Database Migrations

```bash
# List pending migrations
docker-compose exec app php artisan migrate:status

# Run pending migrations
docker-compose exec app php artisan migrate

# Rollback
docker-compose exec app php artisan migrate:rollback
```

## 📈 Monitoring

### Log Management

```bash
# View logs in real-time
docker-compose logs -f

# View specific service
docker-compose logs -f app

# Last 100 lines
docker-compose logs --tail=100 app

# Logs from last hour
docker-compose logs --since 1h app
```

### Resource Monitoring

```bash
# Real-time stats
docker stats

# Container info
docker inspect ai-website-builder-app

# Volume usage
docker volume ls -q | xargs docker volume inspect
```

### Application Monitoring

```bash
# Check application health
curl -s http://localhost/health

# Access logs via container
docker-compose exec nginx tail -f /var/log/nginx/access.log

# PHP errors
docker-compose exec app tail -f storage/logs/laravel.log
```

## 🚨 Scaling

### Horizontal Scaling

```bash
# Scale PHP-FPM workers
docker-compose up -d --scale app=3

# Update load balancer (nginx)
# Configure upstream to use multiple app containers
```

### Database Replication

```bash
# For production, consider:
# - PostgreSQL streaming replication
# - Read replicas
# - Connection pooling with PgBouncer
```

## 🔒 Security Hardening

### Docker Security

```bash
# Run containers as non-root
# Already configured in Dockerfile (USER laravel)

# Update base images regularly
docker-compose pull

# Scan images for vulnerabilities
docker scan ai-website-builder:latest
```

### Network Security

```bash
# Use internal network only
# Update docker-compose.yml to remove unnecessary ports

# Firewall rules
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### Secrets Management

```bash
# Store sensitive data in .env (not in git)
git check-ignore .env

# Use environment-specific variables
# Never log sensitive data

# Rotate API keys regularly
```

## 📋 Checklist

- [ ] Docker and Docker Compose installed
- [ ] Repository cloned
- [ ] .env configured with secure values
- [ ] Database initialized
- [ ] SSL certificates installed
- [ ] Nginx configured for HTTPS
- [ ] NVIDIA API key set
- [ ] Backups configured
- [ ] Monitoring set up
- [ ] Firewall configured
- [ ] DNS pointing to server
- [ ] Domain verified with HTTPS
- [ ] Application accessible at https://yourdomain.com

## 🆘 Support

### Useful Commands

```bash
# View all services
docker-compose ps

# Restart all services
docker-compose restart

# View resource usage
docker stats

# Clean up unused resources
docker system prune

# View logs for debugging
docker-compose logs --follow --tail=50
```

### Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Services won't start | Check .env variables, review logs |
| Database connection fails | Verify DB_HOST, DB_PASSWORD, wait for service to be healthy |
| Port already in use | Change port in docker-compose.yml or stop conflicting service |
| Out of disk space | Clean Docker images: `docker system prune` |
| Slow performance | Check resource limits, enable caching |

---

**Last Updated**: 2024-05-18
**Documentation Version**: 1.0
**Tested On**: Ubuntu 22.04 LTS, Docker 24.0+
