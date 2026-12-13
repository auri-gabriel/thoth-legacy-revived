---
name: execute-qa
description: Validate an implemented feature against its PRD, TechSpec, tasks, tests, accessibility, and applicable quality attributes.
argument-hint: --prd feature-slug
---

Require `tasks/prd-[slug]/prd.md`, `techspec.md`, `tasks.md`, and the task files. If any prerequisite is missing, stop and report its expected path and prerequisite skill.

Read the PRD, TechSpec, tasks, rules, and task files. Maintain `tasks/prd-[slug]/qa.md` using this skill's `references/TEMPLATE.md`. Verify every `CA-*`, relevant quality attribute, and mapped `TU-*`, `TI-*`, and applicable `E2E-*` case. Use a browser tool only when the repository has a UI or browser flow. For non-UI work, mark browser, accessibility, and responsive checks `N/A` with a reason.

QA is read-only by default: report failures and root causes without modifying code. Fix root causes and add regression tests only when the user explicitly requests fixes, then revalidate. Clean up services started by this run.
