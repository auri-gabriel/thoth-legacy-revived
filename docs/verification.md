# Verification Record

## Repository validation

The current modernization branch passed `npm run validate` on 2026-12-12.

- Sass compilation completed with existing Bootstrap and Sass deprecation warnings.
- `composer validate --strict` passed.
- `composer audit --locked` reported no security advisories.
- Scoped PHPStan analysis passed for framework-independent application services at level 6. CodeIgniter adapters and the legacy framework layer remain outside this initial scope.
- The application boundary check passed. It rejects framework globals in non-CodeIgniter services and direct model method calls from controllers.
- PHP syntax validation passed for the application.
- PHPUnit passed 242 tests and 418 assertions.
- `npm run test:integration` passed. It created project 113 through the real model and service boundary, verified the project and owner membership inside the transaction, and rolled the transaction back.
- The same integration command passed the workflow boundary check for project 9 and paper 2525. It verified project-scoped selection and quality conflict reads, accepted-quality extraction eligibility, and authorization rejection for a non-member.
- Existing unit coverage characterizes selection status and evaluation, quality scoring and evaluation, and extraction answer/status behavior through focused service and resolver tests.

## Study-selection domain hardening

The study-selection domain hardening increment passed the following focused checks on 2026-12-12:

- Selection status and rule value-object tests passed.
- Selection policy regression tests passed.
- Existing selection resolver and evaluation-service tests passed.
- Full validation passed with 123 PHPUnit tests and 210 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.
- The application service boundary check passed.

The increment preserves the existing integer status values, rule names, database schema, resolver result shape, and protected `Duplicate`/`Removed` behaviour. The domain migration now covers study selection and paper-level quality evaluation; legacy project, paper metadata, user, and protocol objects remain outside this increment.

## Quality assessment domain hardening

The quality assessment hardening increment passed the following checks on 2026-12-12:

- Quality status value-object tests passed.
- Quality evaluator tests passed for weighted scores, thresholds, incomplete answers, sparse identifiers, and invalid configuration.
- Existing quality calculator compatibility tests passed.
- Full validation passed with 139 PHPUnit tests and 233 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves the existing score formula, paper-level status values, calculator result shape, and database schema. The `Total` quality status remains explicitly outside the paper-level domain contract because its product meaning is unresolved.

## Extraction status domain hardening

The extraction completion hardening increment passed the following checks on 2026-12-12:

- Extraction completion policy tests passed for complete, incomplete, empty, excess, and invalid counts.
- Existing extraction resolver and status-service tests passed.
- Full validation passed with 144 PHPUnit tests and 239 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves the equality completion rule, persisted Accepted/Rejected values, resolver result shape, and database schema. The broader `Unclassified`, `Duplicate`, and `Removed` extraction statuses remain outside the completion value object.

## Legacy Term entity hardening

The shared `Term` entity hardening passed the following checks on 2026-12-12:

- Existing Term storage and validation tests passed.
- New tests passed for blank values, non-string synonyms, and setter composition.
- Dependent search-string and protocol tests passed.
- Full validation passed with 147 PHPUnit tests and 242 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The empty constructor and setter-based hydration contract remain compatible with current model adapters. `Database` and `SearchString` remain outstanding legacy entities.

## Legacy Database entity hardening

The shared `Database` entity hardening passed the following checks on 2026-12-12:

- Database storage and validation tests passed.
- Dependent protocol tests passed.
- Full validation passed with 151 PHPUnit tests and 247 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The empty constructor and setter-based hydration contract remain compatible with current model adapters. `SearchString` now requires a `Database` domain object for its association.

## Legacy SearchString entity hardening

The shared `SearchString` entity hardening passed the following checks on 2026-12-12:

- Search-string storage and validation tests passed.
- Dependent search-string generation and protocol tests passed.
- Full validation passed with 154 PHPUnit tests and 251 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The empty constructor and setter-based hydration contract remain compatible with current model adapters. No database schema or search-string formatting behaviour changed.

## Selection criteria entity hardening

The inclusion and exclusion criteria hardening increment passed the following checks on 2026-12-12:

- Inclusion and exclusion criteria storage and validation tests passed.
- Selection policy, resolver, and evaluation-service tests passed.
- Full validation passed with 158 PHPUnit tests and 259 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves legacy model hydration, selection status semantics, and the database schema.

## Planning question entity hardening

The research-question, extraction-question, and quality-question hardening increment passed the following checks on 2026-12-12:

- Research-question, extraction-question, and quality-question tests passed.
- Dependent protocol tests passed.
- Full validation passed with 167 PHPUnit tests and 274 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves model hydration, option ordering, question types, score associations, and the database schema.

## Quality score entity hardening

The general-quality-score and question-score hardening increment passed the following checks on 2026-12-12:

- Quality score entity tests passed for numeric values, rules, descriptions, and invalid input.
- Dependent quality-question and protocol tests passed.
- Full validation passed with 170 PHPUnit tests and 281 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves model hydration, score associations, export data accessors, and the database schema.

## User entity hardening

The User entity hardening increment passed the following checks on 2026-12-12:

- User entity tests passed for complete and partial projections, fluent hydration, and invalid input.
- Existing authentication and user-profile service tests passed.
- Full validation passed with 180 PHPUnit tests and 303 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves partial user projections, password opacity, authentication behaviour, profile data handling, and the database schema. Password hashing and URL validation remain in their existing authentication and controller boundaries.

## Project core metadata hardening

The Project core metadata hardening increment passed the following checks on 2026-12-12:

- Project entity tests passed for metadata storage, partial projections, fluent hydration, and invalid input.
- Existing project overview, planning, and protocol tests passed.
- Full validation passed with 188 PHPUnit tests and 319 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves partial project projections, model hydration, export accessors, protocol-copy behaviour, and the database schema. Relation collections, workflow progress, and planning state remain outside this increment.

## Project collection-state hardening

The Project collection-state hardening increment passed the following checks on 2026-12-12:

- Project collection tests passed for empty defaults, array storage, fluent hydration, and invalid input.
- Existing project overview, planning, export, and protocol tests passed.
- Full validation passed with 205 PHPUnit tests and 340 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves collection contents, model hydration, export accessors, protocol-copy behaviour, and the database schema. Workflow progress, dates, and planning state remain outside this increment.

## Paper core identity hardening

The Paper core identity hardening increment passed the following checks on 2026-12-12:

- Paper entity tests passed for identity storage, partial projections, fluent hydration, and invalid input.
- Existing selection, quality, extraction, and export tests passed.
- Full validation passed with 212 PHPUnit tests and 353 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves partial paper projections, model hydration, export accessors, workflow status values, and the database schema. Optional bibliographic metadata and workflow statuses remain outside this increment.

## Paper bibliographic metadata hardening

The Paper bibliographic metadata hardening increment passed the following checks on 2026-12-12:

- Paper metadata tests passed for nullable values, typed storage, fluent hydration, and invalid input.
- Existing selection, quality, extraction, and export tests passed.
- Full validation passed with 217 PHPUnit tests and 361 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves nullable database metadata, export output, model hydration, workflow status values, and the database schema. URL, DOI, identifier-format, and workflow-status rules remain outside this increment.

## Paper workflow projection hardening

The Paper workflow projection hardening increment passed the following checks on 2026-12-12:

- Paper workflow tests passed for nullable projections, scalar status and score values, fluent hydration, and invalid input.
- Existing selection, quality, extraction, and export tests passed.
- Full validation passed with 223 PHPUnit tests and 376 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves raw status representations, score values, export accessors, model hydration, `Total` quality-status compatibility, and the database schema. Status enum conversion and transition policy remain in their existing service/model boundaries.

## Project workflow state hardening

The Project workflow state hardening increment passed the following checks on 2026-12-12:

- Project workflow tests passed for nullable projections, numeric progress values, date values, fluent hydration, and invalid input.
- Existing project overview, planning, protocol, and export tests passed.
- Full validation passed with 229 PHPUnit tests and 391 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves raw progress representations, date strings, model hydration, protocol-copy accessors, and the database schema. Planning state semantics and date relationship rules remain outside this increment.

## Paper persistence metadata hardening

The Paper persistence metadata hardening increment passed the following checks on 2026-12-12:

- Paper persistence metadata tests passed for nullable values, typed storage, fluent hydration, and invalid input.
- Existing selection, quality, extraction, and export tests passed.
- Full validation passed with 233 PHPUnit tests and 400 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves nullable database metadata, import/export behaviour, model hydration, and the database schema.

## Quality score interval invariant

The QualityScore interval invariant increment passed the following checks on 2026-12-12:

- Quality score tests passed for valid bounds and reversed-bound rejection in both hydration orders.
- Existing quality planning, quality question, and protocol tests passed.
- Full validation passed with 241 PHPUnit tests and 417 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves numeric representations, model hydration order, score descriptions, and the database schema.

## Quality question weight invariant

The Quality question weight invariant increment passed the following checks on 2026-12-12:

- Quality question tests passed for positive numeric values and rejection of negative weights.
- Existing quality evaluation, score calculation, planning, and protocol tests passed.
- Full validation passed with 242 PHPUnit tests and 418 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves numeric-string hydration, score calculation behaviour for valid weights, and the database schema.

## Extraction question type invariant

The extraction question type invariant increment passed the following checks on 2026-12-12:

- Extraction question tests passed for all three database-backed types and rejection of blank, unknown, and non-string values.
- Full validation passed with 248 PHPUnit tests and 424 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

`QuestionExtraction` preserves its string getter and setter-based model hydration contract. The domain now rejects values that cannot satisfy the `types_question` foreign-key contract.

## Project date-range invariant

The project date-range invariant increment passed the following checks on 2026-12-12:

- Project domain tests passed for valid dates, invalid calendar dates, and both setter orders for reversed ranges.
- Focused Project domain tests passed with 42 tests and 72 assertions.
- The date invariant preserves partial hydration and accepts equal start and end dates.
- Integration validation passed with existing project data, transaction rollback, and workflow-boundary checks.

Project dates now require the database-compatible `YYYY-MM-DD` representation and enforce `start_date <= end_date` before state changes are stored.

## Finite quality-value invariant

The finite quality-value invariant increment passed the following checks on 2026-12-12:

- Question-weight, quality-score, and quality-interval tests passed for finite values and rejection of non-finite numeric input.
- Full validation passed with 256 PHPUnit tests and 432 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

The increment preserves numeric-string hydration and valid scoring behaviour while preventing infinite values from entering quality configuration state.

## Paper quality-score invariant

The Paper quality-score invariant increment passed the following checks on 2026-12-12:

- Paper domain tests passed for nullable scores, numeric-string hydration, and rejection of non-numeric and non-finite values.
- Focused Paper domain tests passed with 24 tests and 47 assertions.
- Full validation passed with 258 PHPUnit tests and 434 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

The increment preserves nullable score projections and valid database numeric representations while preventing invalid calculated scores from entering the Paper entity.

## Quality answer identity invariant

The quality answer identity invariant increment passed the following checks on 2026-12-12:

- Quality evaluator tests passed for exact question-identifier matching, sparse identifiers, weighted scores, and incomplete-answer precedence.
- Full validation passed with 259 PHPUnit tests and 436 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

An evaluation is now `UNCLASSIFIED` when answer count matches the configured count but the question identifiers differ.

## Quality evaluator weight invariant

The quality evaluator weight invariant increment passed the following checks on 2026-12-12:

- Quality evaluator tests passed for positive weights and rejection of zero and negative values.
- Full validation passed with 261 PHPUnit tests and 438 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

The evaluator now enforces the same strictly positive weight rule as `QuestionQuality` when called directly.

## Selection criterion identity invariant

The selection criterion identity invariant increment passed the following checks on 2026-12-12:

- Selection policy tests passed for exact criterion matching, unknown evaluated criteria, protected statuses, and all selection rules.
- Full validation passed with 263 PHPUnit tests and 440 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Selection rules now ignore unknown evaluated criteria and do not count duplicate evaluations as distinct matches.

## Project date write-path invariant

The project date write-path invariant increment passed the following checks on 2026-12-12:

- Overall command tests passed for valid delegation and rejection of reversed ranges before gateway invocation.
- Full validation passed with 264 PHPUnit tests and 442 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Project date validation now applies to both domain hydration and overall planning writes.

## Quality planning write-path invariant

The quality planning write-path invariant increment passed the following checks on 2026-12-12:

- Quality planning command tests passed for valid delegation and rejection of invalid question weights before gateway invocation.
- Full validation passed with 265 PHPUnit tests and 444 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Quality planning writes now validate question, answer-score, and general-score state through domain entities before persistence.

## Extraction planning write-path invariant

The extraction planning write-path invariant increment passed the following checks on 2026-12-12:

- Extraction planning command tests passed for valid delegation and rejection of unsupported question types before gateway invocation.
- Full validation passed with 266 PHPUnit tests and 446 assertions.
- PHPStan reported no errors at the configured level 6.
- The application boundary check passed.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Extraction planning writes now validate question and option state through the extraction domain entity before persistence.

## Project configuration-state hardening

The Project configuration-state hardening increment passed the following checks on 2026-12-12:

- Project configuration tests passed for nullable values, typed text/object/boolean state, fluent hydration, and invalid input.
- Existing project protocol, overview, planning, and export tests passed.
- Full validation passed with 239 PHPUnit tests and 415 assertions.
- Integration validation passed, including transaction rollback and workflow-boundary checks.
- PHPStan reported no errors at the configured level 6.

The increment preserves empty search strategies, nullable rules, minimum-score objects, model hydration, protocol-copy accessors, and the database schema. Rule semantics and date relationship validation remain outside this increment.

The production image build also completed successfully with:

```text
docker build -f Dockerfile.production -t thoth:local .
```

## Runtime smoke verification

The Docker runtime returned HTTP 200 for `/health` and `/health/readiness`.

An authenticated seeded browser session opened restored QA fixture project 87 and verified these routes:

- `/dashboard`
- `/projects/87`
- `/projects/87/planning`
- `/projects/87/conducting`
- `/projects/87/reporting`
- `/projects/87/study-selection-admin`
- `/projects/87/quality-admin`
- `/projects/87/export`

The conducting tabs returned HTTP 200 from their AJAX endpoints:

- `/projects/conducting/import-studies?id=87`
- `/projects/conducting/study-selection?id=87`
- `/projects/conducting/quality-assessment?id=87`
- `/projects/conducting/data-extraction?id=87`

The browser reported zero console errors during tab navigation.

The QA fixture used for earlier browser checks was replaced by equivalent project 87 after the isolated project-creation cleanup. Project 87 is owned by the QA test user and is not used as production data.

The authenticated `/projects/new` page rendered the project creation form with required Title, Description, and Objectives fields. Submitting the empty form was blocked by browser validation and kept the user on the form without console errors. This is form smoke coverage, not a full mutation E2E journey.

An authenticated browser journey created temporary project 86, verified the redirect to its overview and owner access, then deleted it through the dashboard confirmation flow. A read-only database check confirmed that project 86, its membership, and its activity records were removed.

A second isolated browser journey created temporary project 89 and completed the planning prerequisites through the UI, imported one synthetic BibTeX paper, accepted it in study selection, scored it in quality assessment, and saved a text extraction answer. The quality evaluation returned valid JSON and the extraction row changed to `Done`. The journey also verified the progress-boundary fix for persisted values such as `100.00`. Project 89 was then deleted through its exact dashboard row; a read-only database check confirmed zero project, membership, database, bibliography, paper, and activity rows remain.

The journey exposed and fixed two compatibility defects: conducting views compared formatted progress strings too strictly, and quality evaluation reindexed sparse question IDs with `array_merge()`, producing a PHP warning and invalid JSON. The fixes preserve the existing status and scoring contracts.

## Criteria command write-path invariant

The criteria command write-path hardening increment passed the following checks on 2026-12-12:

- Criteria command tests passed for valid rule and pre-selection delegation, invalid criterion types, and unsupported rules.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Criteria planning writes now validate selection rules and criterion identity, description, type, and pre-selection state before persistence. The controller transport contract still accepts the existing string `true` and `false` values.

## Project administration write-path invariant

The project administration write-path hardening increment passed the following checks on 2026-12-12:

- Project administration command tests passed for valid delegation and rejection of blank project metadata before gateway invocation.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Project edit writes now validate title, description, and objectives through the `Project` domain entity before persistence.

## User profile write-path invariant

The user profile write-path hardening increment passed the following checks on 2026-12-12:

- User profile command tests passed for valid delegation, invalid profile values, and unsupported fields.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Profile writes now whitelist the supported `User` fields and validate each supplied value before persistence. Password hashing and URL-format validation remain in their existing authentication and controller boundaries.

## Project member write-path invariant

The project member write-path hardening increment passed the following checks on 2026-12-12:

- Project member command tests passed for valid delegation, unsupported levels, and invalid email values.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Member writes now validate email identity and the supported `Administrator`, `Viewer`, `Researcher`, and `Reviser` level vocabulary before persistence. Invalid levels use the existing exception-based controller error path.

## Search-string write-path invariant

The search-string write-path hardening increment passed the following checks on 2026-12-12:

- Search-string command tests passed for valid delegation, blank term rejection, and invalid search-strategy rejection.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Term and synonym writes now validate descriptions through `Term`, and search-strategy writes validate text through `Project` before persistence. Existing search-string formatting remains unchanged.

## Bibliography import write-path invariant

The bibliography import write-path hardening increment passed the following checks on 2026-12-12:

- Import command tests passed for valid delegation, invalid paper-record rejection, and blank database rejection.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Bibliography writes now validate database names, file names, and BibTeX record structure before persistence. Optional bibliographic fields remain compatible with the legacy importer.

## Overall configuration write-path invariant

The overall configuration write-path hardening increment passed the following checks on 2026-12-12:

- Overall command tests passed for valid delegation, date validation, and rejection of blank collection values.
- Project domain tests passed for typed collection elements and invalid input.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Overall configuration writes now validate domain, language, study-type, and keyword values through the `Project` domain entity before persistence.

## Research-question delete invariant

The research-question delete write-path hardening increment passed the following checks on 2026-12-12:

- Research-question command tests passed for valid delegation, invalid descriptions, and rejection of invalid identifiers before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Research-question deletion now validates its identifier through the `ResearchQuestion` domain entity before persistence.

## Planning question delete invariants

The planning question delete write-path hardening increment passed the following checks on 2026-12-12:

- Quality-planning and extraction-planning command tests passed for valid delegation and rejection of invalid identifiers before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Quality-question and extraction-question deletion now validate their identifiers through their respective domain entities before persistence.

## Extraction-option delete invariant

The extraction-option delete write-path hardening increment passed the following checks on 2026-12-12:

- Extraction-planning command tests passed for valid delegation, invalid question identifiers, and rejection of blank option text before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Extraction-option deletion now validates its question identifier and option text through `QuestionExtraction` before persistence.

## Quality-score delete invariants

The quality-score delete write-path hardening increment passed the following checks on 2026-12-12:

- Quality-planning command tests passed for valid delegation, invalid score values, and rejection of blank general-score descriptions before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Quality-score and general-score deletion now validate their inputs through the quality domain entities before persistence.

## Minimum quality-score update invariants

The minimum quality-score update hardening increment passed the following checks on 2026-12-12:

- Quality-planning command tests passed for valid delegation and rejection of invalid question-level and general minimum scores before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Minimum quality-score updates now validate score values, and question-level updates validate their question identifier, through the quality domain entities before persistence.

## Quality-score edit invariants

The quality-score edit write-path hardening increment passed the following checks on 2026-12-12:

- Quality-planning command tests passed for valid delegation and rejection of invalid previous score rules and descriptions before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Quality-score edits now validate both current and previous values through the quality domain entities before persistence.

## Question edit identity invariants

The question edit identity hardening increment passed the following checks on 2026-12-12:

- Research-question and extraction-planning command tests passed for valid delegation and rejection of invalid previous identifiers before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Research-question and extraction-question edits now validate previous identifiers, and extraction-question edits also validate the previous question type, before persistence.

## Execution status invariants

The selection and quality execution write-path hardening increment passed the following checks on 2026-12-12:

- Selection and quality command tests passed for valid delegation and rejection of unsupported status values before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Selection and quality execution commands now validate paper identifiers and status values through their domain contracts before persistence.

## Project deletion invariant

The project deletion write-path hardening increment passed the following checks on 2026-12-12:

- Project administration command tests passed for valid delegation and rejection of an invalid project identifier before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Project deletion now validates its identifier through the `Project` domain entity before persistence.

## Project administration identifier invariants

The project administration identifier hardening increment passed the following checks on 2026-12-12:

- Project administration command tests passed for valid delegation and rejection of invalid identifiers on edit and delete operations before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Project administration edits and deletion now validate their identifiers through the `Project` domain entity before persistence.

## Project-member identifier invariant

The project-member write-path hardening increment passed the following checks on 2026-12-12:

- Project-member command tests passed for valid delegation, membership validation, and rejection of an invalid project identifier before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Project-member add, edit, and delete operations now validate their project identifier through the `Project` domain entity before persistence.

## Extraction status invariant

The extraction-status write-path hardening increment passed the following checks on 2026-12-12:

- Extraction-status command tests passed for valid delegation and rejection of unsupported statuses before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Extraction status updates now validate paper identifiers and completion statuses through their domain contracts before persistence.

## Extraction-answer invariants

The extraction-answer write-path hardening increment passed the following checks on 2026-12-12:

- Extraction-answer command tests passed for valid delegation and rejection of unsupported previous statuses before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Extraction-answer updates now validate paper identifiers, extraction-question identifiers, and previous completion statuses. Empty text and null options remain supported because they clear existing answers.

## Quality-evaluation invariants

The quality-evaluation write-path hardening increment passed the following checks on 2026-12-12:

- Quality-evaluation tests passed for member and conflict coordination and rejection of invalid scores before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Quality evaluations now validate paper identifiers, quality-question identifiers, and scores through their domain entities before persistence.

## Selection-evaluation invariants

The selection-evaluation write-path hardening increment passed the following checks on 2026-12-12:

- Selection-evaluation tests passed for selection persistence, status resolution, and rejection of invalid statuses before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Selection evaluations now validate paper identifiers, criterion identifiers, project identifiers, and previous selection statuses before persistence.

## Project-protocol invariants

The project-protocol write-path hardening increment passed the following checks on 2026-12-12:

- Project-protocol tests passed for protocol mapping, incomplete-source failure, and rejection of invalid project identifiers before source access.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Project-protocol copies now validate source and target project identifiers through the `Project` entity before reading or writing protocol data.

## Search-string-generation invariants

The search-string-generation write-path hardening increment passed the following checks on 2026-12-12:

- Search-string-generation tests passed for generic generation and rejection of invalid database names before persistence.
- Full validation passed with the current PHPUnit suite and no syntax, static-analysis, dependency, or architecture errors.
- Integration validation passed, including transaction rollback and workflow-boundary checks.

Search-string generation now validates database names and project identifiers through their domain entities before querying or saving data.

## Limitations and outstanding work

- Integration fixtures for transaction rollback, project scoping, and eligibility rules are not yet part of the PHPUnit suite.
- PHPStan is configured at level 6 for framework-independent application services. The legacy framework layer requires a separate baseline before deeper analysis can be enforced.
- Persistence access remains in explicit CodeIgniter adapters for authentication and activity logging; application controllers no longer call those models directly.
- Search-string formatting preserves legacy output, including the current Engineering Village parenthesis shape. A product decision is required before changing it.
