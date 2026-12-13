# Product Requirements Document (PRD)

## Overview

Thoth is a legacy CodeIgniter application that supports collaborative systematic literature reviews. The application has already gained isolated services and tests, but important workflow controllers and models still combine HTTP handling, authorization, business rules, persistence, and view data preparation.

This initiative will improve the maintainability and testability of the existing application through incremental, production-safe refactoring. It will preserve current user-visible behavior, routes, database compatibility, and workflow semantics unless a separate product decision approves a behavior change.

## Goals and success measures

- Establish a documented target architecture for a modular monolith.
- Reduce business logic in controllers and orchestration in large models.
- Make project authorization, workflow transitions, eligibility rules, and conflict handling independently testable.
- Preserve all existing routes and the current MySQL schema during the initial modernization phases.
- Deliver each refactoring slice as an independently verifiable and deployable change.
- Maintain or increase regression coverage for authentication, project access, planning, selection, quality, extraction, reporting, and exports.
- Ensure each completed slice passes the repository's documented tests, PHP lint, and applicable front-end validation.

## Users and user stories

- US1: As a researcher, I want existing review workflows to continue working during refactoring so that my work is not interrupted.
- US2: As a project administrator, I want project authorization to be consistent so that project data remains isolated.
- US3: As a maintainer, I want workflow rules to be testable without CodeIgniter or a database so that changes are safer.
- US4: As a developer, I want controllers to handle HTTP concerns only so that application behavior can be reused and tested.
- US5: As an operator, I want each modernization change to be deployable and reversible so that production risk remains controlled.

## Scope and functional requirements

- FR-01: The modernization MUST define and document the current system baseline, target dependency direction, compatibility constraints, and incremental migration strategy.
- FR-02: The application MUST preserve existing route names, route behavior, database tables, and persisted data during the initial modernization phases.
- FR-03: The application MUST provide characterization or regression coverage for high-risk existing behavior before extracting that behavior.
- FR-04: Project authorization MUST be represented by an explicit application-level contract that does not require a session, redirect, view, or CodeIgniter global.
- FR-05: Application use cases MUST receive explicit inputs and dependencies and MUST return explicit outcomes or typed application errors.
- FR-06: Controllers MUST remain responsible for HTTP input mapping, response mapping, redirects, and view rendering only.
- FR-07: Business rules for project planning, study selection, quality assessment, and data extraction MUST be progressively extracted from controllers and persistence models.
- FR-08: Multi-write workflow operations MUST define explicit transaction boundaries and failure behavior.
- FR-09: Query services MUST progressively assemble page and export data so controllers do not coordinate large groups of model calls.
- FR-10: Every extracted business rule MUST have automated tests for valid inputs, boundaries, invalid inputs, authorization failures, and relevant dependency failures.
- FR-11: Each implementation slice MUST include verification evidence and a focused Conventional Commit when repository workflow permits commits.
- FR-12: The modernization MUST NOT introduce a new framework, public API, database migration, or new business rule without separate approval.

## Acceptance criteria

- CA-01: Given the current repository, when the modernization baseline is completed, then routes, controllers, models, services, tests, validation commands, and known risks are documented.
- CA-02: Given an existing supported workflow, when a completed refactoring slice is deployed, then its externally observable behavior remains unchanged.
- CA-03: Given a project membership level and allowed levels, when authorization is evaluated outside CodeIgniter, then the result is deterministic and contains an explicit authorization reason.
- CA-04: Given an unauthenticated or non-member request, when a project-scoped use case is invoked, then it rejects the operation without returning project data.
- CA-05: Given valid and invalid use-case input, when the application service is executed, then validation and domain failures are explicit and testable without HTTP state.
- CA-06: Given a multi-write workflow operation, when one persistence operation fails, then the transaction policy prevents an unapproved partial state.
- CA-07: Given an extracted planning or conducting rule, when its unit tests run, then valid, boundary, invalid, authorization, and dependency-failure cases are covered.
- CA-08: Given a completed slice, when repository validation runs, then applicable tests, PHP syntax lint, and configured lint/build checks pass or the exact blocker is reported.
- CA-09: Given a completed slice, when the diff is reviewed, then the task, architecture documentation, and known limitations match the implementation.

## User experience and accessibility

The initial phases MUST preserve existing rendered views, form behavior, redirects, AJAX responses, messages, keyboard interaction, and accessibility characteristics. UI redesign and localization are out of scope. Any response or error mapping change MUST be treated as a compatibility-sensitive change and covered by regression tests.

## Constraints and quality goals

- Supported runtime remains PHP 8.1, CodeIgniter 3, Composer 2.8, Node.js 22, npm 10, Apache, and MySQL 5.7 compatibility.
- Project and member authorization MUST remain server-side and project-scoped.
- Existing secrets, password handling, exports, and untrusted-input protections MUST remain secure.
- Refactoring MUST preserve useful error context without exposing credentials, tokens, SQL, stack traces, or connection details.
- New dependencies, namespaces, adapters, and patterns require a documented maintenance and compatibility rationale.
- Changes SHOULD improve maintainability, reliability, testability, and separation of concerns without speculative abstraction.

## Out of scope

- Replacing CodeIgniter, Twig, MySQL, Apache, or Docker.
- Rewriting the application or changing the public route contract.
- Changing roles, permissions, paper statuses, conflict policy, progress semantics, or deletion policy without product approval.
- Introducing a public API, mobile application, new export format, or database migration.
- Replacing the existing persistence layer in one step.
- UI redesign, localization, or unrelated feature development.

## Assumptions and open questions

- The target architecture is a modular monolith with explicit application, domain, adapter, and infrastructure responsibilities.
- Existing CodeIgniter models MAY act as temporary persistence adapters during migration.
- Characterization tests define the current behavior until an approved requirement changes it.
- The first implementation wave prioritizes workflow boundaries, with test coverage as a prerequisite.
- Existing product questions about role semantics, creator ownership, conflict resolution, progress persistence, deletion, privacy, and export contracts remain open and MUST be resolved before changing their behavior.
