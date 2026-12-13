# Technical specification

## Summary

Add framework-independent quality domain types and a pure evaluator. Keep `QualityScoreCalculator` as the compatibility adapter during migration. It will convert raw legacy arrays into typed domain inputs, delegate calculation, and return the current `array{score: float, status: int}` shape.

## Context and constraints

`QualityScoreCalculator` currently calculates weighted scores but indexes raw arrays directly. Missing keys produce notices or errors, and status values are untyped. The model calls the calculator from two persistence paths and expects the current array result.

The implementation MUST preserve the existing formula, status precedence, sparse identifiers, PHP 8.1 support, and database compatibility. `Models\QAStatus::Total` is not part of this calculator contract.

## System architecture

Add framework-independent classes under `application/libraries/domain/quality/`:

- `QualityDomainException`: validation failure for quality domain input.
- `QualityStatus`: immutable value object for Accepted, Rejected, and Unclassified.
- `QualityEvaluation`: immutable score and status result.
- `QualityEvaluator`: pure policy for weighted score and status calculation.

```text
Quality_Model -> QualityScoreCalculator -> QualityEvaluator
QualityEvaluator -> QualityStatus
QualityEvaluator -> QualityEvaluation
```

The domain MUST NOT depend on `Quality_Model`, CodeIgniter, `Models\QAStatus`, or persistence adapters.

## Implementation design

### Interfaces and contracts

```text
QualityStatus::fromPersisted(int|string $value) -> QualityStatus
QualityStatus::value() -> int

QualityEvaluator::evaluate(
    array $answers,
    array $weights,
    array $minimumAnswers,
    float $minimumProjectScore,
    array $expectedAnswers
) -> QualityEvaluation

QualityScoreCalculator::calculate(...) -> array{score: float, status: int}
```

The evaluator MUST validate that every answer has a matching weight, every configured minimum references an answer configuration, and every configured numeric value is finite. It MUST preserve question identifiers as keys. Complete-answer detection continues to compare answer count with expected-answer count.

Status precedence is: incomplete answers produce `Unclassified`; otherwise answer and project threshold failures produce `Rejected`; otherwise the result is `Accepted`.

### Data models

#### QualityStatus — paper-level quality status

| Field | Type | Required | Description |
|---|---|---|---|
| value | int | yes | 1 Accepted, 2 Rejected, or 3 Unclassified |

#### QualityEvaluation — calculation result

| Field | Type | Required | Description |
|---|---|---|---|
| score | float | yes | Weighted quality score |
| status | QualityStatus | yes | Paper-level evaluation status |

## Security and operations

No new external interface, permission, secret, migration, or operational configuration is introduced. Invalid input fails before persistence. Existing controllers retain safe error mapping.

## Test approach

| ID | Test case | Acceptance criteria | Expected result |
|---|---|---|---|
| TU-01 | Create supported quality statuses | CA-01 | Existing values are returned |
| TU-02 | Reject unsupported status | CA-02 | Domain exception is thrown |
| TU-03 | Calculate complete accepted score | CA-03 | Score and status match |
| TU-04 | Reject threshold failures | CA-04 | Rejected status |
| TU-05 | Mark incomplete evaluation | CA-05 | Unclassified status |
| TU-06 | Preserve sparse identifiers | CA-06 | Correct score |
| TU-07 | Reject malformed configuration | CA-07 | Domain exception is thrown |
| TU-08 | Preserve calculator result contract | CA-08 | Existing array result remains compatible |
| TI-01 | Run quality evaluation service tests | CA-08 | Existing gateway behaviour remains unchanged |
| E2E-01 | N/A | CA-08 | No route or UI changes |

## Development sequencing

1. Add quality domain exception and status value object.
2. Add evaluation result and pure evaluator.
3. Adapt `QualityScoreCalculator` and preserve its public result contract.
4. Run full validation and update architecture documentation.

## Compliance

`AGENTS.md` and all applicable `.codex/rules/` files were read. The existing specification-driven workflow is used. No schema, dependency, or UI change is planned.
