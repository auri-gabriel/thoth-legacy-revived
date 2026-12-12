# Task 5.0: Extract and test project authorization rules

## Overview

Make project membership and role checks explicit and reusable. Deny unauthorized access before protected project data is loaded or returned.

## Requirements

- FR-05
- FR-07
- FR-09
- FR-10

## Subtasks

- [ ] 5.1 Inventory project access checks and role-sensitive controller methods.
- [ ] 5.2 Extract a focused authorization operation with explicit inputs and outcomes.
- [ ] 5.3 Apply the operation to the highest-risk project routes.
- [ ] 5.4 Add tests for owner, member, visitor, missing project, and unauthorized cases.
- [ ] 5.5 Verify existing allowed routes remain compatible.

## Implementation details

Keep database queries in models or adapters. Keep authorization decisions independent of Twig and response rendering.

## Related acceptance criteria

- CA-04
- CA-08
- CA-09

## Task tests

- [ ] TU-08 — Authorization decisions cover role and membership boundaries.
- [ ] TI-01 — Protected routes deny unauthorized requests.
- [ ] E2E-01 — Project navigation remains available to authorized users.

## Relevant files

- `application/controllers/Project_Controller.php`
- `application/controllers/Project_Member_Controller.php`
- `application/controllers/Project_Conducting_Controller.php`
- `application/models/Project_Model*.php`
- `application/services/`
- `tests/`
