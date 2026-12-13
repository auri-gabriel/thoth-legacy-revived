# Product Requirements Document: Extraction Status Domain Hardening

## Overview

Extraction completion is currently resolved by comparing two raw counts. The rule is simple and framework-independent, but its result uses untyped integers and accepts invalid negative counts without an explicit domain error.

This increment hardens the completion-status domain while preserving the current resolver signature, output shape, status values, and database schema. The broader extraction status enum remains outside this completion contract.

## Goals and success measures

- Represent completion statuses as explicit immutable domain values.
- Reject invalid negative question counts.
- Preserve equality-based completion semantics and legacy resolver results.
- Add deterministic unit coverage for complete, incomplete, empty, excess, and invalid counts.

## Functional requirements

- FR-01: The domain MUST define completion statuses Accepted (1) and Rejected (2).
- FR-02: Configured and answered question counts MUST be non-negative.
- FR-03: Equal configured and answered counts MUST resolve to Accepted.
- FR-04: Unequal configured and answered counts MUST resolve to Rejected.
- FR-05: The application resolver MUST preserve its `array{change: bool, status: int}` result contract.
- FR-06: The domain MUST NOT change the meaning of the broader `Unclassified`, `Duplicate`, or `Removed` extraction statuses.

## Acceptance criteria

- CA-01: Supported completion statuses return their existing persisted values.
- CA-02: Negative counts raise a domain validation exception.
- CA-03: Equal positive counts resolve to Accepted.
- CA-04: Zero configured and answered counts resolve to Accepted.
- CA-05: Unequal counts resolve to Rejected.
- CA-06: Existing resolver change detection remains compatible with integer and string old statuses.

## Constraints and out of scope

No schema, route, authorization, UI, or extraction-answer persistence change is in scope. The broader extraction status vocabulary requires no reinterpretation in this increment.

## Assumptions and open questions

The existing equality rule is the authoritative completion policy. Negative counts are invalid persistence or adapter data, not a supported business state.
