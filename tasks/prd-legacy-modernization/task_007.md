# Task 7.0: Refactor high-risk controllers behind tested application operations

## Overview

Use evidence from prior cycles to refactor the highest-risk multi-responsibility controllers and models behind focused operations while preserving public routes and behaviour.

## Requirements

- FR-07
- FR-09
- FR-10

## Subtasks

- [x] 7.1 Select the next controller from complexity, defect, and authorization evidence. The LaTeX export path was selected because its controller mixed request handling with section-specific model orchestration.
- [x] 7.2 Extract one cohesive application operation into LatexExportDataService.
- [x] 7.3 Add regression tests before and after the extraction. The service has isolated tests with a fake model adapter.
- [x] 7.4 Preserve route, response, and persistence contracts. Existing route names, output keys, and model methods remain unchanged.
- [x] 7.5 Update architecture documentation and record trade-offs in docs/architecture.md.

## Implementation details

Do not perform a broad rewrite. Each extraction MUST be independently deployable and reversible.

## Related acceptance criteria

- CA-08
- CA-09

## Task tests

- [x] TU-01 — Extracted operation covers the section-to-model business rules. 2 tests pass.
- [x] TI-01 — Persistence contract remains compatible. The operation calls the existing model read methods and preserves their result keys.
- [x] E2E-01 — Critical user journey remains compatible. Disposable browser QA reached the authenticated project overview and planning routes after registration and login.

## Relevant files

- `application/controllers/`
- `application/models/`
- `application/services/`
- `tests/`
- `docs/`
