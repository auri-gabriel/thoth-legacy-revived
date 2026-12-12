# Task 3.0: Harden environment configuration and production-safe errors

## Overview

Make runtime configuration explicit and safe. Production MUST not rely on development credentials, display detailed errors, or expose database diagnostics.

## Requirements

- FR-06
- FR-10

## Subtasks

- [ ] 3.1 Define required environment variables and safe sample values.
- [ ] 3.2 Add configuration validation at the runtime boundary.
- [ ] 3.3 Ensure production error and database settings are safe.
- [ ] 3.4 Add tests for missing, valid, and development configuration.
- [ ] 3.5 Document deployment and rollback implications.

## Implementation details

Use `RuntimeConfiguration::fromEnvironment` as the logical contract. Do not print secret values. Preserve local development usability through explicit sample configuration.

## Related acceptance criteria

- CA-05
- CA-09

## Task tests

- [ ] TU-03 — Missing production secret is rejected safely.
- [ ] TU-04 — Explicit development configuration is accepted.
- [ ] TI-01 — Configuration loads in the application runtime.
- [ ] E2E-01 — N/A; no browser flow change.

## Relevant files

- `index.php`
- `application/config/config_sample.php`
- `application/config/database_sample.php`
- `application/config/config.php`
- `application/config/database.php`
- `.env.example`
- `README.md`
