# =========================================================
# Makefile for Symfony 8 with Docker
# =========================================================

PROJECT_NAME = sns

DOCKER = docker compose --env-file .env.dev

PHP_CONTAINER = $(PROJECT_NAME)_php
NGINX_CONTAINER = $(PROJECT_NAME)_nginx
DB_CONTAINER = $(PROJECT_NAME)_db

# ---------------------------------------------------------
# Start all services
start:
	$(DOCKER) up -d --remove-orphans

# Start and build all services
start-build:
	$(DOCKER) up -d --build --remove-orphans

# Force rebuild containers
rebuild:
	$(DOCKER) up -d --build --force-recreate

# Stop all services
stop:
	$(DOCKER) down

# Restart everything
restart: stop start

# Full reset (containers, volumes, cache)
reset:
	$(DOCKER) down -v --remove-orphans
	docker builder prune -f

# Remove unused containers
prune:
	docker container prune -f

# Show containers status
ps:
	$(DOCKER) ps -a

# Remove only DB container (useful for conflicts)
reset-db:
	docker rm -f $(DB_CONTAINER) || true

# ---------------------------------------------------------
# Enter PHP container
php:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php bash

# Run Symfony commands inside PHP container
symfony:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php php bin/console $(cmd)

# Access MySQL
mysql:
	$(DOCKER) exec db mysql -u symfony -p$(MYSQL_PASSWORD)

# ---------------------------------------------------------
# Logs
logs:
	$(DOCKER) logs -f

# ---------------------------------------------------------
# Composer
composer:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php composer $(cmd)

# ---------------------------------------------------------
# Doctrine
doctrine:
	$(DOCKER) exec php php bin/console doctrine:$(cmd)

migration:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php php bin/console make:migration

apply-migration:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php php bin/console doctrine:migrations:migrate

# ---------------------------------------------------------
# Tests
test:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php vendor/bin/phpunit --display-warnings --display-notices --display-deprecations --coverage-text

# ---------------------------------------------------------
# Cache clear
cc:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php bin/console cache:clear

# ---------------------------------------------------------
# Workers
restart-workers:
	$(DOCKER) exec php php bin/console messenger:stop-workers
	$(DOCKER) exec -d php php bin/console messenger:consume async --time-limit=3600

# ---------------------------------------------------------
# Install project (start containers + composer + DB)
install: start
	@echo "Installing Composer dependencies..."
	$(DOCKER) exec -u $$(id -u):$$(id -g) php composer install -d /var/www
	@echo "Creating database..."
	$(DOCKER) exec -u $$(id -u):$$(id -g) php php bin/console doctrine:database:create --if-not-exists
	@echo "Running migrations (if any)..."
	$(DOCKER) exec -u $$(id -u):$$(id -g) php php bin/console doctrine:migrations:migrate --no-interaction || true
	@echo "Installation complete!"

# ---------------------------------------------------------
# Check Infection coverage (mutation tests)
infection:
	$(DOCKER) exec -u $$(id -u):$$(id -g) php vendor/bin/infection


# =========================================================
# Usage:
#   make start            -> start all containers
#   make start-build      -> start with build
#   make rebuild          -> force rebuild (fix conflicts)
#   make stop             -> stop all containers
#   make restart          -> restart containers
#   make reset            -> full reset (containers + volumes)
#   make prune            -> remove unused containers
#   make ps               -> show containers
#   make reset-db         -> remove DB container only
#   make php              -> enter PHP container
#   make symfony cmd="..."
#   make mysql            -> access MySQL
#   make composer cmd="install"
#   make doctrine cmd="database:create"
#   make install          -> full install
#   make test             -> run tests
#   make cc               -> clear cache
# =========================================================