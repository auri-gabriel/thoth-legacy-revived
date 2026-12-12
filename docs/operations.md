# Thoth Operations Runbook

## Supported runtime

Use the production image built from `Dockerfile.production`. It uses PHP 8.1, Composer 2.8, Node.js 22 for asset compilation, and MySQL 5.7 compatibility.

## Configuration

Production MUST provide explicit values for `APP_BASE_URL`, `APP_ENCRYPTION_KEY`, `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_DATABASE`. The application rejects missing or known development values before CodeIgniter starts. Do not commit `.env` or generated application configuration files.

## Probes

- `/health` is dependency-free liveness. It returns JSON and HTTP 200 when the PHP/Apache process serves requests.
- `/health/readiness` performs a database connection check with a two-second timeout. It returns JSON and HTTP 200 when ready, or JSON and HTTP 503 when the database is unavailable.

Neither endpoint returns database hostnames, credentials, SQL, or stack traces.

## Validation

Run `npm run validate` from the repository root. It builds CSS, validates the Composer manifest and locked dependency advisories, runs PHP syntax validation, and runs the PHPUnit suite in the Docker web service. Run `docker build -f Dockerfile.production -t thoth:local .` to validate the production dependency and asset stages.

Run `npm run test:integration` when the local Docker database contains the application schema and seed data. The current integration check exercises project creation and initial owner membership inside a transaction and rolls the transaction back.

See [`docs/verification.md`](verification.md) for the latest repository and runtime smoke evidence, limitations, and outstanding work.

## Rollback

Each modernization increment is independently reversible by deploying its preceding focused Git commit. The completed increments do not change the database schema. Password migration is lazy: a legacy MD5 record is replaced only after successful authentication, and rollback does not restore a previously replaced hash.

## Known risks

- The tracked legacy `application/third_party/vendor` tree contains an old vfsStream source file that does not parse on PHP 8.1. It is not part of the Composer production dependency stage and requires a separate dependency migration.
- Sass compilation succeeds with existing deprecation warnings from legacy SCSS imports and Bootstrap APIs.
- Browser smoke testing requires the Playwright browser installation described by the QA report.
