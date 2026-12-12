# Technical specification

## Summary

Implement a staged modernization baseline for the CodeIgniter 3 application. The first implementation cycle adds reproducible project validation, an explicit dependency-lock policy, a project-owned test structure, and safer environment configuration without changing user-facing business behaviour. Subsequent cycles use the same test and review gates to harden authentication, authorization, health/readiness checks, and domain boundaries.

The design keeps CodeIgniter controllers as delivery adapters and preserves existing models and services until each boundary is covered by tests. New business rules MUST be placed in testable application or domain classes rather than views or HTTP handlers.

## Context and constraints

- The repository has `application/controllers`, `application/models`, `application/services`, Twig views, CodeIgniter system code, Docker files, and npm Sass tooling.
- `package.json` has a placeholder failing `test` script. There is no project-owned `tests/` suite.
- `composer.json` defines legacy-compatible version constraints and the repository currently ignores `composer.lock`.
- The host lacks PHP; Docker is therefore required for PHP checks unless the environment changes.
- Existing configuration samples use environment variables for some values, but the production/development boundary requires explicit validation.
- The application uses `password_hash` in some paths and MD5 in registration. Authentication migration must be backward compatible and must not silently invalidate existing users.
- The application uses MySQL and sessions. Tests MUST avoid production data and SHOULD use isolated fakes or a dedicated test database.

## System architecture

### Current boundary map

- `index.php` and CodeIgniter routing: HTTP delivery boundary.
- `application/controllers`: request orchestration, currently mixed with business rules.
- `application/models`: database access and persistence-specific logic.
- `application/services`: reusable export and protocol operations.
- `application/libraries/domain`: legacy domain objects coupled to CodeIgniter loading.
- Twig views and assets: presentation boundary.
- Docker and environment variables: runtime and infrastructure boundary.

### Target incremental direction

- Keep controllers thin: parse input, call an application operation, map the result to an HTTP response.
- Keep persistence access in models or repository adapters.
- Move new reusable business rules into focused classes under `application/services` or a future domain namespace, with no view dependencies.
- Use explicit configuration validation at the runtime boundary.
- Add tests around pure rules first, then integration tests at database and HTTP boundaries.

Dependency direction MUST remain inward: views and controllers MAY depend on application operations; application operations MUST NOT depend on views; domain rules MUST NOT depend on HTTP, Twig, or database implementations.

## Implementation design

### Interfaces and contracts

#### Validation command

```text
project validation entrypoint -> exit status and human-readable diagnostics
```

The entrypoint MUST run the applicable PHP tests and front-end build. It MAY be a Composer script, npm script, or documented Docker command. A failing check MUST return a non-zero exit status.

#### Configuration validation

```text
RuntimeConfiguration::fromEnvironment(environment) -> RuntimeConfiguration
```

Required production values MUST be validated before use. Development defaults MAY exist only for local development and MUST be explicit in sample configuration. Error output MUST identify the missing configuration key without printing its value.

#### Password verification migration

```text
PasswordService::verifyAndUpgrade(plainText, storedHash) -> VerificationResult
```

The result MUST identify successful verification and whether a replacement modern hash is required. Modern hashes MUST use PHP's password hashing API. Legacy verification MUST be narrowly scoped to the known legacy format and MUST be removed after a separately approved data migration.

#### Health and readiness

```text
HealthController::index() -> JSON 200
HealthController::ready() -> JSON 200 or 503
```

The liveness response MUST not require the database. The readiness response MAY check required dependencies and MUST return only safe status information.

### Data models

#### ValidationResult — command outcome

| Field | Type | Required | Description |
|---|---|---|---|
| status | integer | yes | Process exit status. Zero means success. |
| checks | list | yes | Named checks and their outcomes. |
| diagnostics | list | yes | Safe messages for failed checks. |

#### Password verification result — authentication outcome

| Field | Type | Required | Description |
|---|---|---|---|
| verified | boolean | yes | Whether the supplied password is valid. |
| upgradedHash | string or null | yes | Replacement hash when a legacy hash was verified. |
| needsUpgrade | boolean | yes | Whether persistence should replace the stored hash. |

### External interfaces

| Interface | Purpose | Authentication | Timeout/retry | Failure handling |
|---|---|---|---|---|
| Docker PHP runtime | Run PHP, Composer, tests, and application | Local Docker access | N/A | Document image/build failure diagnostics |
| MySQL | Application persistence and readiness check | Environment-provided credentials | Short readiness connection timeout; no retry loop in request path | Return safe 503/readiness failure |
| npm registry | Install front-end dependencies | Local/package-manager configuration | Managed by npm | Use committed lockfile and report install failure |

## Security and operations

- `.env` files, local config overrides, database passwords, reset tokens, and session data MUST remain untracked.
- Production MUST disable display of PHP and database errors and MUST log actionable details without secrets.
- Password migration MUST use constant-time established password APIs. New registrations and resets MUST never use MD5.
- Authentication and project authorization changes MUST include invalid-input, failure, and unauthorized tests.
- The health endpoint MUST not reveal database hostnames, usernames, SQL, stack traces, or environment values.
- Validation MUST run in an isolated container or test database and MUST NOT mutate production data.
- Dependency upgrades MUST be reviewed for compatibility and security impact. The first cycle SHOULD avoid unrelated version upgrades.
- Rollback for each cycle is the focused Git commit and, for database changes, a separately documented migration rollback. The first cycle has no schema migration.

## Test approach

| ID | Test case | Acceptance criteria | Expected result |
|---|---|---|---|
| TU-01 | Validation command succeeds on the supported container | CA-01, CA-02 | All configured checks pass and exit 0 |
| TU-02 | Validation command propagates a failing check | CA-02 | A failing test/build returns non-zero |
| TU-03 | Configuration rejects missing production secret | CA-05 | Safe error names the key and process/request fails |
| TU-04 | Configuration accepts explicit development values | CA-01, CA-05 | Local setup remains usable |
| TU-05 | Modern password verifies without upgrade | CA-03 | Verification succeeds and no replacement is required |
| TU-06 | Known legacy password verifies and returns replacement hash | CA-03 | Verification succeeds and replacement uses modern API |
| TU-07 | Invalid password does not upgrade or disclose details | CA-04 | Verification fails with safe result |
| TU-08 | Unauthorized project request is denied | CA-04 | No protected data is returned |
| TI-01 | PHP test bootstrap loads application dependencies in the container | CA-01, CA-02 | Project-owned tests run deterministically |
| TI-02 | Liveness endpoint returns safe JSON | CA-06 | HTTP 200 and documented body/content type |
| TI-03 | Readiness endpoint handles unavailable database | CA-07 | HTTP 503 and safe body |
| E2E-01 | Existing login and project navigation smoke journey | CA-08 | Existing route and result remain compatible |

## Development sequencing

1. Establish the planning artifacts and baseline evidence.
2. Add a reproducible validation entrypoint, test bootstrap, and project test layout.
3. Make Composer and npm dependency resolution reproducible and document supported runtime versions.
4. Harden configuration and production-safe error handling.
5. Add password verification migration and authentication regression coverage.
6. Extract and test project membership and role authorization rules.
7. Improve liveness/readiness semantics and operational documentation.
8. Refactor the highest-risk controllers and models behind tested application operations.
9. Run code review and QA for each completed increment, then update the roadmap from findings.

## Compliance

This specification was derived from `tasks/prd-legacy-modernization/prd.md`, `AGENTS.md`, and all applicable files under `.codex/rules/`. The planning skills for PRD and TechSpec were read and followed. No application code is changed by this artifact. The task decomposition skill requires approval of the proposed task order before task files are created.
