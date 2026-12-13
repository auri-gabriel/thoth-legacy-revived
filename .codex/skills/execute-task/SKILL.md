---
name: execute-task
description: Implement the next incomplete task from a PRD, TechSpec, and task plan.
argument-hint: --prd feature-slug
---

Require `tasks/prd-[slug]/prd.md`, `techspec.md`, `tasks.md`, and the next incomplete `task_[num].md`. If any prerequisite is missing, stop and report its expected path and prerequisite skill.

Read the next incomplete task and its subtasks, criteria, dependencies, and tests. Read `AGENTS.md` and applicable rules, inspect the repository and documented build commands, implement only that approved task's subtasks in order, and run the required validations.

Implement the task as a small, independently verifiable cycle. Add or update tests for changed behaviour. Review the resulting diff, update affected documentation, and create one focused Conventional Commit when the repository workflow permits commits.

Mark completed subtasks, tests, and task tracking files only after validation passes. Do not silently change requirements or expand scope; record discovered gaps as follow-up tasks. Clean up only services started by this run.
