# Task 1.0: Establish the PHP test and validation foundation

## Overview

Create a project-owned, deterministic PHP test structure and one documented validation entrypoint. Replace the placeholder failing npm test command with a command that runs the project checks in the supported Docker environment. This task MUST establish the foundation without changing user-facing application behaviour.

## Requirements

- FR-01: Define the supported runtime and reproducible validation path.
- FR-02: Provide documented test and build commands.
- FR-03: Provide a project-owned automated test suite and deterministic bootstrap.
- FR-10: Include documentation and a focused Conventional Commit.

## Subtasks

- [x] 1.1 Define the project test directory, PHPUnit configuration, and bootstrap without loading production data.
- [x] 1.2 Add a first deterministic test for an existing safe application contract, such as the health response serializer or a pure service boundary.
- [x] 1.3 Add Composer and/or Docker commands that run the PHP test suite with a non-zero exit code on failure.
- [x] 1.4 Replace the placeholder npm `test` command with the documented validation entrypoint while preserving the CSS build command.
- [x] 1.5 Document the validation workflow, Docker prerequisite, and known host limitation in the README.
- [x] 1.6 Run the applicable checks, review the diff, and record evidence.

## Implementation details

Use the TechSpec sections “System architecture”, “Implementation design”, “Security and operations”, and “Test approach”. Keep the initial test independent of MySQL where possible. Do not add a new testing framework if the existing Composer PHPUnit dependency can support the task. Do not change authentication or database schema in this task.

## Related acceptance criteria

- CA-01
- CA-02
- CA-09

## Task tests

- [x] TU-01 — Validation succeeds in the supported container. `npm test` passed; PHPUnit reported 3 tests and 4 assertions.
- [x] TU-02 — A failing check produces a non-zero status. An invalid PHPUnit configuration returned status 1 through the Composer test script.
- [x] TI-01 — The PHP test bootstrap loads project dependencies deterministically. The rebuilt image installed the lockfile and ran PHPUnit.
- [x] E2E-01 — N/A for this backend foundation task; no browser flow changes.

## Relevant files

- `package.json`
- `composer.json`
- `README.md`
- `Dockerfile`
- `docker-compose.yml`
- `tests/`
- `phpunit.xml` or `phpunit.xml.dist`
