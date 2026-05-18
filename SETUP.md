# AI Website Builder - Setup & Development Guide

## Project Overview
This is a Laravel-based AI Website Builder that leverages NVIDIA NIM API for intelligent website generation and management.

## Cleaned Up Structure

### Removed Files & Folders
- **Docker files**: `docker-compose.yml`, `docker-compose-dev.yml`, `.docker/`
- **Next.js specific**: `next.config.mjs`, `postcss.config.mjs`, `next-env.d.ts`, `tsconfig.json`, `vite.config.js`
- **Testing & Code Quality**: `phpunit.xml`, `phpstan.neon`, `pint.json`, `.styleci.yml`
- **Debugging Tools**: `.ignition.json`, `ray.php`, `config/clockwork.php`, `config/debugbar.php`
- **Unused Packages**: `config/broadcasting.php`, `config/queue.php`, `config/sanctum.php`, `config/fortify.php`, `config/mail.php`
- **Documentation**: `DOCS.md`, `.markdownlint.json`
- **CI/CD & DevOps**: `.github/`, `.scripts/`, `.vscode/`, `.actrc`, `.dockerignore`
- **UI Components**: `components/`, `hooks/`, `styles/`, `lib/` (Next.js specific)

### Remaining Essential Directories
```
ai-website-builder/
├── app/                    # Laravel application code
│   ├── Http/              # Controllers, requests, middleware
│   ├── Models/            # Eloquent models
│   ├── Repositories/      # Data access layer
│   ├── Traits/            # Reusable traits
│   ├── Actions/           # Business logic actions
│   ├── Exceptions/        # Custom exceptions
│   └── Providers/         # Service providers
├── config/                # Configuration files
│   ├── app.php            # Main application config
│   ├── auth.php           # Authentication config
│   ├── database.php       # Database config (SQLite)
│   ├── cache.php          # Caching config
│   ├── session.php        # Session config
│   ├── logging.php        # Logging config
│   ├── cors.php           # CORS config
│   ├── filesystems.php    # File storage config
│   ├── hashing.php        # Password hashing config
│   ├── services.php       # Third-party services config
│   └── view.php           # View config
├── database/              # Migrations & seeders
│   ├── migrations/        # Database migrations
│   ├── factories/         # Model factories
│   └── seeders/           # Database seeders
├── routes/                # API & web routes
├── resources/             # Views & assets
│   ├── views/            # Blade templates
│   ├── css/              # CSS files
│   └── js/               # JavaScript files
├── storage/               # Application storage (logs, cache)
├── bootstrap/             # Bootstrap files
├── lang/                  # Language files (English only)
├── public/                # Public assets (images, fonts)
└── composer.json          # PHP dependencies
```

## Environment Configuration

The `.env.example` has been cleaned to only include essential variables:

```env
# Application Settings
APP_NAME="AI Website Builder"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_PORT=8000

# Database (SQLite)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=file

# NVIDIA NIM API
NVIDIA_NIM_API_KEY=your_api_key_here
NVIDIA_NIM_BASE_URL=https://integrate.api.nvidia.com/v1

# Rate Limiting
RATE_LIMIT_REQUESTS=100
RATE_LIMIT_MINUTES=1
```

## Next Steps

1. **Get NVIDIA NIM API Key**: https://build.nvidia.com/
2. **Copy .env file**: `cp .env.example .env`
3. **Install Composer dependencies**: `composer install`
4. **Generate application key**: `php artisan key:generate`
5. **Create database**: `touch database/database.sqlite`
6. **Run migrations**: `php artisan migrate`
7. **Start development server**: `php artisan serve`

## Technology Stack

- **Framework**: Laravel 11.x (latest)
- **Database**: SQLite (local development)
- **AI Service**: NVIDIA NIM API
- **Build Tool**: Vite (Laravel default)
- **Auth**: Laravel's built-in authentication
- **ORM**: Eloquent
- **API**: RESTful API with Laravel routing

## Project Standards (Production Grade)

### Code Organization
- Repository Pattern for data access
- Action classes for business logic
- Service layer for API integrations
- Middleware for cross-cutting concerns
- Proper exception handling

### Security
- Rate limiting on API endpoints
- CSRF protection (Laravel default)
- Input validation & sanitization
- Password hashing with bcrypt
- SQL injection prevention via Eloquent

### Performance
- Database query optimization
- Caching layer (file-based)
- Asset minification via Vite
- Proper indexing in migrations

### Maintainability
- Clear separation of concerns
- Type hints throughout
- Configuration management
- Logging & error tracking
- RESTful API design

## Commit History
- Initial: Merged laravel-starter template
- Cleanup: Removed unrelated files, updated .env for AI Website Builder project
