# Technical specification

## Summary

[Summarize the architecture and implementation strategy.]

## Context and constraints

[Describe the existing system, relevant constraints, assumptions, risks, and non-goals.]

## System architecture

[List new or modified components, responsibilities, relationships, dependency direction, and data flow.]

## Implementation design

### Interfaces and contracts

```text
ComponentName
  operation(input) -> output
```

[Document inputs, outputs, validation, errors, compatibility, and authorization.]

### Data models

#### [Type] — [short description]

| Field | Type | Required | Description |
|---|---|---|---|
| [field] | [type] | yes/no | [description] |

### External interfaces

| Interface | Purpose | Authentication | Timeout/retry | Failure handling |
|---|---|---|---|---|
| [service, file, queue, API, or N/A] | [purpose] | [method] | [policy] | [behaviour] |

## Security and operations

[Document trust boundaries, authorization, sensitive data, logging, monitoring, migrations, rollback, resource limits, and operational configuration.]

## Test approach

| ID | Test case | Acceptance criteria | Expected result |
|---|---|---|---|
| TU-01 | [unit case] | CA-01 | [result] |
| TI-01 | [integration or contract case] | CA-01 | [result] |
| E2E-01 | [critical journey, or N/A with reason] | CA-01 | [result] |

## Development sequencing

[List implementation order and technical dependencies.]

## Compliance

[Confirm `AGENTS.md`, applicable rules, and applicable skills were read. Record justified deviations.]
