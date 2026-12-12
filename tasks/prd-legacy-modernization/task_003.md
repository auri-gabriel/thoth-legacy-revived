# Task 3.0: Harden environment configuration and production-safe errors

## Overview

Make runtime configuration explicit and safe. Production MUST not rely on development credentials, display detailed errors, or expose database diagnostics.

## Requirements

- FR-06
- FR-10

## Subtasks

- [x] 3.1 Define required environment variables and safe sample values.
- [x] 3.2 Add configuration validation at the runtime boundary.
- [x] 3.3 Ensure production error and database settings are safe.
- [x] 3.4 Add tests for missing, valid, and development configuration.
- [x] 3.5 Document deployment and rollback implications.

## Implementation details

Use `RuntimeConfiguration::fromEnvironment` as the logical contract. Do not print secret values. Preserve local development usability through explicit sample configuration.

## Related acceptance criteria

- CA-05
- CA-09

## Task tests

- [x] TU-03 — Missing production secret is rejected safely. The bootstrap returned status 1 and a generic message without secret values.
- [x] TU-04 — Explicit development configuration is accepted. Unit coverage verifies local defaults.
- [x] TI-01 — Configuration loads in the application runtime. The Docker bootstrap loaded the validator before CodeIgniter.
- [x] E2E-01 — N/A; no browser flow change.

## Relevant files

- `index.php`
- `application/config/config_sample.php`
- `application/config/database_sample.php`
- `application/config/config.php`
- `application/config/database.php`
- `.env.example`
- `README.md`
