
# Thoth Legacy Revived

Thoth is a web platform that supports the workflow of a Systematic Literature Review (SLR), including project organization, extraction activities, and progress tracking.

This repository is a **revived and refactored** version of the original Thoth legacy codebase, carried out as a learning experience. It modernizes the front-end stack and improves the internal architecture while preserving the original feature set.

> For production usage and the latest features, visit **[Thoth 2.0](https://thoth-slr.com/)**.

## What changed from the original legacy

The original codebase used plain PHP views, monolithic controllers, and static Bootstrap dist files copied directly into the project. This revived version introduces the following changes:

### Twig template engine

All views were migrated from inline PHP to [Twig](https://twig.symfony.com/). This enforces a clean separation between presentation and logic, makes templates more readable, and enables template inheritance through layouts and partials.

### Controller refactoring

Several large, multi-responsibility controllers were broken down into smaller, focused controllers. This makes the routing and business logic easier to follow, test, and extend.

### npm-managed front-end dependencies

Static vendor JS and CSS files were removed from the repository. All front-end dependencies are now declared in `package.json` and installed via npm. This includes:

- [Bootstrap 5](https://getbootstrap.com/) (via npm, compiled from source)
- [DataTables](https://datatables.net/) with Bootstrap 5 integration
- [Highcharts](https://www.highcharts.com/)
- [Quill](https://quilljs.com/) rich text editor
- [Select2](https://select2.org/)
- [SweetAlert2](https://sweetalert2.github.io/)
- [JSZip](https://stuk.github.io/jszip/) and [pdfmake](http://pdfmake.org/)

### Bootstrap with SCSS

Instead of loading pre-compiled Bootstrap CSS from a `dist/` folder, the project now imports Bootstrap via SCSS. Custom styles live in `assets/scss/` and are compiled into a single `assets/css/theme.css` file using the `sass` CLI.

To rebuild styles:

```sh
npm run build-css
```

To watch for changes during development:

```sh
npm run watch-scss
```

### Docker and PHP upgrade

The project was fully Dockerized using Docker Compose, making local setup reproducible without any manual PHP/Apache configuration. The PHP runtime was upgraded from the original **PHP 5.x** to **PHP 8.1** (`php:8.1-apache`).

## Screenshot

<p align="center">
   <img src="./docs/readme/screenshot.png" alt="Thoth Systematic Review Platform Screenshot" width="800" />
</p>

<p align="center"><em>Example of the Thoth dashboard and progress tracking interface.</em></p>

## Tech stack

| Layer | Technology |
|---|---|
| Framework | CodeIgniter 3 (PHP 8.1) |
| Templating | Twig 3 |
| Styling | Bootstrap 5 · SCSS · Sass CLI |
| Front-end libs | DataTables · Highcharts · Quill · Select2 · SweetAlert2 |
| Package manager | npm (front-end) · Composer (PHP) |
| Database | MySQL 5.7 |
| Runtime | Docker / Docker Compose (`php:8.1-apache`) |

Supported tool versions are PHP 8.1, Composer 2.8, Node.js 22, npm 10, and MySQL 5.7. The version ranges are enforced by Composer, npm, and the Docker definitions.

## Getting started (Docker)

### 1) Clone the repository

```sh
git clone https://github.com/auri-gabriel/thoth.git
cd thoth
```

### 2) Install Node.js dependencies

```sh
npm ci
```

### 3) Build CSS

```sh
npm run build-css
```

### 4) Configure application files

```sh
cp application/config/database_sample.php application/config/database.php
cp application/config/config_sample.php application/config/config.php
```

Create a local .env file from .env.example and edit it for local settings.
Production deployments MUST provide explicit APP_BASE_URL, APP_ENCRYPTION_KEY,
DB_HOST, DB_USERNAME, DB_PASSWORD, and DB_DATABASE values. The application
rejects missing or development values before CodeIgniter starts in production.

### 5) Start containers

```sh
docker compose up --build
```

Application URL: [http://localhost:8080](http://localhost:8080)

### Validation

Run the project validation command from the repository root:

```sh
npm run validate
```

This command builds the CSS, runs PHP syntax validation, and runs the PHP test suite in the Docker `web` service. The syntax check excludes only the tracked legacy vendor tree documented in the operations runbook. Run only the PHP tests with:

```sh
npm test
```

Run only the PHP syntax check with:

```sh
npm run lint
```

The host environment does not need PHP or Composer installed. Docker is required for PHP validation. The PHPUnit configuration is stored in `phpunit.xml.dist`, and project tests are stored in `tests/`.

The dependency-free liveness probe is available at `/health` and returns JSON with HTTP 200. The database readiness probe is available at `/health/readiness`; it returns HTTP 200 with `ready` when the database accepts a short connection check, or HTTP 503 with `unavailable` without exposing connection details.

### 6) Initialize the database

```sh
docker exec -i <mysql_container_name> mysql -uthoth -pthoth thoth < docs/database/thoth.sql
```

Replace `<mysql_container_name>` with your actual container name (for example, `thoth-db-1`).

### 7) Session directory permissions (if needed)

If you get session path/permission errors:

```sh
mkdir -p application/cache/sessions
chmod 777 application/cache/sessions
```

### 8) Default credentials

Check the database seed data (or ask your admin) for available default users.

### 9) Stop containers

```sh
docker compose down -v
```

### 10) Xdebug (optional)

Xdebug is installed in the `web` container and is disabled by default.

Start the stack with debug mode enabled:

```sh
XDEBUG_MODE=debug,develop docker compose up --build
```

Then set a breakpoint in VS Code and start listening on port `9003`.

Because `xdebug.start_with_request=trigger`, only requests with a trigger will start debugging. Use one of these:

```text
Cookie: XDEBUG_TRIGGER=1
```

```text
Query string: ?XDEBUG_TRIGGER=1
```

For coverage commands, use:

```sh
XDEBUG_MODE=coverage docker compose run --rm web composer test:coverage
```

## Troubleshooting

- If login fails, confirm the SQL import was executed successfully.
- If sessions do not persist, verify `application/cache/sessions` exists and is writable.
- If containers fail to start, run `docker compose logs` to inspect service errors.
- If styles look broken, make sure you ran `npm run build-css` after installing dependencies.

## Contributing

Contributions are welcome. See [contributing.md](contributing.md) for contribution guidelines.

## Contributors

[![Contributors](https://contrib.rocks/image?repo=auri-gabriel/thoth-legacy-revived)](https://github.com/auri-gabriel/thoth-legacy-revived/graphs/contributors)

## License

This project is licensed under the MIT License. See [license.txt](license.txt) for details.

## Contact

For questions or support, open an issue in this repository: [auri-gabriel/thoth](https://github.com/auri-gabriel/thoth).

