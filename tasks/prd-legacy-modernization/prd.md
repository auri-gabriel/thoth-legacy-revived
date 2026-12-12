# Product Requirements Document (PRD)

## Overview

Thoth is a legacy CodeIgniter 3 web application for managing systematic literature reviews. The current repository contains valuable product behaviour, but its engineering controls are incomplete: validation is not reproducible, project-owned automated tests are absent, dependency resolution is not fully locked, and security-sensitive legacy paths remain.

This initiative will improve the codebase in small, reversible increments. The product behaviour and existing routes MUST remain compatible unless a requirement below explicitly changes them. The first release of this initiative establishes a reliable engineering baseline. Later increments harden authentication, isolate domain behaviour, improve operational configuration, and reduce controller and model risk.

## Goals and success measures

- Establish a documented validation path that a contributor can run locally and in CI.
- Make PHP and front-end dependency versions reproducible.
- Add automated regression coverage for each changed business rule and for critical authentication and authorization paths.
- Remove or migrate insecure legacy behaviour without exposing credentials or user data.
- Reduce the number of high-risk, multi-responsibility controllers and models through incremental refactoring.
- Preserve existing supported user journeys and URLs during the migration.
- Provide review and QA evidence for each completed increment.

Success is measured by the following outcomes:

- A clean checkout can execute the documented dependency, build, test, lint, and static-analysis commands in the supported container environment.
- The repository has no intentional always-failing test command.
- A dependency lock strategy is committed and documented.
- Every completed modernization task has traceable acceptance criteria, tests, review findings, and QA results.
- Production configuration does not use development defaults for secrets, error display, or database diagnostics.

## Users and user stories

- US1: As a contributor, I want one documented setup and validation workflow so that I can change Thoth with confidence.
- US2: As a project user, I want existing login, project, review, export, and reporting journeys to continue to work so that modernization does not interrupt my work.
- US3: As an administrator, I want production configuration to fail safely when required secrets or services are missing so that accidental insecure deployment is prevented.
- US4: As a maintainer, I want authentication and authorization rules covered by automated tests so that security regressions are detected before release.
- US5: As an operator, I want health and failure signals that distinguish application readiness from a generic process response so that incidents can be diagnosed quickly.

## Scope and functional requirements

- FR-01: The repository MUST define supported runtime versions and a reproducible PHP and JavaScript dependency installation process.
- FR-02: The repository MUST provide documented commands for formatting or linting, static analysis where supported, automated tests, and front-end asset builds.
- FR-03: The project MUST provide a project-owned automated test suite with a supported test bootstrap and deterministic test configuration.
- FR-04: Authentication code MUST use modern password hashing and MUST provide a safe migration path for existing legacy password records.
- FR-05: Authorization checks for project membership and role-sensitive operations MUST be explicit, reusable, and covered by tests.
- FR-06: Production configuration MUST keep secrets outside tracked source files and MUST disable detailed error output and database diagnostics.
- FR-07: Critical HTTP responses, redirects, forms, and exports MUST preserve their existing public contract unless a compatible improvement is specified.
- FR-08: The application MUST expose a documented health endpoint with safe output and an operationally useful failure state for required dependencies.
- FR-09: Refactoring increments MUST keep business rules independent from views and transport details when a new boundary is introduced.
- FR-10: Each increment MUST include updated documentation, acceptance evidence, and a focused Conventional Commit.

## Acceptance criteria

- CA-01: Given a clean checkout and the documented container prerequisites, when a contributor follows the setup guide, then dependencies install and the CSS build completes without undocumented manual edits.
- CA-02: Given the supported runtime container, when the documented validation command runs, then the repository executes its automated tests and reports a non-zero exit code for a failed test.
- CA-03: Given an existing user with a legacy password record, when the user signs in successfully, then the application verifies the legacy record, stores a modern password hash, and does not store a new MD5 password.
- CA-04: Given an invalid login or unauthorized project request, when the request is processed, then the user receives the existing safe failure response and no protected data is returned.
- CA-05: Given production configuration without a required secret, when the application starts or receives a request that needs it, then the application fails safely with an operationally useful error and does not expose a secret or stack trace.
- CA-06: Given a healthy application and its required database dependency, when the health endpoint is requested, then it returns a documented success response with the correct content type.
- CA-07: Given an unavailable required dependency, when the readiness check is requested, then it returns a documented non-success status without exposing connection details.
- CA-08: Given an existing supported user journey, when the modernization increment is deployed, then its route and observable result remain compatible unless the corresponding requirement explicitly changes them.
- CA-09: Given a completed increment, when review and QA are performed, then all mapped acceptance criteria have evidence or an explicit blocker.

## User experience and accessibility

The initiative is primarily an engineering and reliability change. Existing page structure, language, routes, form semantics, and navigation MUST remain stable during foundational increments. Any changed UI MUST preserve keyboard access, visible focus, labels, meaningful error messages, alternative text for informative images, and responsive behaviour. Accessibility and browser checks apply to increments that change UI or browser flows; they are not required for backend-only increments.

## Constraints and quality goals

- The application currently uses CodeIgniter 3, PHP 8.1 in Docker, Twig 3, MySQL 5.7, npm, and Sass.
- The repository contains legacy framework code and must be upgraded incrementally without a broad rewrite.
- Existing database schemas and deployed data MUST be treated as compatibility constraints.
- Security MUST follow secure defaults, least privilege, input validation, and safe error handling.
- Reliability and maintainability are primary quality goals. Performance changes require evidence.
- The project MUST avoid introducing a new framework or service unless a task documents the need and trade-offs.
- Credentials, reset tokens, and personal data MUST NOT be added to source, fixtures, logs, or documentation.

## Out of scope

- Replacing CodeIgniter with another framework.
- Rewriting the complete application in one change.
- Redesigning the product information architecture or visual identity.
- Changing the database schema without a separately approved migration task.
- Adding a hosted CI service or production infrastructure without an explicit deployment requirement.
- Claiming full compliance with ISO, OWASP, or other standards without a formal assessment.

## Assumptions and open questions

### Assumptions

- Docker is the supported execution environment because PHP and Composer are not installed on the current host.
- The current public routes and database schema are compatibility contracts.
- Existing password records may contain MD5 hashes, based on the registration path; the exact production data distribution is unknown.
- The first implementation cycle will establish validation and configuration foundations before changing authentication behaviour.

### Open questions

- Which PHP minor version and MySQL version are required for production? The repository currently declares PHP 8.1 and MySQL 5.7 in Docker.
- Is the application still deployed from this repository, or is this repository only a learning and maintenance branch?
- Which authentication and authorization journeys are business-critical and require end-to-end coverage first?
- Can MySQL 5.7 be upgraded, or must compatibility be maintained for existing deployments?
- Which CI provider, if any, should run the documented validation workflow?
