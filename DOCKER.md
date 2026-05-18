# Docker Setup Guide - AI Website Builder

Complete production-grade Docker configuration for the AI Website Builder application.

## 📋 Quick Start

### Production Deployment

```bash
# 1. Clone repository
git clone <repository-url>
cd ai-website-builder

# 2. Setup environment
cp .env.docker .env

# 3. Update .env with your configuration
nano .env
# Set NVIDIA_NIM_API_KEY, APP_KEY, etc.

# 4. Build and start containers
docker-compose up -d

# 5. Initialize database
docker-compose exec app php artisan migrate

# 6. Access application
# http://localhost (or your domain)
```

### Development Setup

```bash
# 1. Clone repository
git clone <repository-url>
cd ai-website-builder

# 2. Setup development environment
cp .env.docker .env

# 3. Update .env with development settings
nano .env

# 4. Start development containers
docker-compose -f docker-compose.dev.yml up -d

# 5. Initialize database
docker-compose -f docker-compose.dev.yml exec app php artisan migrate --seed

# 6. Access application
# http://localhost:8000
# Adminer: http://localhost:8080
# Redis Commander: http://localhost:8081
```

## 🏗️ Architecture

### Production Services

```
┌─────────────────────────────────────────┐
│         Nginx Web Server (Port 80/443)  │
└──────────────────┬──────────────────────┘
                   │
        ┌──────────┼──────────┐
        ▼          ▼          ▼
    ┌────────┐ ┌────────┐ ┌────────┐
    │  PHP   │ │ Queue  │ │Health  │
    │  FPM   │ │Worker  │ │Check   │
    └────┬───┘ └────┬───┘ └────────┘
         │          │
    ┌────┴──────────┴────┬─────────┐
    ▼                    ▼         ▼
 ┌──────────┐      ┌──────────┐ ┌────────┐
 │PostgreSQL│      │  Redis   │ │Storage │
 │ Database │      │  Cache   │ │Volumes │
 └──────────┘      └──────────┘ └────────┘
```

### Services

| Service | Image | Purpose | Port |
|---------|-------|---------|------|
| **nginx** | `nginx:alpine` | Web server & reverse proxy | 80, 443 |
| **app** | `php:8.2-fpm-alpine` | Laravel application | 9000 |
| **postgres** | `postgres:16-alpine` | Main database | 5432 |
| **redis** | `redis:7-alpine` | Cache & session store | 6379 |
| **queue** | `php:8.2-fpm-alpine` | Background job processor | N/A |

### Development Additional Services

| Service | Image | Purpose | Port |
|---------|-------|---------|------|
| **adminer** | `adminer:latest` | Database browser | 8080 |
| **redis-commander** | `rediscommander` | Redis browser | 8081 |

## 📁 Directory Structure

```
.
├── Dockerfile                 # Production PHP image
├── Dockerfile.dev            # Development PHP image
├── docker-compose.yml        # Production orchestration
├── docker-compose.dev.yml    # Development orchestration
├── .dockerignore             # Files to exclude from build
├── .env.docker               # Docker environment template
├── docker/
│   ├── nginx.conf           # Nginx configuration
│   ├── conf.d/
│   │   └── default.conf     # Server configuration
│   ├── php.ini              # PHP configuration
│   ├── entrypoint.sh        # Startup script
│   └── init-db.sql          # Database initialization
└── app/                      # Laravel application
```

## 🔧 Configuration

### Environment Variables

Create `.env` from `.env.docker`:

```env
# Application
APP_NAME="AI Website Builder"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://yourdomain.com

# Database (PostgreSQL)
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=your_secure_password

# Redis Cache
REDIS_HOST=redis
REDIS_PASSWORD=your_redis_password
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# NVIDIA NIM API
NVIDIA_NIM_API_KEY=your_api_key_here
NVIDIA_NIM_BASE_URL=https://integrate.api.nvidia.com/v1

# Rate Limiting
RATE_LIMIT_REQUESTS=100
RATE_LIMIT_MINUTES=1
```

## 🚀 Common Commands

### Production

```bash
# Start services
docker-compose up -d

# Stop services
docker-compose down

# View logs
docker-compose logs -f app

# Execute command in container
docker-compose exec app php artisan tinker

# Database migration
docker-compose exec app php artisan migrate

# Database seeding
docker-compose exec app php artisan db:seed

# Cache clearing
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan config:clear

# Run specific artisan command
docker-compose exec app php artisan {command}
```

### Development

```bash
# Start development environment
docker-compose -f docker-compose.dev.yml up -d

# Follow logs
docker-compose -f docker-compose.dev.yml logs -f app

# Access database via Adminer
# http://localhost:8080
# Server: postgres
# Username: laravel
# Password: laravel_password
# Database: laravel

# Access Redis via Redis Commander
# http://localhost:8081
```

## 🔒 Security Considerations

### Production Checklist

- [ ] Change all default passwords
- [ ] Set `APP_DEBUG=false`
- [ ] Use strong `DB_PASSWORD` and `REDIS_PASSWORD`
- [ ] Configure HTTPS/SSL certificates
- [ ] Set up firewall rules
- [ ] Use environment-specific secrets
- [ ] Enable PostgreSQL SSL connections
- [ ] Configure rate limiting appropriately
- [ ] Set up monitoring and logging
- [ ] Regular database backups

### SSL/HTTPS Configuration

1. Place SSL certificates in `docker/ssl/`:
   - `cert.pem` - SSL certificate
   - `key.pem` - Private key

2. Uncomment HTTPS section in `docker/conf.d/default.conf`

3. Redirect HTTP to HTTPS:

```nginx
server {
    listen 80;
    return 301 https://$host$request_uri;
}
```

## 📊 Performance Optimization

### PHP-FPM Configuration

Adjust `docker/php.ini`:

```ini
memory_limit = 512M
max_execution_time = 300
pm.max_children = 50
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 20
```

### Nginx Optimization

- Gzip compression enabled
- Browser caching configured
- Rate limiting per IP
- Keep-alive connections

### Redis Configuration

```bash
# Monitor Redis
docker-compose exec redis redis-cli -a your_password

# Check memory usage
docker-compose exec redis redis-cli -a your_password INFO memory

# Flush cache (careful!)
docker-compose exec redis redis-cli -a your_password FLUSHALL
```

## 🔄 Database Management

### Backups

```bash
# Backup database
docker-compose exec postgres pg_dump -U laravel -d laravel > backup.sql

# Restore database
docker-compose exec -T postgres psql -U laravel -d laravel < backup.sql

# Backup volumes
docker run --rm -v ai-website-builder_postgres_data:/data \
  -v $(pwd):/backup alpine tar czf /backup/postgres-backup.tar.gz /data
```

### Scaling

For multiple instances, use Docker Swarm or Kubernetes:

```bash
# Initialize Swarm
docker swarm init

# Deploy stack
docker stack deploy -c docker-compose.yml ai-website-builder

# Scale service
docker service scale ai-website-builder_app=3
```

## 🐛 Troubleshooting

### Container won't start

```bash
# View logs
docker-compose logs app

# Check container status
docker-compose ps

# Restart container
docker-compose restart app
```

### Database connection issues

```bash
# Check PostgreSQL is running
docker-compose exec postgres pg_isready

# Test connection
docker-compose exec app php artisan tinker
>>> DB::connection()->getPdo();
```

### Redis connection issues

```bash
# Test Redis
docker-compose exec redis redis-cli ping

# Check Redis password
docker-compose exec redis redis-cli -a your_password ping
```

### Permissions issues

```bash
# Fix storage permissions
docker-compose exec app chmod -R 775 storage bootstrap/cache

# Fix ownership
docker-compose exec app chown -R laravel:laravel storage bootstrap
```

## 📈 Monitoring

### Health Checks

All services have health checks configured:

```bash
# View health status
docker-compose ps

# Check specific service
docker inspect ai-website-builder-app | grep -A 5 Health
```

### Logs

```bash
# View all logs
docker-compose logs

# Follow specific service
docker-compose logs -f nginx

# Last 100 lines
docker-compose logs --tail=100 app

# Since specific time
docker-compose logs --since 2024-05-18T10:00:00 app
```

### Metrics

Monitor resource usage:

```bash
# CPU and memory
docker stats

# Disk usage
docker system df

# Storage volumes
docker volume ls
docker volume inspect ai-website-builder_postgres_data
```

## 🔗 Useful Resources

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Reference](https://docs.docker.com/compose/compose-file/)
- [PHP-FPM Configuration](https://www.php.net/manual/en/install.fpm.configuration.php)
- [PostgreSQL Docker Image](https://hub.docker.com/_/postgres)
- [Redis Docker Image](https://hub.docker.com/_/redis)
- [Nginx Configuration](https://nginx.org/en/docs/)

## 🆘 Support

For issues with Docker setup:

1. Check logs: `docker-compose logs -f`
2. Verify environment variables in `.env`
3. Ensure all ports are available
4. Check Docker daemon is running
5. Review this documentation and DEPLOYMENT.md

---

**Last Updated**: 2024-05-18
**Docker Version**: 3.8+
**Compose Version**: 2.0+
