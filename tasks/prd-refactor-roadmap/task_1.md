# Task 1.0: Introduce an explicit project access application boundary

## Overview

Move project membership lookup and authorization evaluation behind explicit, framework-independent contracts while preserving the current `Pattern_Controller::validate_level()` behavior, session level assignment, redirects, and route authorization.

This task is the first executable modernization slice. It creates a reusable seam for later project planning and conducting use cases without changing product permissions.

## Requirements

- FR-02: Preserve existing route and database compatibility.
- FR-04: Represent project authorization through an application-level contract.
- FR-05: Use explicit inputs and dependencies.
- FR-06: Keep HTTP behavior in controllers.
- FR-10: Test authorization behavior independently of CodeIgniter.

## Subtasks

- [ ] 1.1 Add a framework-independent project membership reader contract.
- [ ] 1.2 Add an application service that combines membership lookup with `ProjectAuthorization`.
- [ ] 1.3 Add a CodeIgniter model adapter for the existing `Project_Model::get_level()` method.
- [ ] 1.4 Update `Pattern_Controller::validate_level()` to use the application boundary while preserving current session and redirect behavior.
- [ ] 1.5 Add unit tests for authorized, missing-membership, and disallowed-role outcomes.
- [ ] 1.6 Run validation, review the diff, and record the completed task.

## Implementation details

Follow the interfaces and dependency direction in the TechSpec sections `System architecture` and `Interfaces and contracts`. Keep the existing array result shape from `ProjectAuthorization::decide()` unless the adapter boundary requires an internal richer result. Do not change allowed role lists, routes, redirects, or database queries.

The application service MUST be constructible in a unit test without CodeIgniter. The framework adapter MAY accept the existing model object as a temporary persistence adapter.

## Related acceptance criteria

- CA-02
- CA-03
- CA-04
- CA-08
- CA-09

## Task tests

- [ ] TU-01 — Authorized membership returns an authorized decision and level.
- [ ] TU-02 — Missing membership returns `membership_required`.
- [ ] TU-03 — A member with a disallowed level returns `role_not_allowed`.
- [ ] TI-01 — Existing controller authorization still sets the session level and redirects unauthorized users.

## Relevant files

- `application/services/ProjectAuthorization.php`
- `application/controllers/Pattern_Controller.php`
- `application/models/Project_Model.php`
- `tests/bootstrap.php`
- `tests/Unit/ProjectAuthorizationTest.php`
