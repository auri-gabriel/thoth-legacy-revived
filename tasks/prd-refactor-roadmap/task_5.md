# Task 5.0: Extract project planning query services

## Overview

Move planning page data assembly from controllers and the general project model into focused query services.

## Requirements

- FR-07: Extract planning workflow responsibilities.
- FR-09: Separate read models from write models.

## Subtasks

- [x] 5.1 Define planning read model boundaries.
- [x] 5.2 Extract overview, protocol, and planning lookup queries.
- [x] 5.3 Update controllers without changing rendered view data.
- [x] 5.4 Add query-service tests and regression coverage.

## Implementation details

Preserve the current arrays and domain objects consumed by Twig until a separate view-model migration is approved.

## Related acceptance criteria

- CA-02
- CA-07
- CA-09

## Task tests

- [x] TU-09 — Planning query returns the current required sections.
- [x] E2E-02 — Planning page remains functional (browser smoke verified).

## Relevant files

- `application/controllers/Project_Controller.php`
- `application/models/Project_Model.php`
- `application/services/`
