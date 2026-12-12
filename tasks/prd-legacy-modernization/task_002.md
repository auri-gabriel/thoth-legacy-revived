# Task 2.0: Make dependency resolution and runtime support reproducible

## Overview

Commit appropriate dependency lock metadata, define supported PHP and Node runtimes, and ensure Docker and local documentation use the same versions. Avoid unrelated dependency upgrades.

## Requirements

- FR-01
- FR-02
- FR-10

## Subtasks

- [ ] 2.1 Inventory Composer and npm dependency sources and current lock state.
- [ ] 2.2 Add or restore lockfiles using the existing package managers.
- [ ] 2.3 Define supported PHP, Node, npm, Composer, and MySQL versions.
- [ ] 2.4 Update Docker and setup documentation to match the supported versions.
- [ ] 2.5 Run clean-install and build checks where the environment permits.

## Implementation details

Follow the TechSpec external interface and dependency constraints. Record compatibility risks for CodeIgniter 3, PHP 8.1, Twig, and MySQL 5.7.

## Related acceptance criteria

- CA-01
- CA-09

## Task tests

- [ ] TU-01 — Clean dependency install uses committed lock metadata.
- [ ] TI-01 — Application dependencies load after installation.
- [ ] E2E-01 — N/A; no user journey change.

## Relevant files

- `composer.json`
- `composer.lock`
- `package.json`
- `package-lock.json`
- `Dockerfile`
- `README.md`
