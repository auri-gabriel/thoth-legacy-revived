# Task 9.0: Extract reporting and export query preparation

## Overview

Move reporting and export data assembly into focused query services while preserving export formats, authorization, and view contracts.

## Requirements

- FR-09: Separate read models from write models.
- FR-10: Test project isolation and export behavior.

## Subtasks

- [x] 9.1 Extract reporting query composition.
- [x] 9.2 Complete explicit export data contracts.
- [x] 9.3 Preserve DOCX, LaTeX, and BibTeX output (verified against the seeded project runtime).
- [x] 9.4 Add project isolation and failure-path tests.
- [x] 9.5 Run regression and integration verification. `npm run validate` and `npm run test:integration` passed.

## Implementation details

Keep rendering separate from authorization and data loading. Reuse the existing export services where appropriate.

## Related acceptance criteria

- CA-02
- CA-04
- CA-07

## Task tests

- [x] TU-13 — Reporting query preserves current data contract.
- [x] TI-07 — Unauthorized project export is rejected. `npm run test:integration` passed the export authorization decision check for a non-member.
- [x] E2E-06 — Supported exports remain functional.

## Relevant files

- `application/controllers/Project_Export_Controller.php`
- `application/models/Project_Model_Reports.php`
- `application/services/exports/`
