# Product Requirements Document: Study Selection Domain Hardening

## Overview

Thoth currently evaluates study-selection criteria through a framework-independent service, but the domain contract is still represented by mutable legacy objects, loose status values, and raw rule strings. This makes invalid states easy to create and keeps the meaning of the selection workflow implicit.

This change hardens the study-selection domain incrementally. It MUST preserve the current study-selection behaviour, database schema, controller contracts, and persisted status values while making the domain rules explicit, typed, and independently testable.

## Goals and success measures

- Represent valid study-selection statuses and rules with explicit domain types.
- Reject invalid selection rules and invalid status transitions at the domain boundary.
- Preserve the current rule semantics: `All`, `At Least`, and `Any`; exclusion matches take precedence; `Duplicate` and `Removed` remain unchanged.
- Keep selection business logic independent of CodeIgniter, models, persistence, and HTTP concerns.
- Add deterministic unit coverage for valid values, invalid values, boundaries, and existing workflow behaviour.
- Migrate the existing selection evaluation path without changing its externally observable response or database vocabulary.

## Users and user stories

- US1: As a researcher, I want study-selection decisions to follow the configured rules consistently so that paper classification is reliable.
- US2: As a reviser or administrator, I want duplicate and removed papers to remain protected from automatic reclassification so that manual workflow decisions are not lost.
- US3: As a maintainer, I want invalid selection data rejected at the domain boundary so that application services and persistence adapters receive valid values.

## Scope and functional requirements

- FR-01: The domain MUST define the supported selection statuses `Accepted`, `Rejected`, `Unclassified`, `Duplicate`, and `Removed` with their existing integer values.
- FR-02: The domain MUST define the supported selection rules `All`, `At Least`, and `Any`.
- FR-03: Domain factories or constructors MUST reject unsupported status and rule values with explicit domain exceptions.
- FR-04: The selection domain MUST preserve `Duplicate` and `Removed` statuses during automatic criteria evaluation.
- FR-05: The selection domain MUST evaluate exclusion criteria before inclusion criteria.
- FR-06: The `All` rule MUST match only when every configured criterion has been evaluated.
- FR-07: The `At Least` rule MUST match when every pre-selected criterion has been evaluated.
- FR-08: The `Any` rule MUST match when at least one criterion has been evaluated.
- FR-09: The domain MUST expose whether evaluation changed the paper status, so persistence is not performed when no change occurred.
- FR-10: The application service MUST adapt legacy gateway data into the hardened domain types without changing its public command contract.

## Acceptance criteria

- CA-01: Given each supported status value, when it is created, then the corresponding domain status is returned with the same persisted integer value.
- CA-02: Given an unsupported status value, when it is created, then the domain rejects it with a domain validation exception.
- CA-03: Given each supported rule, when it is created, then the corresponding domain rule is returned.
- CA-04: Given an unsupported rule, when it is created, then the domain rejects it with a domain validation exception.
- CA-05: Given a paper with `Duplicate` or `Removed` status, when criteria are evaluated, then the status remains unchanged and the result reports no change.
- CA-06: Given matching inclusion and exclusion criteria, when criteria are evaluated, then the result is `Rejected`.
- CA-07: Given the `All`, `At Least`, and `Any` rules, when their matching conditions are met, then the result is `Accepted` unless an exclusion matches.
- CA-08: Given criteria that do not match either rule, when criteria are evaluated, then the result is `Unclassified`.
- CA-09: Given a matching result equal to the current status, when evaluation completes, then the result reports no change.
- CA-10: Given the existing selection evaluation use case, when a criterion is selected or deselected, then the existing gateway calls and returned status/change payload remain compatible.
- CA-11: Given the complete automated test suite and static checks, when validation runs, then all applicable checks pass.

## User experience and accessibility

This is an internal domain hardening change. It does not add or change user interface elements, routes, labels, localization, or accessibility behaviour. Existing controller error handling MUST remain responsible for converting domain validation failures into the current user-facing response.

## Constraints and quality goals

- The existing MySQL schema and persisted status values MUST remain unchanged.
- The domain MUST NOT depend on CodeIgniter globals, controllers, models, database objects, sessions, or view data structures.
- The implementation MUST remain compatible with PHP 8.1.
- Domain types SHOULD be immutable after construction.
- Domain tests MUST be isolated, deterministic, and independent of databases and HTTP requests.
- Error messages MUST NOT expose SQL, credentials, or internal infrastructure details.

## Out of scope

- Changing the study-selection business policy or status meanings.
- Adding new selection rules, roles, statuses, or automatic duplicate detection.
- Changing database schema or migrations.
- Rewriting all legacy domain entities in one change.
- Moving controller authorization into the domain.
- Hardening quality assessment, extraction, project protocol, or paper metadata in this increment.

## Assumptions and open questions

- The current integer status values and rule names are the authoritative compatibility contract.
- `At Least` means that all pre-selected criteria must be evaluated, including when no criteria are pre-selected; this preserves the current implementation and requires explicit regression coverage.
- The existing `SelectionCriterion` contract remains the input boundary during this increment.
- The next domain-hardening increment MAY apply the same approach to quality assessment after this selection slice is reviewed and verified.
