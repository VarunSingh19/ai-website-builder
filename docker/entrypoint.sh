#!/bin/sh
set -e

echo "🚀 AI Website Builder - Docker Entrypoint"
echo "==========================================="

# Wait for database to be ready
echo "⏳ Waiting for PostgreSQL to be ready..."
while ! nc -z postgres 5432 2>/dev/null; do
  echo "  PostgreSQL is unavailable - sleeping..."
  sleep 1
done
echo "✓ PostgreSQL is ready"

# Wait for Redis to be ready
echo "⏳ Waiting for Redis to be ready..."
while ! nc -z redis 6379 2>/dev/null; do
  echo "  Redis is unavailable - sleeping..."
  sleep 1
done
echo "✓ Redis is ready"

# Generate app key if not exists
if [ -z "$APP_KEY" ]; then
  echo "⚙️  Generating Laravel APP_KEY..."
  php artisan key:generate --force
fi

# Run migrations
echo "🔄 Running database migrations..."
php artisan migrate --force

# Cache configuration
echo "⚙️  Caching configuration..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Create storage symlink
echo "📁 Creating storage symlink..."
php artisan storage:link || true

# Set permissions
echo "🔐 Setting permissions..."
chmod -R 775 storage bootstrap/cache || true

# Seed database if needed (optional)
# php artisan db:seed --force

echo ""
echo "✓ Setup complete! Starting application..."
echo "==========================================="
echo ""

# Execute the original command
exec "$@"
