# Task 8.0: Extract data extraction workflow rules

## Overview

Move extraction answer validation, status transitions, eligibility, and question-type handling behind application and domain boundaries.

## Requirements

- FR-07: Extract conducting workflow rules.
- FR-10: Test valid, invalid, and dependency-failure cases.

## Subtasks

- [x] 8.1 Add characterization coverage for extraction behavior. Covered by `ExtractionAnswerServiceTest`, `ExtractionStatusResolverTest`, `ExtractionStatusServiceTest`, and extraction query tests.
- [x] 8.2 Extract extraction answer and status rules.
- [x] 8.3 Extract extraction commands and queries.
- [x] 8.4 Update controllers and preserve current responses.
- [x] 8.5 Run regression and integration verification. `npm run validate` and `npm run test:integration` passed.

## Implementation details

Extraction planning CRUD commands are now isolated behind `ExtractionPlanningCommandService`; the isolated browser journey also passes.

Preserve text, single-choice, multiple-choice, and current extraction status semantics.

## Related acceptance criteria

- CA-02
- CA-04
- CA-07

## Task tests

- [x] TU-12 — Extraction answer validation by question type.
- [x] TI-06 — Extraction eligibility uses accepted quality records. `npm run test:integration` passed the extraction eligibility check.
- [x] E2E-05 — Data extraction journey remains functional. The isolated project 89 browser journey saved a text answer and observed `Done`.

## Relevant files

- `application/controllers/Extraction_Controller.php`
- `application/models/Extraction_Model.php`
- `application/models/ExtractionStatus.php`
