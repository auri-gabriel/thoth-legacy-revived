---
name: create-tasks
description: Decompose an existing PRD and TechSpec into incremental implementation tasks.
argument-hint: --prd feature-slug
---

Require `prd.md` and `techspec.md` under `tasks/prd-[slug]/`. If either is missing, stop and report the expected path and prerequisite skill.

Read `AGENTS.md`, applicable rules, and both documents. Inventory requirements, `CA-*` criteria, decisions, components, tests, and applicable skills. Propose up to ten tasks in dependency order and wait for approval before creating or changing task files.

After approval, fill this skill's task templates, create `tasks.md` and sequential `task_[num].md` files, map every criterion and test case, and report the generated files.

This skill creates planning artifacts only. It MUST NOT modify application code.
