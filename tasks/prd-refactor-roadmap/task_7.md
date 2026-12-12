# Task 7.0: Extract quality assessment workflow rules

## Overview

Move quality scoring, thresholds, member evaluations, status transitions, and conflict handling behind application and domain boundaries.

## Requirements

- FR-07: Extract conducting workflow rules.
- FR-08: Define transaction behavior.
- FR-10: Test scoring and failure behavior.

## Subtasks

- [x] 7.1 Add characterization coverage for current quality behavior. Covered by `QualityScoreCalculatorTest`, `QualityEvaluationServiceTest`, `QualityCommandServiceTest`, and conflict query tests.
- [x] 7.2 Extract score and threshold calculations.
- [x] 7.3 Extract quality commands and queries.
- [x] 7.4 Update controllers and preserve current responses.
- [x] 7.5 Run regression and integration verification.

## Implementation details

Quality planning CRUD commands are now isolated behind `QualityPlanningCommandService`; authorized project-scoped integration verification and the isolated browser journey pass.

Preserve current status vocabulary and the meaning of configured score weights and thresholds until product decisions approve changes.

## Related acceptance criteria

- CA-02
- CA-05
- CA-07

## Task tests

- [x] TU-11 — Weighted score and threshold boundary cases.
- [x] TU-12 — Member and conflict quality evaluation orchestration.
- [x] TI-05 — Quality conflict resolution remains authorized and project-scoped. `npm run test:integration` passed the project-scoped workflow boundary check.
- [x] E2E-04 — Quality assessment journey remains functional. The isolated project 89 browser journey selected the `Yes` score for Q1 and observed `Accepted` with a valid JSON response.

## Relevant files

- `application/controllers/Quality_Controller.php`
- `application/models/Quality_Model.php`
- `application/models/QAStatus.php`
