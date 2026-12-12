# QA report — Legacy modernization

- Date: 2026-12-12
- Status: APPROVED WITH RESERVATIONS
- Acceptance criteria: 9 / 9 evidenced
- Bugs found: 2 fixed during the audit

## Acceptance criteria

| ID | Test cases | Status | Evidence |
|---|---|---|---|
| CA-01 | TU-01, TI-01 | PASS | Final production Docker build completed; Composer and npm lockfiles installed. |
| CA-02 | TU-01, TU-02 | PASS | npm run validate passed with 21 PHPUnit tests; invalid PHPUnit configuration previously returned exit code 1. |
| CA-03 | TU-05, TU-06 | PASS WITH RESERVATION | PasswordVerifier tests cover modern and legacy verification. Database persistence is covered by code inspection and existing model contract, not a database fixture test. |
| CA-04 | TU-07, TU-08 | PASS WITH RESERVATION | Invalid password and role/membership boundaries pass. Browser invalid-login smoke flow returned to /login with no protected data. |
| CA-05 | TU-03, TU-04 | PASS | Production bootstrap rejects missing secrets with a generic response; development defaults are explicit and tested. |
| CA-06 | TI-02 | PASS | /health returned HTTP 200 and application/json with the safe liveness payload. |
| CA-07 | TI-03 | PASS | /health/readiness returned HTTP 503 when MySQL was stopped and HTTP 200 after recovery. |
| CA-08 | E2E-01 | PASS WITH RESERVATION | Existing login route and invalid-login response were exercised in Playwright. Authenticated project navigation remains unverified without disposable seeded credentials. |
| CA-09 | Review and QA | PASS | Focused commits, task reports, this full review, and this QA report are present. |

## Automated tests and quality checks

| Layer or check | ID | Result | Command | Notes |
|---|---|---|---|---|
| Unit/integration | TU-01–TU-08 | PASS | npm run validate | 21 tests, 36 assertions. |
| Failure propagation | TU-02 | PASS | docker compose run --rm web composer test -- --configuration tests/missing-configuration.xml | Exit status 1 was verified in Task 1. |
| PHP syntax | TI-01 | PASS WITH RESERVATION | docker compose run --rm web sh -c 'find application ... php -l' | All application sources pass when the known legacy bundled vendor tree is excluded. |
| Liveness HTTP | TI-02 | PASS | curl -i http://localhost:8080/health | HTTP 200, application/json. |
| Readiness HTTP | TI-03 | PASS | curl -i http://localhost:8080/health/readiness | HTTP 503 unavailable and HTTP 200 ready were both observed. |
| Production image | Build | PASS | docker build -f Dockerfile.production -t thoth:modernization-final . | Final image build completed. |
| Browser smoke | E2E-01 | PASS WITH RESERVATION | Playwright login smoke flow | Invalid credentials return to /login; no console errors or protected content. |

- Coverage: Not configured.

## Accessibility and responsive checks

- [x] Keyboard navigation — PASS for the login form focusable controls in the accessibility snapshot; full keyboard journey not exhaustively tested.
- [x] Labels and semantics — PASS; named required email/password fields and submit button were exposed.
- [ ] Alternative text — N/A; no informative image was changed or exercised.
- [ ] Contrast — N/A; no visual styles changed in this initiative.
- [x] Forms and accessible errors — PASS for required fields and safe invalid-login return; server error presentation was not changed.
- [ ] Responsive states — N/A; no responsive layout change was made.

## Bugs

| ID | Description | Severity | Status | Fix | Regression test | Evidence |
|---|---|---|---|---|---|---|
| BUG-01 | Readiness controller allowed a mysqli_result object to reach a boolean response contract. | Medium | Fixed | Added explicit success comparison and framework-independent probe. | Health response and live readiness checks. | Task 6 QA report. |
| BUG-02 | Liveness JSON was served with text/html content type. | Medium | Fixed | Added /health JSON probe and updated production healthcheck. | Live /health HTTP check. | Commit 683d66c. |

## Conclusion

The initiative is verified for its implemented scope and is approved with reservations. The remaining risks are explicitly tracked and do not invalidate the completed baseline, but authenticated browser navigation, legacy bundled dependency migration, static analysis, and Sass warning cleanup remain outstanding engineering work.
