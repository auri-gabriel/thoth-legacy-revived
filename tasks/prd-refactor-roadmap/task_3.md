# Task 3.0: Add characterization coverage for project creation and protocol copying

## Overview

Capture current project creation and protocol-copy behavior before extracting it from `Project_Controller` and `ProjectProtocolService`.

## Requirements

- FR-03: Cover high-risk behavior before extraction.
- FR-10: Test business rules and dependency failures.

## Subtasks

- [ ] 3.1 Identify project creation persistence and logging effects.
- [ ] 3.2 Add isolated tests for protocol-copy ordering and source-to-target mapping.
- [ ] 3.3 Add failure-path coverage for incomplete source protocol data.
- [ ] 3.4 Record unresolved product semantics as follow-up questions.

## Implementation details

Do not change application behavior. Use fakes or adapters instead of a live database where possible.

## Related acceptance criteria

- CA-02
- CA-07
- CA-09

## Task tests

- [ ] TU-06 — Protocol sections are copied to the target project.
- [ ] TU-07 — Papers and memberships are not copied.
- [ ] TI-02 — Multi-write failure behavior is documented.

## Relevant files

- `application/services/ProjectProtocolService.php`
- `application/models/Project_Model.php`
- `application/controllers/Project_Controller.php`
- `tests/Unit/`
