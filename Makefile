# Raccourcis pour l'environnement de développement local (Docker Compose)

COMPOSE = docker compose
EXEC = $(COMPOSE) exec -T

# Applications avec Doctrine et PHPUnit (NavetteSimu n'en a pas encore)
PHP_APPS = morhent flottesimu

.PHONY: up reset test

# Démarre tous les services (build inclus)
up:
	$(COMPOSE) up -d --build

# Recrée la base de chaque application, applique les migrations, charge les fixtures
reset:
	@set -e; for app in $(PHP_APPS); do \
		echo "==> $$app"; \
		$(EXEC) $$app bin/console doctrine:database:drop --force --if-exists; \
		$(EXEC) $$app bin/console doctrine:database:create; \
		$(EXEC) $$app bin/console doctrine:migrations:migrate -n --allow-no-migration; \
		$(EXEC) $$app sh -c 'if bin/console list doctrine:fixtures --raw 2>/dev/null | grep -q fixtures:load; then bin/console doctrine:fixtures:load -n; else echo "doctrine-fixtures-bundle absent : fixtures ignorees"; fi'; \
	done

# Lance PHPUnit dans chaque application, comme la CI
test:
	@set -e; for app in $(PHP_APPS); do \
		echo "==> $$app"; \
		$(EXEC) $$app bin/phpunit; \
	done

APPS := morhent flottesimu navettesimu
DC_EXEC := docker compose exec -T -u $$(id -u):$$(id -g)
PHPSTAN_TARGETS := $(addprefix phpstan-,$(APPS))

.PHONY: cs cs-check phpstan $(PHPSTAN_TARGETS) simule-push

## Corrige le style dans les trois apps
cs:
	@for app in $(APPS); do \
		echo "==> $$app"; \
		$(DC_EXEC) $$app vendor/bin/php-cs-fixer fix || exit 1; \
	done

## Vérifie le style sans rien modifier (comme la CI)
cs-check:
	@status=0; \
	for app in $(APPS); do \
		echo "==> $$app"; \
		$(DC_EXEC) $$app vendor/bin/php-cs-fixer check --diff || status=1; \
	done; \
	exit $$status

phpstan: $(PHPSTAN_TARGETS)

$(PHPSTAN_TARGETS): phpstan-%:
	$(DC_EXEC) $* php bin/console cache:warmup --env=dev
	$(DC_EXEC) $* vendor/bin/phpstan analyse --memory-limit=1G

lint: cs-check phpstan

simule-push: lint test