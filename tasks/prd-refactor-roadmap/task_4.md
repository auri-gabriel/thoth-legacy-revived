# Task 4.0: Extract project creation and protocol copying use cases

## Overview

Move project creation orchestration and protocol copying behind explicit application services while preserving the existing form, redirect, activity log, and database behavior.

## Requirements

- FR-05: Use explicit inputs and dependencies.
- FR-07: Extract planning workflow orchestration.
- FR-08: Define transaction behavior for multi-write operations.

## Subtasks

- [x] 4.1 Define project creation input and output.
- [x] 4.2 Extract protocol-copy orchestration from CodeIgniter globals.
- [x] 4.3 Add transaction handling or document the existing transaction limitation.
- [x] 4.4 Update the controller to map HTTP input and output only.
- [x] 4.5 Run regression tests and preserve route behavior.

## Implementation details

Follow the TechSpec application, domain, and adapter boundaries. Existing models MAY remain persistence adapters. Do not copy papers or membership records.

## Related acceptance criteria

- CA-02
- CA-05
- CA-06
- CA-07

## Task tests

- [x] TU-08 — Valid project creation input produces the expected application command.
- [x] TU-09 — Project creation executes through the transaction boundary.
- [x] TI-03 — Project creation persists the project and initial membership inside a transaction-scoped integration check; the check rolls back all writes.
- [x] E2E-01 — Existing project creation journey remains functional. The authenticated browser created temporary project 86, verified the overview redirect and owner access, then deleted it through the dashboard; database verification found no remaining project, membership, or activity records.

## Relevant files

- `application/controllers/Project_Controller.php`
- `application/services/ProjectProtocolService.php`
- `application/models/Project_Model.php`
- `tests/Unit/`
