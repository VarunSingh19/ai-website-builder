#!/bin/sh
# Health check script for PHP-FPM

# Check if PHP-FPM is listening
if ! nc -z localhost 9000 2>/dev/null; then
    echo "PHP-FPM not listening on port 9000"
    exit 1
fi

# Check if we can connect to the database
if ! php -r "
    \$db = new PDO(
        'pgsql:host=postgres;dbname=' . getenv('DB_DATABASE'),
        getenv('DB_USERNAME'),
        getenv('DB_PASSWORD')
    );
    if (!\$db->query('SELECT 1')) {
        throw new Exception('Database query failed');
    }
" 2>/dev/null; then
    echo "Database connection failed"
    exit 1
fi

# Check if Laravel application is accessible
if ! php artisan tinker --execute="echo 'OK';" 2>/dev/null | grep -q "OK"; then
    echo "Laravel application not responding"
    exit 1
fi

echo "Health check passed"
exit 0
