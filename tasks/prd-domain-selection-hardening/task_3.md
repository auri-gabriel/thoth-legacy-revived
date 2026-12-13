# Task 3: Add selection evaluation result and policy

## Objective

Move the selection status policy into a pure domain component with typed inputs and outputs.

## Requirements and criteria

- Implement an immutable `SelectionEvaluation` result.
- Implement the pure `SelectionStatusPolicy`.
- Preserve protected statuses, exclusion precedence, rule semantics, and unchanged-result detection.
- Add regression tests for all policy branches and boundary cases.

## Traceability

- PRD: FR-04 through FR-09; CA-05 through CA-09.
- TechSpec: TU-05 through TU-09.

## Verification

- Run the focused policy tests and existing selection resolver tests.
- Run static analysis for the changed domain and selection files.
- Review the diff and create a focused commit.
