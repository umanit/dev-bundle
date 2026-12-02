.DEFAULT_GOAL := help

PHP     ?= php
BIN     := vendor/bin

.PHONY: help lint phpcs phpcs_fix phpstan rector rector_fix test full_static_analyze

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | \
		awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-22s\033[0m %s\n", $$1, $$2}'

lint: ## Check PHP syntax (parallel-lint)
	$(PHP) $(BIN)/parallel-lint --exclude vendor .

phpcs: ## Check the coding standard (PHP_CodeSniffer)
	$(PHP) $(BIN)/phpcs --standard=phpcs.xml.dist

phpcs_fix: ## Automatically fix the coding standard (phpcbf)
	$(PHP) $(BIN)/phpcbf --standard=phpcs.xml.dist

phpstan: ## Run the PHPStan static analysis
	$(PHP) $(BIN)/phpstan analyse --configuration=phpstan.dist.neon --memory-limit=1G

rector: ## Show what Rector would change (dry-run)
	$(PHP) $(BIN)/rector process --dry-run

rector_fix: ## Apply Rector changes
	$(PHP) $(BIN)/rector process

test: ## Run the PHPUnit tests
	$(PHP) $(BIN)/phpunit

full_static_analyze: lint phpcs phpstan rector ## Run all static analyses (lint, phpcs, phpstan, rector)
