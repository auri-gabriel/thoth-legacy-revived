---
name: create-prd
description: Create a Product Requirements Document for a new feature or product.
argument-hint: --prompt "feature description"
---

The PRD defines the problem, users, measurable goals, expected outcomes, constraints, and scope. Keep architecture and implementation details for the TechSpec.

1. Clarify the problem, users, flow, dependencies, scope, accessibility, privacy, and success measures.
2. Identify functional requirements (`FR-*`) and acceptance criteria (`CA-*`) that are observable and testable.
3. Record assumptions and unresolved questions. Do not silently invent business requirements.
4. Fill this skill's `references/TEMPLATE.md` template.
5. Save it to `tasks/prd-[slug]/prd.md` using a kebab-case slug and report the path.

This skill creates planning artifacts only. It MUST NOT modify application code.
