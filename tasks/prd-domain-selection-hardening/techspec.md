# Technical specification

## Summary

Introduce framework-independent value objects for study-selection statuses and rules, plus a domain result object for automatic status evaluation. Keep `SelectionStatusResolver` as the application-facing orchestration entry point during migration. The resolver will validate legacy gateway values at its boundary, use typed domain values internally, and return the existing `status` and `change` array shape.

This is an incremental migration. It does not move persistence, authorization, or HTTP concerns into the domain and does not change the database schema.

## Context and constraints

The current `SelectionStatusResolver` contains the correct selection policy but accepts raw strings and `int|string` statuses. Legacy `SelectionCriterion` objects are still produced by CodeIgniter models. The application service and controllers depend on the resolver's current array result.

The implementation MUST preserve PHP 8.1 compatibility, existing integer status values, existing rule names, current duplicate/removed precedence, and current controller response contracts.

## System architecture

Add framework-independent classes under `application/libraries/domain/selection/`:

- `SelectionStatus`: immutable value object and enum-like compatibility type for persisted selection statuses.
- `SelectionRule`: immutable value object for `All`, `At Least`, and `Any`.
- `SelectionEvaluation`: immutable result containing the resolved status and whether persistence is required.
- `SelectionDomainException`: domain validation exception.
- `SelectionStatusPolicy`: pure domain policy that evaluates configured criteria.

The dependency direction is:

```text
SelectionEvaluationService
|
v
SelectionStatusResolver (legacy-compatible application adapter)
|
v
SelectionStatusPolicy -> SelectionStatus, SelectionRule, SelectionEvaluation
^
|
SelectionCriterion legacy-compatible input
```

The domain classes MUST NOT require CodeIgniter, model classes, database connections, HTTP state, or application service classes.

## Implementation design

### Interfaces and contracts

```text
SelectionStatus::fromPersisted(int|string $value) -> SelectionStatus
SelectionStatus::value() -> int
SelectionStatus::isProtected() -> bool

SelectionRule::fromName(string $name) -> SelectionRule
SelectionRule::name() -> string

SelectionStatusPolicy::evaluate(
    array $inclusionCriteria,
    array $exclusionCriteria,
    array $evaluatedCriteria,
    SelectionRule $inclusionRule,
    SelectionRule $exclusionRule,
    SelectionStatus $currentStatus
) -> SelectionEvaluation

SelectionEvaluation::status() -> SelectionStatus
SelectionEvaluation::changed() -> bool
```

`SelectionStatus::fromPersisted()` MUST accept numeric strings because legacy model values may arrive as strings. It MUST reject non-integral, non-supported values. `SelectionRule::fromName()` MUST reject unsupported names.

`SelectionStatusResolver::resolve()` remains compatible with the current signature and return value:

```text
resolve(...) -> array{status: int|string, change: bool}
```

The adapter MUST return the original status representation when no change occurs, including a string representation such as `'4'`, to preserve current behaviour. When a new status is resolved, it MUST return the persisted integer value.

### Data models

#### SelectionStatus — persisted paper-selection status

| Field | Type | Required | Description |
|---|---|---|---|
| value | int | yes | One of 1 through 5 with the existing meanings |
| name | string | derived | Stable domain name for diagnostics and tests |

Supported values: `1 Accepted`, `2 Rejected`, `3 Unclassified`, `4 Duplicate`, `5 Removed`.

#### SelectionRule — criteria matching rule

| Field | Type | Required | Description |
|---|---|---|---|
| name | string | yes | `All`, `At Least`, or `Any` |

#### SelectionEvaluation — policy result

| Field | Type | Required | Description |
|---|---|---|---|
| status | SelectionStatus | yes | The resolved paper status |
| changed | bool | yes | True only when the resolved value differs from current status |

### Policy semantics

- Protected current statuses (`Duplicate`, `Removed`) return unchanged.
- Exclusion matching is evaluated before inclusion matching.
- `All` matches when the number of evaluated criteria equals the number of configured criteria.
- `At Least` matches when all configured pre-selected criteria have matching evaluated criteria.
- `Any` matches when at least one criterion was evaluated.
- No exclusion or inclusion match resolves to `Unclassified`.
- Criterion identifiers continue to use the current `get_id()` contract and preserve loose identifier comparison for legacy database values.

### Loading and compatibility

The existing `tests/bootstrap.php` will require the new domain files. `SelectionStatusResolver.php` will require the new domain classes using repository-relative paths. No Composer dependency or autoloading change is required in this increment.

## Security and operations

The change has no new external interface, secret, permission, migration, or operational configuration. Invalid domain values will fail before persistence. Existing controllers remain responsible for safe error mapping. No new sensitive data will be logged.

Rollback is a source rollback of the focused commit. The database requires no rollback action.

## Test approach

| ID | Test case | Acceptance criteria | Expected result |
|---|---|---|---|
| TU-01 | Create every supported selection status | CA-01 | Correct persisted value is returned |
| TU-02 | Reject unsupported selection status | CA-02 | `SelectionDomainException` is thrown |
| TU-03 | Create every supported rule | CA-03 | Correct rule name is returned |
| TU-04 | Reject unsupported rule | CA-04 | `SelectionDomainException` is thrown |
| TU-05 | Preserve duplicate and removed statuses | CA-05 | Status unchanged and `changed()` is false |
| TU-06 | Apply exclusion precedence | CA-06 | Result is `Rejected` |
| TU-07 | Apply all selection rules | CA-07 | Matching rules resolve to `Accepted` |
| TU-08 | Resolve unmatched criteria | CA-08 | Result is `Unclassified` |
| TU-09 | Detect unchanged resolved status | CA-09 | `changed()` is false |
| TU-10 | Preserve resolver compatibility | CA-10 | Existing result shape and legacy status representation remain unchanged |
| TI-01 | Run existing selection evaluation service test with the adapter | CA-10 | Gateway calls and result remain unchanged |
| TI-02 | Run architecture boundary check | CA-11 | Domain and application boundaries pass |
| E2E-01 | N/A | CA-11 | No UI or route behaviour changes in this increment |

## Development sequencing

1. Add domain exception and immutable selection status value object with focused tests.
2. Add selection rule value object with focused tests.
3. Add evaluation result and pure selection policy with regression tests.
4. Adapt `SelectionStatusResolver` to the domain policy while preserving its current contract.
5. Run unit, integration, architecture, static-analysis, and lint checks.
6. Review the diff and create focused Conventional Commits for each cohesive increment.

## Compliance

`AGENTS.md` and all applicable files in `.codex/rules/` were read. The `create-prd`, `create-tech-spec`, and `create-tasks` skills were selected for this substantial change. The implementation will use the existing repository conventions and will not introduce a dependency or schema migration.
