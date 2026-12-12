# Test standards

- Every business rule MUST have automated test coverage at the most suitable level.
- Tests MUST be fast, isolated, deterministic, repeatable, and self-validating unless the test type requires otherwise.
- Unit tests SHOULD avoid databases, networks, queues, files, time, and randomness. Use fakes or dependency injection where appropriate.
- Test one behaviour per test. Use meaningful assertions and name tests after conditions and expected outcomes.
- Cover valid inputs, boundary conditions, invalid inputs, authorization failures, dependency failures, and recovery behaviour where applicable.
- Use integration and contract tests for real boundaries. Use end-to-end tests for critical user journeys, not for every internal branch.
- Do not weaken or remove a test to make an incorrect implementation pass.
- Run the repository's documented test, coverage, lint, type-check, build, and static-analysis commands before reporting completion.
- If a required check cannot run, report the exact command and blocker.
