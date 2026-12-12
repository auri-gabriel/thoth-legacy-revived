# Task 6.0: Improve health and readiness checks

## Overview

Separate process liveness from dependency readiness and document safe operational responses.

## Requirements

- FR-08
- FR-10

## Subtasks

- [x] 6.1 Preserve a dependency-free liveness response.
- [x] 6.2 Add a readiness response with a bounded database check.
- [x] 6.3 Return safe JSON and status codes for healthy and failed states.
- [x] 6.4 Add unit and integration coverage.
- [x] 6.5 Document endpoint semantics for operators.

## Implementation details

Follow the health/readiness contract in the TechSpec. Do not expose connection details or stack traces.

## Related acceptance criteria

- CA-06
- CA-07
- CA-09

## Task tests

- [x] TU-02 — Health response serialization is safe. HealthResponseTest covers safe liveness and readiness payloads.
- [x] TI-02 — Liveness returns 200 JSON. The framework-independent /health probe returns HTTP 200 with application/json and the documented body.
- [x] TI-03 — Readiness returns 503 when the database is unavailable. The framework-independent probe returned HTTP 503 and a safe JSON body.
- [x] E2E-01 — N/A; endpoint-level checks are sufficient.

## Relevant files

- `application/controllers/Health_Controller.php`
- `application/config/routes.php`
- `tests/`
- `README.md`
