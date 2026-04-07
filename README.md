#  Orders microservice

---

## Requirements

- Docker >= 24
- Docker Compose >= 2
- Composer (optional, only if running outside Docker)

---

## Available Containers

| Service    | Description                |
|------------|----------------------------|
| `php`      | PHP 8.4 FPM container      |
| `nginx`    | Nginx web server container |
| `db`       | MySQL 8 database container |
| `rabbitmq` | RabbitMQ 3                 |

---

## Commands

### Start / Stop / Restart

```bash
make install          -> Only the first time
make start            -> Start all containers (PHP, Nginx, MySQL)
make stop             -> Stop all containers
make restart          -> Restart all containers
make clean            -> Removes all containers
make restart-workers  -> Restarts async workers
make start            -> start all containers
make start-build      -> start with build
make rebuild          -> force rebuild (fix conflicts)
make stop             -> stop all containers
make restart          -> restart containers
make reset            -> full reset (containers + volumes)
make prune            -> remove unused containers
make ps               -> show containers
make reset-db         -> remove DB container only
make php              -> enter PHP container
make symfony cmd="..."
make mysql            -> access MySQL
make composer cmd="install"
make doctrine cmd="database:create"
make install          -> full install
make test             -> run tests
make cc               -> clear cache