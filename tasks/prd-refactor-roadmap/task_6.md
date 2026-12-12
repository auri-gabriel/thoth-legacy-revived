# Task 6.0: Extract study selection workflow rules

## Overview

Move study-selection authorization, criteria evaluation, status transitions, notes, and conflict handling behind application and domain boundaries.

## Requirements

- FR-07: Extract conducting workflow rules.
- FR-08: Define transaction behavior.
- FR-10: Test valid, invalid, conflict, and dependency-failure cases.

## Subtasks

- [x] 6.1 Add characterization coverage for current selection behavior. Covered by `SelectionStatusResolverTest`, `SelectionEvaluationServiceTest`, `SelectionCommandServiceTest`, and conflict query tests.
- [x] 6.2 Extract selection status and eligibility rules.
- [x] 6.3 Extract selection commands and queries.
- [x] 6.4 Update controllers and preserve AJAX responses.
- [x] 6.5 Run regression and integration verification.

## Implementation details

Preserve Accepted, Rejected, Unclassified, Duplicate, and Removed semantics and existing role permissions. Project-scoped integration verification passes; the browser journey remains outstanding.

## Related acceptance criteria

- CA-02
- CA-04
- CA-07

## Task tests

- [x] TU-10 — Selection status transitions and criteria rules.
- [x] TI-04 — Selection conflict resolution remains project-scoped. `npm run test:integration` passed the project-scoped workflow boundary check.
- [ ] E2E-03 — Study selection journey remains functional.

## Relevant files

- `application/controllers/Selection_Controller.php`
- `application/models/Selection_Model.php`
- `application/models/Project_Model_Papers.php`
