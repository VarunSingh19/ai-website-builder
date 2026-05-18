.PHONY: help build up down logs shell migrate seed fresh test tinker

help:
	@echo "AI Website Builder - Docker Commands"
	@echo "===================================="
	@echo ""
	@echo "Production:"
	@echo "  make build           - Build Docker images"
	@echo "  make up              - Start containers"
	@echo "  make down            - Stop containers"
	@echo "  make logs            - View logs"
	@echo "  make shell           - SSH into app container"
	@echo ""
	@echo "Development:"
	@echo "  make dev-up          - Start dev containers"
	@echo "  make dev-down        - Stop dev containers"
	@echo "  make dev-logs        - View dev logs"
	@echo "  make dev-shell       - SSH into dev container"
	@echo ""
	@echo "Database:"
	@echo "  make migrate         - Run migrations"
	@echo "  make migrate-fresh   - Fresh migration"
	@echo "  make seed            - Run seeders"
	@echo "  make backup          - Backup database"
	@echo ""
	@echo "Development Tasks:"
	@echo "  make tinker          - Start tinker REPL"
	@echo "  make test            - Run tests"
	@echo "  make lint            - Run linter"
	@echo ""

# Production commands
build:
	docker-compose build

up:
	docker-compose up -d
	@echo "Waiting for services to be ready..."
	@sleep 5
	docker-compose exec app php artisan migrate

down:
	docker-compose down

logs:
	docker-compose logs -f

shell:
	docker-compose exec app sh

ps:
	docker-compose ps

restart:
	docker-compose restart

# Development commands
dev-up:
	docker-compose -f docker-compose.dev.yml up -d
	@echo "Services started!"
	@echo "App: http://localhost:8000"
	@echo "Adminer: http://localhost:8080"
	@echo "Redis Commander: http://localhost:8081"

dev-down:
	docker-compose -f docker-compose.dev.yml down

dev-logs:
	docker-compose -f docker-compose.dev.yml logs -f

dev-shell:
	docker-compose -f docker-compose.dev.yml exec app sh

dev-ps:
	docker-compose -f docker-compose.dev.yml ps

# Database commands
migrate:
	docker-compose exec app php artisan migrate

migrate-fresh:
	docker-compose exec app php artisan migrate:fresh

seed:
	docker-compose exec app php artisan db:seed

fresh:
	docker-compose exec app php artisan migrate:fresh --seed

backup:
	docker-compose exec postgres pg_dump -U laravel -d laravel > backup_$(shell date +%Y%m%d_%H%M%S).sql
	@echo "Database backed up"

restore:
	@echo "Usage: make restore file=backup_20240518_100000.sql"
	docker-compose exec -T postgres psql -U laravel -d laravel < $(file)

# Development tasks
tinker:
	docker-compose exec app php artisan tinker

test:
	docker-compose exec app php artisan test

test-coverage:
	docker-compose exec app php artisan test --coverage

lint:
	docker-compose exec app ./vendor/bin/pint

lint-check:
	docker-compose exec app ./vendor/bin/pint --test

# Cache commands
cache-clear:
	docker-compose exec app php artisan cache:clear
	docker-compose exec app php artisan view:clear
	docker-compose exec app php artisan config:clear

cache-optimize:
	docker-compose exec app php artisan config:cache
	docker-compose exec app php artisan route:cache
	docker-compose exec app php artisan view:cache

# Service commands
logs-app:
	docker-compose logs -f app

logs-nginx:
	docker-compose logs -f nginx

logs-postgres:
	docker-compose logs -f postgres

logs-redis:
	docker-compose logs -f redis

# Utility commands
stats:
	docker stats

ps-all:
	docker ps -a

images:
	docker images

volumes:
	docker volume ls

network:
	docker network ls

# Clean up commands
clean:
	docker-compose down -v
	@echo "All containers and volumes removed"

prune:
	docker system prune -f
	@echo "Unused Docker resources removed"

# Production deployment
deploy:
	git pull origin main
	docker-compose build
	docker-compose up -d
	docker-compose exec app php artisan migrate
	docker-compose exec app php artisan cache:optimize

# Development setup
setup:
	cp .env.docker .env
	docker-compose -f docker-compose.dev.yml build
	docker-compose -f docker-compose.dev.yml up -d
	docker-compose -f docker-compose.dev.yml exec app composer install
	docker-compose -f docker-compose.dev.yml exec app php artisan migrate:fresh --seed
	@echo "Development environment ready!"
	@echo "Access at: http://localhost:8000"
