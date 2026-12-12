# Task 4.0: Extract project creation and protocol copying use cases

## Overview

Move project creation orchestration and protocol copying behind explicit application services while preserving the existing form, redirect, activity log, and database behavior.

## Requirements

- FR-05: Use explicit inputs and dependencies.
- FR-07: Extract planning workflow orchestration.
- FR-08: Define transaction behavior for multi-write operations.

## Subtasks

- [ ] 4.1 Define project creation input and output.
- [ ] 4.2 Extract protocol-copy orchestration from CodeIgniter globals.
- [ ] 4.3 Add transaction handling or document the existing transaction limitation.
- [ ] 4.4 Update the controller to map HTTP input and output only.
- [ ] 4.5 Run regression tests and preserve route behavior.

## Implementation details

Follow the TechSpec application, domain, and adapter boundaries. Existing models MAY remain persistence adapters. Do not copy papers or membership records.

## Related acceptance criteria

- CA-02
- CA-05
- CA-06
- CA-07

## Task tests

- [ ] TU-08 — Valid project creation input produces the expected application command.
- [ ] TI-03 — Project creation persists the project and initial membership.
- [ ] E2E-01 — Existing project creation journey remains functional.

## Relevant files

- `application/controllers/Project_Controller.php`
- `application/services/ProjectProtocolService.php`
- `application/models/Project_Model.php`
- `tests/Unit/`
