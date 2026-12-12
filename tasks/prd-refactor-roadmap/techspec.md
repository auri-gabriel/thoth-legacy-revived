# Technical specification

## Summary

Modernize Thoth as an incremental modular monolith. Keep CodeIgniter controllers as HTTP adapters and migrate orchestration and business rules into framework-independent application services, domain rules, and explicit persistence adapters. Preserve routes, database schema, and observable behavior during the initial phases.

The migration starts with a safety baseline and cross-cutting contracts. It then proceeds through planning, conducting, reporting, and export vertical slices. Existing models remain usable as adapters until their responsibilities are replaced and covered by tests.

## Context and constraints

The application uses CodeIgniter 3, PHP 8.1, Twig, MySQL, Composer, and Docker. Existing services include project authorization, protocol copying, export data loading, health responses, and password verification. Large remaining responsibilities include `Quality_Model`, `Pattern_Model`, `Project_Model`, conducting models, and workflow controllers.

The initial migration MUST preserve route names, database schema, persisted data, role semantics, status values, response formats, and current behavior. No framework replacement or broad persistence rewrite is authorized.

## System architecture

### HTTP adapters

Controllers parse HTTP input, obtain the authenticated identity, invoke an application use case or query service, map success to the existing redirect/view/response contract, and map typed failures to existing user-facing behavior. Controllers MUST NOT contain workflow rules or coordinate large persistence graphs.

### Application layer

Application services implement one business operation or cohesive query. They receive explicit input and dependencies. They enforce authorization, validation, transaction boundaries, activity recording, and orchestration. They MUST NOT depend on CodeIgniter globals, sessions, redirects, views, or HTTP request objects.

### Domain layer

Framework-independent rules and value types represent authorization decisions, project membership, workflow status transitions, eligibility, conflict resolution, quality scoring, and progress calculations when extracted. Domain code MUST NOT access persistence or infrastructure.

### Adapters and infrastructure

Existing CodeIgniter models MAY be wrapped by explicit ports or adapters during migration. Database queries, transactions, mail, file generation, sessions, and framework configuration remain outside the domain and application core.

### Read side

Focused query services assemble project overview, planning, conducting, reporting, and export view data. They MAY return stable arrays during the first migration phase, but the boundary MUST prevent controllers from coordinating model calls directly.

## Implementation design

### Interfaces and contracts

```text
ProjectAuthorization
  decide(level: ?int, allowedLevels: int[]) -> AuthorizationDecision

ProjectContext
  projectId: int
  userId: int|string
  email: string
  level: ?int

ApplicationUseCase
  execute(input: object) -> object

ProjectRepositoryPort
  findForMember(projectId: int, userId: int|string) -> ProjectSnapshot
  create(input: CreateProjectInput) -> ProjectId

ActivityLogPort
  record(activity: ActivityRecord) -> void

TransactionPort
  run(operation: callable): mixed
```

The exact PHP names MAY be refined during task implementation, but the responsibilities and dependency direction MUST remain stable. Adapter implementations MUST preserve existing model contracts until replacement is verified.

Application failures MUST distinguish at least validation, authorization, not-found, conflict, and infrastructure failure. HTTP adapters map them to current redirects, status codes, and messages.

### Data models

#### AuthorizationDecision — deterministic authorization result

| Field | Type | Required | Description |
|---|---|---|---|
| authorized | bool | yes | Whether the operation is permitted. |
| reason | string | yes | Stable reason such as `authorized`, `membership_required`, or `role_not_allowed`. |

#### ProjectContext — authenticated project boundary

| Field | Type | Required | Description |
|---|---|---|---|
| projectId | int | yes | Target project identifier. |
| userId | int|string | yes | Authenticated user identifier. |
| email | string | yes | Existing authenticated identity when required by adapters. |
| level | int|null | yes | Current project membership level. |

#### ApplicationError — framework-independent failure

| Field | Type | Required | Description |
|---|---|---|---|
| category | string | yes | Validation, authorization, not-found, conflict, or infrastructure. |
| message | string | yes | Safe user-facing or log-safe message. |
| context | array | no | Non-sensitive diagnostic context. |

### External interfaces

| Interface | Purpose | Authentication | Timeout/retry | Failure handling |
|---|---|---|---|---|
| MySQL through CodeIgniter models | Existing persistence | Existing application database credentials | Existing policy; no new retries | Typed infrastructure failure; preserve safe current response |
| Twig rendering | Existing HTML response | Existing session-backed controller | N/A | Controller preserves current error/redirect behavior |
| DOCX/LaTeX/BibTeX generation | Existing exports | Project authorization before loading data | Existing behavior | Do not expose unauthorized or partial export data |

## Security and operations

- Authorization MUST be evaluated at the application boundary and MUST NOT rely on client-side visibility.
- Project identifiers and all user-provided values remain untrusted.
- New services MUST NOT log passwords, reset tokens, credentials, SQL, or sensitive project content.
- Multi-write use cases MUST define transaction behavior before extraction.
- Each migration task MUST have a rollback strategy based on reverting the focused commit or disabling the new adapter path.
- Health and readiness endpoints MUST remain dependency-free and database-safe as currently specified.
- No database migration is required for the initial roadmap.

## Test approach

| ID | Test case | Acceptance criteria | Expected result |
|---|---|---|---|
| TU-01 | Authorization decision for permitted, missing, and disallowed levels | CA-03, CA-04 | Deterministic decision and stable reason |
| TU-02 | Application validation and typed failures | CA-05 | No HTTP or framework dependency is required |
| TU-03 | Extracted workflow rule valid, boundary, invalid, and conflict cases | CA-07 | Business behavior is covered independently |
| TI-01 | Existing project authorization adapter and route behavior | CA-02, CA-04 | Authorized users retain access and non-members do not receive data |
| TI-02 | Multi-write operation transaction failure | CA-06 | No unapproved partial state remains |
| TI-03 | Existing export authorization and data loading | CA-02 | Supported export behavior remains unchanged |
| E2E-01 | Login, project access, and project creation | CA-02, CA-04 | Existing user journey remains functional |
| E2E-02 | Planning and conducting critical workflow | CA-02, CA-07 | Existing workflow remains functional after each slice |

Unit tests SHOULD avoid databases, sessions, files, and networks. Integration tests SHOULD use existing test infrastructure or isolated fixtures. Browser tests are required for critical journeys when the repository gains a repeatable seeded fixture.

## Development sequencing

1. Establish baseline inventory, characterization tests, and verification evidence.
2. Extract or formalize framework-independent authorization and application error contracts.
3. Introduce explicit dependency wiring and transaction boundaries for the first use case.
4. Extract project planning operations, starting with project creation and protocol copying.
5. Extract selection, quality, and extraction operations as separate vertical slices.
6. Extract reporting and export query preparation.
7. Remove obsolete orchestration, improve static analysis, and update architecture documentation.

Each phase MUST remain deployable and MUST create a focused commit.

## Compliance

`AGENTS.md`, all applicable `.codex/rules/` files, and the `create-prd`, `create-tech-spec`, `create-tasks`, and `execute-task` skills were read. The implementation follows the repository's specification-driven workflow. The initial plan does not change business semantics, routes, or database schema.
