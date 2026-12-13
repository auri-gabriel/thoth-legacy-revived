# Task 1: Add selection status value object

## Objective

Represent the existing persisted study-selection statuses as an immutable, framework-independent domain value object.

## Requirements and criteria

- Implement `SelectionStatus` with the existing values: 1 through 5.
- Accept integral strings from legacy persistence adapters.
- Reject unsupported and non-integral values with `SelectionDomainException`.
- Expose the persisted integer value and protected-status behaviour.
- Add isolated unit tests for valid, invalid, and protected statuses.

## Traceability

- PRD: FR-01, FR-03, FR-04; CA-01, CA-02, CA-05.
- TechSpec: TU-01, TU-02, TU-05.

## Verification

- Run the focused status test.
- Run the relevant PHP syntax check.
- Review the diff for framework and persistence independence.
