# Task 10.0: Remove obsolete orchestration and complete modernization verification

## Overview

Remove verified duplicate orchestration, strengthen static checks, update architecture documentation, and report remaining risks without changing supported behavior. Critical browser journeys are now verified; broader legacy cleanup and deeper static analysis remain.

## Requirements

- FR-01: Maintain architecture and migration documentation.
- FR-10: Maintain automated coverage.
- FR-11: Complete verification and focused delivery.

## Subtasks

- [x] 10.1 Remove obsolete code only after replacement coverage passes. Project, member, quality, extraction, research, criteria, overall metadata, database, search-string orchestration, user dashboard/profile paths, search, home statistics, project-creation source reads, authentication, and activity logging now use application services. The verified obsolete project, member-research, project-import, member-ID, score-evaluation, and research-member helpers are removed. Remaining large legacy models are documented as follow-up work because their public methods still have active callers.
- [x] 10.2 Add or improve static analysis and dependency checks where justified. Composer manifest, locked-advisory, level-6 application-service PHPStan analysis, and application-service boundary checks are part of validation; the legacy framework layer remains outside the initial static-analysis scope.
- [x] 10.3 Update architecture and operations documentation.
- [x] 10.4 Run full repository validation.
- [x] 10.5 Record limitations, risks, and outstanding product decisions in `docs/verification.md`.

## Implementation details

Do not rewrite history or perform destructive cleanup. Keep legacy adapters only where migration evidence requires them.

## Related acceptance criteria

- CA-01
- CA-02
- CA-08
- CA-09

## Task tests

- [x] TI-08 — Full regression and compatibility suite. `npm run validate` passed with 97 tests and 172 assertions after level-6 analysis was enabled.
- [x] E2E-07 — Critical user journeys. Project creation, selection, quality assessment, extraction, reporting, and export browser verification are recorded in `docs/verification.md`.

## Relevant files

- `docs/architecture.md`
- `docs/operations.md`
- `README.md`
- `tests/`
