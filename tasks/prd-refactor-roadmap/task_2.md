# Task 2.0: Add framework-independent application errors and input contracts

## Overview

Introduce safe application-level error categories and explicit input objects for the first extracted use cases. Preserve existing HTTP error mapping until a use case consumes the contracts.

## Requirements

- FR-05: Use explicit inputs and typed application failures.
- FR-06: Keep HTTP response mapping in controllers.
- FR-10: Test invalid and failure paths.

## Subtasks

- [ ] 2.1 Define safe application error categories.
- [ ] 2.2 Define the first project operation input contract.
- [ ] 2.3 Add unit tests for construction and invalid input.
- [ ] 2.4 Document controller mapping rules.

## Implementation details

Follow the TechSpec `Implementation design` and `Security and operations` sections. Do not replace existing exception handling in unrelated controllers.

## Related acceptance criteria

- CA-05
- CA-08
- CA-09

## Task tests

- [ ] TU-04 — Invalid input produces a safe validation error.
- [ ] TU-05 — Application errors do not contain secrets or framework details.

## Relevant files

- `application/services/`
- `tests/Unit/`
- `docs/architecture.md`
