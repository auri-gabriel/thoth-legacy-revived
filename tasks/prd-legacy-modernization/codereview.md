# Code review report — Legacy modernization

- Date: 2026-12-12
- Branch: chore/legacy-modernization
- Status: APPROVED WITH RESERVATIONS

## Rule compliance

| Rule | Status | Notes |
|---|---|---|
| Engineering policy | OK | Changes use incremental boundaries, explicit contracts, tests, and focused commits. |
| Security and operations | OK WITH RESERVATIONS | Production secrets, password migration, authorization, and health failure handling are covered. Legacy bundled vendor code remains. |
| Test standards | OK WITH RESERVATIONS | Unit, integration, and browser smoke evidence exists. Full static analysis is not configured. |
| Project structure | OK | New application operations are under application/services and tests remain under tests/. |

## TechSpec adherence

| Technical decision | Implemented | Notes |
|---|---|---|
| Reproducible validation entrypoint | YES | npm run validate builds CSS and runs PHPUnit in Docker. |
| Locked dependencies and runtime alignment | YES | Composer and npm lockfiles are used by the production image. |
| Runtime configuration boundary | YES | Production validation runs before CodeIgniter bootstrap. |
| Password verification migration | YES | Modern hashes are used for writes; legacy MD5 is upgraded after successful verification. |
| Explicit authorization operation | YES | ProjectAuthorization is used by the shared project gate. |
| Safe liveness/readiness | YES | Framework-independent probes return safe JSON and status codes. |
| Incremental application boundary | YES | LatexExportDataService removes section-specific model orchestration from the controller. |

## Tasks and tests

| Task | Status | Notes |
|---|---|---|
| Tasks 1–7 | COMPLETE | Each task has a focused commit and task-specific review/QA report. |
| Task 8 | COMPLETE WITH RESERVATIONS | Full traceability and final evidence are recorded here and in qa.md. |

- Tests: 21 total, 21 passing, 0 failing
- Coverage: Not configured; focused unit and integration cases are present.

## Findings

| Severity | File | Line | Description | Recommendation |
|---|---|---:|---|---|
| Medium | application/third_party/vendor/mikey179/vfsStream/src/main/php/org/bovigo/vfs/vfsStream.php | 309 | Tracked legacy vendor code does not parse on PHP 8.1. | Migrate or remove the bundled vendor tree in a separately scoped dependency task. |
| Low | assets/scss and Bootstrap imports | N/A | CSS build emits Sass deprecation warnings. | Migrate SCSS imports and legacy Bootstrap APIs in a front-end maintenance task. |
| Low | Browser journey definition | N/A | No seeded authenticated browser journey is defined for project navigation. | Add disposable test credentials and a browser smoke fixture before release. |

## Conclusion

The modernization baseline satisfies the implemented requirements and has evidence for all acceptance criteria. The reservations are explicit follow-up risks, not hidden failures. The branch is ready for maintainer review before merge.
