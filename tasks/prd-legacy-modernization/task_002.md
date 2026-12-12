# Task 2.0: Make dependency resolution and runtime support reproducible

## Overview

Commit appropriate dependency lock metadata, define supported PHP and Node runtimes, and ensure Docker and local documentation use the same versions. Avoid unrelated dependency upgrades.

## Requirements

- FR-01
- FR-02
- FR-10

## Subtasks

- [x] 2.1 Inventory Composer and npm dependency sources and current lock state.
- [x] 2.2 Add or restore lockfiles using the existing package managers.
- [x] 2.3 Define supported PHP, Node, npm, Composer, and MySQL versions.
- [x] 2.4 Update Docker and setup documentation to match the supported versions.
- [x] 2.5 Run clean-install and build checks where the environment permits.

## Implementation details

Follow the TechSpec external interface and dependency constraints. Record compatibility risks for CodeIgniter 3, PHP 8.1, Twig, and MySQL 5.7.

## Related acceptance criteria

- CA-01
- CA-09

## Task tests

- [x] TU-01 — Clean dependency install uses committed lock metadata. Composer and npm lockfiles were used by the production image build and `npm ci`.
- [x] TI-01 — Application dependencies load after installation. The production image build completed Composer installation and optimized autoload generation.
- [x] E2E-01 — N/A; no user journey change.

## Relevant files

- `composer.json`
- `composer.lock`
- `package.json`
- `package-lock.json`
- `Dockerfile`
- `README.md`
