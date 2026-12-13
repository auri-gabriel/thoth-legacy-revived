# Task 4: Adapt the application resolver

## Objective

Use the hardened selection domain from the existing application resolver without changing external contracts.

## Requirements and criteria

- Keep the current resolver method signature and array result shape.
- Convert legacy status and rule values at the resolver boundary.
- Preserve the original status representation when no change occurs.
- Preserve existing gateway calls and selection evaluation service behaviour.
- Add or update compatibility tests.

## Traceability

- PRD: FR-09, FR-10; CA-09, CA-10.
- TechSpec: TU-10, TI-01.

## Verification

- Run all selection unit tests and relevant integration tests.
- Run architecture and static-analysis checks.
- Review the diff and create a focused commit.
