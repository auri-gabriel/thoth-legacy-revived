# Task 2: Add selection rule value object

## Objective

Represent the supported study-selection criterion rules as an immutable domain value object.

## Requirements and criteria

- Implement `SelectionRule` for `All`, `At Least`, and `Any`.
- Reject unsupported rule names with `SelectionDomainException`.
- Add isolated unit tests for all supported and unsupported names.

## Traceability

- PRD: FR-02, FR-03; CA-03, CA-04.
- TechSpec: TU-03, TU-04.

## Verification

- Run the focused rule test and PHP syntax validation.
- Review the diff and create a focused commit.
