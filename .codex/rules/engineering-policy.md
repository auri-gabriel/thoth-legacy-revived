# Software engineering policy

This policy applies to substantial changes unless a project documents a stricter constraint. Apply it proportionally. Do not claim formal compliance with a standard unless it has been verified.

## Quality and requirements

- Use ISO/IEC 25010 as a reference for relevant quality attributes: functional suitability, performance efficiency, compatibility, interaction capability, reliability, security, maintainability, flexibility, and safety.
- Use ISO/IEC/IEEE 29148 principles for requirements. Requirements MUST be clear, unambiguous, consistent, feasible, verifiable, and traceable where appropriate.
- Separate functional requirements, non-functional requirements, business rules, technical constraints, and acceptance criteria.
- Use observable acceptance criteria. Record assumptions and open questions before implementation.

## Architecture

- Use ISO/IEC/IEEE 42010 principles for architecture descriptions. Document significant decisions, considered alternatives, consequences, and trade-offs.
- Apply separation of concerns, high cohesion, low coupling, dependency inversion, information hiding, explicit boundaries, composition over inheritance, SOLID, DRY, KISS, and YAGNI where appropriate.
- Keep business logic independent from user interfaces, frameworks, persistence, external services, transport protocols, and infrastructure details when those boundaries are relevant.
- Design business logic for reuse by different clients, including web, mobile, desktop, and command-line clients where applicable.
- Use Clean Architecture, Hexagonal Architecture, Domain-Driven Design, or another pattern only when justified by system complexity. Prefer the simplest architecture that satisfies requirements and anticipated evolution.

## Source quality

- Use descriptive identifiers, small cohesive functions and modules, explicit dependencies, type safety, and immutability where practical.
- Avoid deeply nested control flow, duplicated business logic, magic values, unnecessary abstractions, and excessively large files.
- Handle errors explicitly. Follow idiomatic language and framework conventions.
- Do not suppress compiler warnings, static-analysis findings, or lint rules merely to make a build pass.
- Do not enforce arbitrary file or function length limits. Evaluate cohesion, responsibility, and cognitive complexity instead.

## Communication

- Use English for source code, identifiers, comments, documentation, commits, specifications, and architecture descriptions.
- Use ASD-STE100 Simplified Technical English as a guideline. Prefer short sentences, active voice, consistent terminology, and imperative instructions.
- Define domain terms when needed. Preserve established technical terms when they improve precision.
- Do not add comments that restate code. Explain decisions that are not clear from the code.

## Specification-driven development

For substantial changes:

1. Understand the existing system.
2. Identify the problem and constraints.
3. Define expected behaviour.
4. Establish acceptance criteria.
5. Evaluate architectural implications.
6. Create an incremental implementation plan.

Keep the PRD, TechSpec, tasks, implementation, review, and QA evidence consistent.

## Testing and verification

- Treat automated testing as an integral part of development. Use test-driven development where practical, especially for business rules and defect correction.
- Maintain an appropriate combination of unit, integration, contract, end-to-end, and regression tests.
- Test expected behaviour, boundaries, invalid input, authorization failures, dependency failures, and recovery behaviour where applicable.
- Prefer deterministic and isolated tests. Do not modify tests to accommodate an incorrect implementation or remove tests without documented justification.
- Before completion, run the relevant tests, build, type checks, linters, and static analysis. Report any check that could not run with its exact command and blocker.

## Security

- Use OWASP ASVS and applicable OWASP guidance as security references.
- Apply secure-by-default design, least privilege, and authorization at appropriate architectural boundaries.
- Validate untrusted input, protect sensitive information, and use established libraries for authentication, authorization, cryptography, and serialization.
- Never hardcode credentials or secrets. Avoid exposing internal details through errors.
- Evaluate dependency security and abuse cases. Do not implement custom security mechanisms when established alternatives exist.

## API contracts

- Treat APIs as explicit contracts. For REST APIs, follow HTTP semantics, consistent resource naming, suitable methods and status codes, consistent errors, documented security, pagination, filtering, idempotency, and backward compatibility.
- Keep OpenAPI and other interface documentation synchronized with implementation. Document schemas, validation, errors, security, and representative examples.

## Documentation and operations

- Maintain README files, architecture decision records, UML or C4 diagrams, OpenAPI specifications, Mermaid or PlantUML diagrams, and runbooks when applicable.
- Apply Twelve-Factor principles where relevant: reproducible environments, explicit configuration, dependency management, structured logging, health checks, observability, and infrastructure as code.
- Define timeouts, retries, idempotency, resource limits, safe startup and shutdown, migration, rollback, and operational failure behaviour where applicable.

## Incremental delivery and version control

- For each implementation cycle, inspect, select a cohesive unit, implement, test, verify, review the diff, update documentation, and create a focused commit.
- Keep the repository functional between cycles where practical. Do not stop after one cycle when more authorized work remains.
- Use Conventional Commits: `feat`, `fix`, `refactor`, `test`, `docs`, `perf`, `build`, `ci`, or `chore`.
- Use the configured Git identity. Do not add artificial authorship or AI attribution unless explicitly required.
- Before introducing dependencies, abstractions, services, or technologies, consider requirements, complexity, maintenance, security, performance, operations, compatibility, and existing alternatives.
