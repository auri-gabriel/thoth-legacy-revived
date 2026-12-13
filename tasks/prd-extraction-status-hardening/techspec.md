# Technical specification

## Summary

Add framework-independent `ExtractionDomainException`, `ExtractionCompletionStatus`, and `ExtractionCompletionPolicy` classes. Adapt `ExtractionStatusResolver` to delegate to the policy and preserve its current result array.

## Architecture

```text
Extraction_Model -> ExtractionStatusResolver -> ExtractionCompletionPolicy
ExtractionCompletionPolicy -> ExtractionCompletionStatus
```

The domain classes MUST NOT depend on CodeIgniter, models, persistence, or HTTP state.

## Contracts

```text
ExtractionCompletionStatus::accepted() -> ExtractionCompletionStatus
ExtractionCompletionStatus::rejected() -> ExtractionCompletionStatus
ExtractionCompletionStatus::value() -> int
ExtractionCompletionPolicy::resolve(int $configured, int $answered) -> ExtractionCompletionStatus
```

The policy MUST reject negative counts. It MUST return Accepted only when counts are equal. The resolver MUST return `change` by comparing the old persisted value with the policy result and MUST retain the current status integer output.

## Tests

| ID | Case | Acceptance criteria |
|---|---|---|
| TU-01 | Supported statuses | CA-01 |
| TU-02 | Negative counts | CA-02 |
| TU-03 | Equal positive counts | CA-03 |
| TU-04 | Empty question set | CA-04 |
| TU-05 | Unequal counts | CA-05 |
| TU-06 | Resolver compatibility | CA-06 |

## Sequencing

1. Add status and policy with unit tests.
2. Adapt the resolver and run regression tests.
3. Run full validation and update documentation.
