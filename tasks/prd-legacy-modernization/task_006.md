# Task 6.0: Improve health and readiness checks

## Overview

Separate process liveness from dependency readiness and document safe operational responses.

## Requirements

- FR-08
- FR-10

## Subtasks

- [ ] 6.1 Preserve a dependency-free liveness response.
- [ ] 6.2 Add a readiness response with a bounded database check.
- [ ] 6.3 Return safe JSON and status codes for healthy and failed states.
- [ ] 6.4 Add unit and integration coverage.
- [ ] 6.5 Document endpoint semantics for operators.

## Implementation details

Follow the health/readiness contract in the TechSpec. Do not expose connection details or stack traces.

## Related acceptance criteria

- CA-06
- CA-07
- CA-09

## Task tests

- [ ] TU-02 — Health response serialization is safe.
- [ ] TI-02 — Liveness returns 200 JSON.
- [ ] TI-03 — Readiness returns 503 when the database is unavailable.
- [ ] E2E-01 — N/A; endpoint-level checks are sufficient.

## Relevant files

- `application/controllers/Health_Controller.php`
- `application/config/routes.php`
- `tests/`
- `README.md`
