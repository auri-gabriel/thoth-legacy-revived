# Security and operations

- Apply least privilege and deny access by default.
- Validate and normalize untrusted input. Use established libraries for authentication, authorization, cryptography, and serialization.
- Never commit credentials, tokens, private keys, or sensitive personal data.
- Avoid logging secrets and sensitive data. Use structured logs with enough context to diagnose failures.
- Define timeouts, retry limits, idempotency, and failure handling for external calls when applicable.
- Provide health checks, useful error reporting, and safe startup and shutdown behaviour when the system is long-running.
- Consider resource limits, dependency outages, data loss, replay, abuse, and partial failure during design and review.
- Document security assumptions, operational configuration, migrations, rollback steps, and known risks.
