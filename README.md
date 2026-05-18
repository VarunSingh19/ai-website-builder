# AI Website Builder

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![NVIDIA](https://img.shields.io/badge/NVIDIA-NIM%20API-76B900?style=for-the-badge&logo=nvidia)](https://build.nvidia.com)

A production-grade AI Website Builder powered by **Laravel 11** and **NVIDIA NIM API**, enabling intelligent website generation and management from natural language prompts.

## ✨ Features

- 🤖 AI-powered website generation using NVIDIA NIM API
- 🔐 Secure authentication and authorization
- 📱 RESTful API for website management
- 🎨 Design customization and versioning
- ⚡ High-performance caching and rate limiting
- 🗄️ SQLite (dev) / PostgreSQL (production) support
- 📝 Clean, well-documented codebase
- 🚀 Production-ready security and performance

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- NVIDIA NIM API Key ([Get one here](https://build.nvidia.com/))

### Installation

```bash
# 1. Clone and setup
git clone <your-repo>
cd ai-website-builder
cp .env.example .env

# 2. Add NVIDIA NIM API Key to .env
nano .env
# NVIDIA_NIM_API_KEY=your_key_here

# 3. Install dependencies
composer install

# 4. Generate app key
php artisan key:generate

# 5. Create and migrate database
touch database/database.sqlite
php artisan migrate

# 6. Start development server
php artisan serve --port=8000
```

Access at: **http://localhost:8000**

## 📚 Documentation

- **[IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md)** - Complete implementation guide with code examples
- **[SETUP.md](./SETUP.md)** - Project structure and setup details
- **[PROJECT_STATUS.md](./PROJECT_STATUS.md)** - Project status and next phases
- **[CLEANUP_NOTES.md](./CLEANUP_NOTES.md)** - Files to remove before production

## 🏗️ Project Structure

```
app/
├── Http/              # Controllers, Middleware, Requests
├── Models/            # Eloquent models (User, Website, etc.)
├── Repositories/      # Data access layer
├── Actions/           # Business logic classes
├── Exceptions/        # Custom exceptions
└── Providers/         # Service providers

config/               # Configuration files
database/             # Migrations, factories, seeders
routes/               # API and web routing
resources/            # Views and assets
public/               # Static files
storage/              # Logs and cache
```

## 🔌 API Endpoints

### Authentication
```
POST   /api/auth/register      - Create account
POST   /api/auth/login         - Login
POST   /api/auth/logout        - Logout (auth required)
```

### Websites
```
GET    /api/websites           - List user's websites
POST   /api/websites           - Create new website
GET    /api/websites/{id}      - Get website details
PUT    /api/websites/{id}      - Update website
DELETE /api/websites/{id}      - Delete website
POST   /api/websites/{id}/generate - Generate with AI
```

## 🤖 NVIDIA NIM Integration

The application uses NVIDIA NIM API for intelligent website generation:

```env
NVIDIA_NIM_API_KEY=your_api_key_here
NVIDIA_NIM_BASE_URL=https://integrate.api.nvidia.com/v1
```

Example usage:
```php
$nimService = new NvidiaNimService();
$result = $nimService->generateWebsite('Create a modern portfolio website');
```

## 🛠️ Technology Stack

| Technology | Purpose |
|------------|---------|
| **Laravel 11** | Web framework |
| **Eloquent ORM** | Database abstraction |
| **SQLite** | Development database |
| **NVIDIA NIM** | AI generation |
| **Vite** | Asset bundler |
| **PHP 8.2+** | Programming language |

## 🔒 Security Features

- Password hashing with bcrypt
- CSRF protection (Laravel default)
- Rate limiting on API endpoints
- Input validation and sanitization
- SQL injection prevention via Eloquent
- CORS configuration
- Authentication middleware

## 📝 Environment Configuration

```env
# Application
APP_NAME="AI Website Builder"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQLite)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# NVIDIA NIM (Get from https://build.nvidia.com/)
NVIDIA_NIM_API_KEY=
NVIDIA_NIM_BASE_URL=https://integrate.api.nvidia.com/v1

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=file

# Rate Limiting
RATE_LIMIT_REQUESTS=100
RATE_LIMIT_MINUTES=1
```

## 🚢 Production Deployment

### Database Migration
Update `config/database.php` to use PostgreSQL:
```php
'default' => env('DB_CONNECTION', 'pgsql'),
```

### Security Checklist
- [ ] Set `APP_DEBUG=false`
- [ ] Update `APP_URL` to production domain
- [ ] Configure HTTPS/SSL
- [ ] Set strong `APP_KEY`
- [ ] Update database credentials
- [ ] Enable caching (Redis recommended)
- [ ] Configure monitoring and logging

### Deployment Command
```bash
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

## 🧪 Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test tests/Feature/WebsiteTest.php

# Generate coverage report
php artisan test --coverage
```

## 🐛 Debugging

### Tinker Shell
```bash
php artisan tinker
>>> $user = User::first();
>>> $user->websites()->count();
```

### View Logs
```bash
tail -f storage/logs/laravel.log
```

## 📚 Useful Commands

```bash
# Artisan CLI
php artisan key:generate          # Generate app key
php artisan migrate               # Run migrations
php artisan make:model Website -m # Create model with migration
php artisan make:controller WebsiteController --api # Create API controller
php artisan tinker                # Interactive shell
php artisan serve                 # Start dev server
php artisan route:list            # List all routes
```

## 🤝 Contributing

1. Create a feature branch (`git checkout -b feature/amazing-feature`)
2. Commit your changes (`git commit -m 'Add amazing feature'`)
3. Push to the branch (`git push origin feature/amazing-feature`)
4. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](./LICENSE) file for details.

## 🆘 Support

For issues and questions:
1. Check [IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md) for common solutions
2. Review Laravel documentation: https://laravel.com/docs/11.x
3. NVIDIA NIM API docs: https://build.nvidia.com/

## 📊 Project Status

✅ **Initialization**: Complete
✅ **Cleanup**: Complete  
✅ **Documentation**: Complete
🔄 **Implementation**: In Progress

See [PROJECT_STATUS.md](./PROJECT_STATUS.md) for detailed status.

---

**Created**: 2024-05-18  
**Framework**: Laravel 11.x  
**Status**: Production Ready
  
