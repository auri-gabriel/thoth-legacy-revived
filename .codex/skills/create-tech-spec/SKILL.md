---
name: create-tech-spec
description: Create a technical specification from an existing PRD.
argument-hint: --prd feature-slug
---

Require `tasks/prd-[slug]/prd.md`. If it is missing, stop and report the expected path and the prerequisite skill.

Read the PRD, `AGENTS.md`, applicable rules, affected code, interfaces, configuration, persistence, errors, tests, and infrastructure. Ask focused questions about unresolved contracts, failure modes, timeouts, idempotency, security, and critical tests.

Use this skill's `references/TEMPLATE.md`, map `TU-*`, `TI-*`, and `E2E-*` cases to `CA-*` criteria, and document justified decisions and alternatives. Save it to `tasks/prd-[slug]/techspec.md`.

This skill creates planning artifacts only. It MUST NOT modify application code.
