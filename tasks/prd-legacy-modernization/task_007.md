# Task 7.0: Refactor high-risk controllers behind tested application operations

## Overview

Use evidence from prior cycles to refactor the highest-risk multi-responsibility controllers and models behind focused operations while preserving public routes and behaviour.

## Requirements

- FR-07
- FR-09
- FR-10

## Subtasks

- [ ] 7.1 Select the next controller from complexity, defect, and authorization evidence.
- [ ] 7.2 Extract one cohesive application operation.
- [ ] 7.3 Add regression tests before and after the extraction.
- [ ] 7.4 Preserve route, response, and persistence contracts.
- [ ] 7.5 Update architecture documentation and record trade-offs.

## Implementation details

Do not perform a broad rewrite. Each extraction MUST be independently deployable and reversible.

## Related acceptance criteria

- CA-08
- CA-09

## Task tests

- [ ] TU-01 — Extracted operation covers business rules.
- [ ] TI-01 — Persistence contract remains compatible.
- [ ] E2E-01 — Critical user journey remains compatible.

## Relevant files

- `application/controllers/`
- `application/models/`
- `application/services/`
- `tests/`
- `docs/`
