# Codex specification-driven development configuration

This directory contains the skills and rules for a generic software engineering workflow. Install it as `.codex/` or update `AGENTS.md` references when using it as a standalone configuration repository.

## Workflow

`create-prd` → `create-tech-spec` → `create-tasks` → `execute-task` → `execute-review` / `execute-qa`

Rules are intentionally technology-neutral. A project may add focused rules for its language, framework, infrastructure, or compliance needs.

The baseline engineering policy is in `rules/engineering-policy.md`. It incorporates requirements engineering, architecture, source quality, testing, security, API design, documentation, operations, incremental delivery, version control, definition of done, and final delivery guidance.
