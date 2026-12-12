# Task 4.0: Migrate legacy password verification safely

## Overview

Replace new MD5 password creation and add a backward-compatible upgrade path for known legacy hashes. Existing users MUST be able to sign in and have their password upgraded after successful verification.

## Requirements

- FR-04
- FR-10

## Subtasks

- [x] 4.1 Identify all password creation, verification, reset, and persistence paths.
- [x] 4.2 Implement a focused password verification service using established PHP APIs.
- [x] 4.3 Upgrade known legacy hashes only after successful verification.
- [x] 4.4 Update registration and reset flows to use modern hashing.
- [x] 4.5 Add regression tests for modern, legacy, invalid, and boundary inputs.
- [x] 4.6 Document the remaining data migration risk.

## Implementation details

Use the password verification contract in the TechSpec. Keep legacy support narrowly scoped. Do not log passwords or hashes.

## Related acceptance criteria

- CA-03
- CA-04
- CA-09

## Task tests

- [x] TU-05 — Modern hash verifies without upgrade. Covered by PasswordVerifierTest.
- [x] TU-06 — Legacy hash verifies and returns a modern replacement. Covered by PasswordVerifierTest.
- [x] TU-07 — Invalid password does not upgrade or disclose details. Covered by PasswordVerifierTest.
- [x] TI-01 — Login persistence updates only after successful verification. Login_Model now updates only after a verified result.
- [x] E2E-01 — Login smoke journey remains compatible. Disposable browser QA registered a user, logged out, and signed in again successfully.

## Relevant files

- `application/controllers/Login_Controller.php`
- `application/controllers/User_Controller.php`
- `application/models/Login_Model.php`
- `application/models/User_Model.php`
- `application/services/`
- `tests/`
