# Product Requirements Document: Quality Assessment Domain Hardening

## Overview

Quality assessment currently calculates a weighted score through a framework-independent service, but the calculator accepts raw numeric statuses and unvalidated arrays. This leaves the paper-level quality result implicit and makes malformed answer configuration fail as generic PHP errors.

This increment hardens the paper-level quality evaluation contract. It MUST preserve the current score formula, status precedence, sparse question identifiers, database values, and application result shape. The aggregate `Total` status remains outside this increment because its product meaning is not confirmed.

## Goals and success measures

- Represent paper-level quality statuses as explicit domain values.
- Validate quality evaluation inputs before calculation.
- Preserve weighted score calculation and status precedence.
- Keep the domain independent of CodeIgniter and persistence.
- Add deterministic tests for valid inputs, incomplete answers, invalid configuration, and boundary values.

## Users and user stories

- US1: As a researcher, I want quality scores to use the configured weights and thresholds consistently so that paper eligibility is reliable.
- US2: As a maintainer, I want invalid quality configuration rejected at the domain boundary so that persistence and controllers do not receive ambiguous results.

## Scope and functional requirements

- FR-01: The domain MUST define paper-level quality statuses `Accepted`, `Rejected`, and `Unclassified` with values 1, 2, and 3.
- FR-02: The domain MUST reject unsupported paper-level quality statuses.
- FR-03: The domain MUST calculate each answer contribution as `answer * weight / 100`.
- FR-04: An answer below its configured minimum MUST produce `Rejected` unless the evaluation is incomplete.
- FR-05: A total score below the project minimum MUST produce `Rejected` unless the evaluation is incomplete.
- FR-06: An answer count different from the expected answer count MUST produce `Unclassified`.
- FR-07: The domain MUST preserve sparse question identifiers as array keys.
- FR-08: The application calculator MUST preserve its existing `score` and `status` array result contract during migration.
- FR-09: The meaning of quality status `Total` MUST NOT be changed by this increment.

## Acceptance criteria

- CA-01: Given each supported paper-level status, when it is created, then its existing integer value is returned.
- CA-02: Given an unsupported status, when it is created, then a domain validation exception is thrown.
- CA-03: Given complete valid answers, when calculation runs, then the weighted score and accepted status match the configured values.
- CA-04: Given a minimum answer or project threshold failure, when all answers are present, then the result is rejected.
- CA-05: Given missing answers, when calculation runs, then the result is unclassified.
- CA-06: Given sparse question identifiers, when calculation runs, then the configured answer and weight entries are paired by identifier.
- CA-07: Given missing or non-numeric configuration entries, when calculation runs, then a domain validation exception is thrown.
- CA-08: Given the existing quality evaluation flow, when calculation runs, then its returned array shape and persisted status values remain compatible.

## User experience and accessibility

This is an internal domain change. No routes, forms, labels, localization, or accessibility behaviour change. Existing controllers remain responsible for mapping domain exceptions to user-facing responses.

## Constraints and quality goals

- The existing MySQL schema and status values MUST remain unchanged.
- The domain MUST NOT depend on CodeIgniter, models, HTTP state, or database objects.
- PHP 8.1 compatibility MUST be preserved.
- The `Total` quality status remains an aggregate or legacy value pending product clarification.

## Out of scope

- Changing the score formula or quality thresholds.
- Defining the product meaning of `Total`.
- Changing quality roles, conflict resolution, or quality persistence.
- Rewriting legacy quality entities in one increment.

## Assumptions and open questions

- The calculator's current 1/2/3 statuses are paper-level evaluation statuses.
- Incomplete evaluation takes precedence over rejection because this is the current implementation behaviour.
- Existing callers provide numeric answer, weight, and threshold values after database hydration.
- The `Total` value is not a valid calculator result and remains outside the paper-level value object.
