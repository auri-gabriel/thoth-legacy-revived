# Engineering standards

These standards apply unless the project documents a more specific constraint.

- Write code for human readers. Use descriptive names and consistent terminology.
- Prefer small, cohesive modules and functions with one clear responsibility.
- Keep business logic independent from user interfaces, persistence, transport, and infrastructure when the system's complexity justifies that boundary.
- Prefer explicit dependencies, immutability where practical, and composition over inheritance.
- Use guard clauses to reduce nesting. Avoid speculative abstractions and premature optimization.
- Do not add comments that restate code. Document decisions, constraints, and non-obvious invariants.
- Handle errors explicitly. Preserve useful context without exposing secrets or internal details.
- Validate untrusted input at system boundaries and enforce authorization at the appropriate boundary.
- Follow the project's formatter, linter, type checker, and naming conventions.
- Keep configuration separate from source code. Document required environment variables in `.env.example` when applicable.
- Do not add a dependency, service, framework, or pattern without documenting its need and maintenance impact.
