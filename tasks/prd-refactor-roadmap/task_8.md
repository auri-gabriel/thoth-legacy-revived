# Task 8.0: Extract data extraction workflow rules

## Overview

Move extraction answer validation, status transitions, eligibility, and question-type handling behind application and domain boundaries.

## Requirements

- FR-07: Extract conducting workflow rules.
- FR-10: Test valid, invalid, and dependency-failure cases.

## Subtasks

- [ ] 8.1 Add characterization coverage for extraction behavior.
- [ ] 8.2 Extract extraction answer and status rules.
- [ ] 8.3 Extract extraction commands and queries.
- [ ] 8.4 Update controllers and preserve current responses.
- [ ] 8.5 Run regression and integration verification.

## Implementation details

Preserve text, single-choice, multiple-choice, and current extraction status semantics.

## Related acceptance criteria

- CA-02
- CA-04
- CA-07

## Task tests

- [ ] TU-12 — Extraction answer validation by question type.
- [ ] TI-06 — Extraction eligibility uses accepted quality records.
- [ ] E2E-05 — Data extraction journey remains functional.

## Relevant files

- `application/controllers/Extraction_Controller.php`
- `application/models/Extraction_Model.php`
- `application/models/ExtractionStatus.php`
