# Product Requirements Document: Thoth Current System and Business Logic

## Overview

Thoth is a web platform for collaborative systematic literature reviews (SLRs). It supports the review lifecycle from project definition and protocol planning through study import, study selection, quality assessment, data extraction, reporting, and export. The system stores review projects, project membership, review criteria, paper-level decisions, quality scores, extraction answers, and activity records in MySQL.

This document describes the current product contract and business logic observed in the repository. It is an as-is product baseline for future specification, maintenance, and modernization work. It does not define new product behaviour. Where the implementation, database dump, and user-facing help text do not provide a consistent answer, this PRD records the uncertainty as an open question.

## Goals and success measures

- Provide a single traceable description of the current user journeys, roles, workflow stages, status values, and exports.
- Preserve the current SLR workflow while future engineering work is planned and reviewed.
- Make access decisions and status transitions observable and testable.
- Make the following evidence available for a future implementation or migration:
  - each core workflow stage has documented inputs, outputs, and completion conditions;
  - each project role has documented read and write capabilities;
  - each paper status and quality decision has a documented meaning and downstream effect;
  - each supported export has a documented audience and data source;
  - every unresolved business rule is explicitly listed rather than inferred.
- Measure future conformance by automated tests and browser checks covering account access, project creation, protocol planning, study processing, reporting, and export journeys.

## Users and user stories

- US1: As a visitor, I want to view public application information and search available projects so that I can discover review work without editing it.
- US2: As an authenticated user, I want to create an SLR project with a title, description, objectives, and optional protocol copy so that I can start a review efficiently.
- US3: As a project administrator, I want to edit project metadata and manage members and roles so that I can control collaboration.
- US4: As a researcher, I want to define the review protocol so that the team uses consistent questions, sources, criteria, quality rules, and extraction fields.
- US5: As a researcher, I want to import and remove bibliographic studies so that the project has a manageable study set.
- US6: As a researcher or reviser, I want to classify studies and resolve conflicts so that the project identifies the studies that continue through the review.
- US7: As a researcher or reviser, I want to score quality and resolve quality conflicts so that the team can identify studies that meet the quality threshold.
- US8: As a researcher or reviser, I want to answer extraction questions for accepted studies so that the review has structured evidence.
- US9: As a project member, I want to see progress, activity history, counts, and charts so that I can monitor review completion.
- US10: As a permitted project member, I want to export protocol and review data as DOCX, LaTeX, or BibTeX so that I can reuse the project outside Thoth.
- US11: As an account holder, I want to update my profile and password or use password recovery so that I can maintain access to my account.

## Scope and functional requirements

### Accounts and sessions

- FR-01: The system MUST allow a user to register with a name, unique email, and password.
- FR-02: The system MUST allow a registered user to sign in and sign out using an authenticated session.
- FR-03: The system MUST allow an authenticated user to update their name, email, institution, and Lattes link, subject to the current validation rules and email uniqueness constraint.
- FR-04: The system MUST store newly created and changed passwords using the current password-hashing mechanism. Existing legacy MD5 values MAY be upgraded after successful authentication.
- FR-05: The system MUST provide password recovery through a time-limited, single-use token flow when the configured email service and reset-token persistence are available.
- FR-06: Unauthenticated users MUST be redirected away from authenticated dashboard and project actions. Invalid credentials MUST NOT disclose whether an email or password was the cause.

### Projects and membership

- FR-07: An authenticated user MUST be able to create a project with a title, description, and objectives.
- FR-08: Project creation MUST create the creator as an Administrator and initialize the project’s default search-string, search-strategy, inclusion-rule, and exclusion-rule records.
- FR-09: A project creator MUST be able to create a new project by copying the planning protocol from an existing project when a source project is selected. The copy includes overall information, research questions, databases, search strings and strategy, criteria, quality configuration, and extraction questions.
- FR-10: An Administrator MUST be able to edit project title, description, and objectives and delete the project.
- FR-11: An Administrator MUST be able to add an existing user to a project, remove a member, and change a member’s project level.
- FR-12: The system MUST maintain the project membership levels defined by the current database vocabulary:
  - Administrator (level 1);
  - Viewer (level 2);
  - Researcher (level 3);
  - Reviser (level 4).
- FR-13: Membership MUST be evaluated per project. A user without a membership record MUST NOT access project data or actions.
- FR-14: When a member becomes an Administrator or Researcher, the system MUST provision per-member selection and quality records for existing papers. When a reviewer-capable member is changed to another level, the system MUST remove that member’s per-member selection and quality records according to the current implementation. The use of “Researcher” for this provisioning rule is an observed implementation detail and requires product confirmation.
- FR-15: The project overview MUST expose project metadata, members, stage progress, and an activity record to permitted members.

### Protocol planning

- FR-16: A project protocol MUST support overall information including domains, languages, study types, keywords, start date, and end date.
- FR-17: A project protocol MUST support one or more research questions.
- FR-18: A project protocol MUST support selected bibliographic databases and database-specific search strings, plus a generic search string and search strategy.
- FR-19: A project protocol MUST support inclusion and exclusion rules. The current rule vocabulary includes `All`, `At Least`, and `Any`.
- FR-20: A project protocol MUST support inclusion and exclusion criteria, including pre-selected criteria used by automatic study-selection status evaluation.
- FR-21: A project protocol MUST support quality questions, question weights, question-level score rules, general quality-score intervals, and minimum approval thresholds.
- FR-22: A project protocol MUST support data-extraction questions with the current question types: Text, Multiple Choice List, and Pick One List. Choice-based questions MUST support options.
- FR-23: Users with Administrator, Researcher, or Reviser membership MUST be able to create, edit, and delete planning configuration. Viewers MAY view planning data but MUST NOT change it.

### Study import and study selection

- FR-24: An Administrator or Researcher MUST be able to import bibliographic study records into a configured project database and remove an imported bibliography set.
- FR-25: Imported papers MUST be associated with a project database and expose bibliographic metadata including title, author, year, and source database.
- FR-26: A Researcher or Reviser MUST be able to record a per-member study-selection decision for a paper and update a paper-level decision when resolving a conflict.
- FR-27: The study-selection status vocabulary MUST include Accepted, Rejected, Unclassified, Duplicate, and Removed.
- FR-28: The system MUST evaluate a paper’s inclusion and exclusion criteria according to the configured rules and update its selection status when the paper is not marked Duplicate or Removed.
- FR-29: The system MUST support selection notes and display selection details and conflict data to permitted project members.
- FR-30: Accepted study-selection papers MUST be eligible for the quality-assessment stage. Papers that are not accepted MUST NOT enter the normal quality-assessment set.

### Quality assessment

- FR-31: A Researcher or Reviser MUST be able to record quality answers and quality status for eligible papers. A Researcher MUST be able to submit member-level quality evaluations; a Reviser or Administrator MUST be able to resolve quality conflicts.
- FR-32: The quality status vocabulary MUST include Accepted, Rejected, Unclassified, Duplicate, and Total as defined by the current domain enum.
- FR-33: The system MUST calculate a quality score from the configured question scores and weights and compare the result with configured approval thresholds.
- FR-34: The system MUST support quality notes, quality conflict inspection, and paper-level conflict resolution for permitted members.
- FR-35: Papers accepted by quality assessment MUST be eligible for data extraction. Papers not accepted MUST NOT enter the normal extraction set.

### Data extraction

- FR-36: A Researcher or Reviser MUST be able to enter answers for configured extraction questions for eligible papers.
- FR-37: The system MUST support text, single-choice, and multiple-choice extraction answers according to the configured question type.
- FR-38: The system MUST maintain extraction status for papers. The current status vocabulary includes Accepted, Rejected, Unclassified, Duplicate, and Removed.
- FR-39: The system MUST expose extraction data and counts to permitted project members and use accepted quality-assessment papers as the normal extraction input.

### Reporting and exports

- FR-40: A permitted project member MUST be able to view reporting data for a project, including stage counts, database distributions, status distributions, funnel information, activity series, quality scores, and extraction summaries where data exists.
- FR-41: A permitted project member MUST be able to export the project protocol and associated data as a DOCX document.
- FR-42: An Administrator, Researcher, or Reviser MUST be able to export selected project sections as LaTeX.
- FR-43: A permitted project member MUST be able to export project papers as BibTeX for the selected workflow step.
- FR-44: Exports MUST respect project membership authorization and MUST NOT expose another project’s data.

### Auditability and operations

- FR-45: Material account, project, membership, protocol, import, selection, quality, extraction, and export actions SHOULD be recorded in the project or user activity log when the current action path supports logging.
- FR-46: The application MUST expose a dependency-free liveness endpoint at `/health` that returns JSON and HTTP 200 when the web process serves requests.
- FR-47: The application MUST expose a database readiness endpoint at `/health/readiness` that returns JSON and HTTP 200 when the database accepts a short connection check, and HTTP 503 without database details when it is unavailable.

## Acceptance criteria

- CA-01: Given an unauthenticated request to the dashboard, when the request is processed, then the user is redirected to the public entry point and no dashboard data is rendered.
- CA-02: Given a registered user with valid credentials, when the user signs in, then an authenticated session is created and the user reaches the dashboard.
- CA-03: Given invalid credentials, when the user submits the sign-in form, then the user remains unauthenticated and receives a generic invalid-credential message.
- CA-04: Given an authenticated user, when the user creates a project, then the project exists, the creator is an Administrator, default planning records exist, and the project overview is reachable.
- CA-05: Given an Administrator selecting an existing project protocol, when a new project is created, then the supported planning records are copied to the new project without copying papers or membership records.
- CA-06: Given a non-member, when the user requests any project page or project action, then access is denied or redirected and the target project data is not returned.
- CA-07: Given a Viewer, when the user opens project data, then read-oriented project views are available and planning, import, selection, quality, extraction, membership, and project-edit mutations are rejected.
- CA-08: Given an Administrator, Researcher, or Reviser, when the user updates allowed protocol data, then the change is persisted for that project and an applicable activity entry is recorded.
- CA-09: Given imported papers and configured selection criteria, when a Researcher evaluates criteria, then the paper status reflects the configured inclusion/exclusion rule unless the paper is Duplicate or Removed.
- CA-10: Given multiple reviewers with different selection decisions, when a permitted reviewer resolves a conflict, then the paper-level selection status is updated and the conflict is no longer treated as unresolved.
- CA-11: Given a paper accepted in study selection, when quality answers meet the configured threshold, then the quality result can become accepted and the paper becomes eligible for extraction.
- CA-12: Given a paper not accepted in study selection or quality assessment, when a member requests the next workflow stage, then the paper is excluded from that stage’s normal working set.
- CA-13: Given a permitted member, when the member opens reporting, then the response contains the project’s current stage progress and available review statistics without data from another project.
- CA-14: Given a permitted member and a valid project protocol, when the member requests a supported export, then the corresponding DOCX, LaTeX, or BibTeX output is generated for that project and authorization rules are applied.
- CA-15: Given the application process is serving requests, when `/health` is requested, then the response is JSON with HTTP 200 and a healthy status.
- CA-16: Given the database is unavailable, when `/health/readiness` is requested, then the response is JSON with HTTP 503 and a generic unavailable status without credentials, host details, SQL, or stack traces.
- CA-17: Given a user requests password recovery with an existing account and configured email delivery, when the token is created, then the token expires according to the current one-hour rule and cannot be reused after a successful password update.

## User experience and accessibility

- The public journey includes home, about, help, login, registration, and password-recovery pages.
- Authenticated users use a dashboard to view projects and recent activity, then navigate to project overview, planning, conducting, reporting, and export pages.
- Project conducting is presented as tabs for import, study selection, quality assessment, and data extraction. Tab content is loaded through project-scoped requests.
- Viewer members receive visitor-oriented project views. Other roles receive the standard project views.
- Forms MUST provide labels, validation feedback, and a clear error or success result. AJAX actions MUST provide a visible result without requiring the user to infer a silent state change.
- The current front end uses Twig, Bootstrap 5, compiled SCSS, DataTables, Highcharts, Quill, Select2, SweetAlert2, and related browser libraries.
- Interactive controls MUST remain keyboard accessible, expose meaningful names, and preserve sufficient focus and error feedback. Charts and tabular data MUST have an equivalent textual or tabular interpretation where required by the consuming workflow.
- The current repository contains several help topics marked “Coming soon”; the PRD records those pages as existing navigation surfaces, not as complete documentation.
- English is the current documented interface and source language. Localization behavior is not specified by the current system and requires confirmation.

## Constraints and quality goals

- The current supported runtime is PHP 8.1, CodeIgniter 3, Composer 2.8, Node.js 22, npm 10, Apache, and MySQL 5.7 compatibility.
- The system MUST preserve the existing MySQL schema and data relationships unless a separately approved migration changes them.
- Project and member authorization MUST be enforced server-side for every project-scoped read and mutation. Client-side visibility is not an authorization boundary.
- Passwords MUST NOT be stored in plaintext. Known legacy password records MUST only be upgraded after successful verification.
- Error responses MUST NOT disclose passwords, reset tokens, database credentials, SQL, internal stack traces, or connection details.
- User-provided text, bibliographic content, notes, and extraction answers MUST be treated as untrusted input and escaped at the correct output context.
- Project data MUST be isolated by project membership and project identifiers. Exports MUST use the same authorization boundary as interactive pages.
- The application SHOULD maintain deterministic dependency lockfiles and containerized validation for PHP and front-end assets.
- The application SHOULD provide unit, integration, and browser verification for the business rules that affect paper status, access decisions, password migration, progress, and exports.
- The system SHOULD maintain useful activity records for collaborative review traceability.
- Current operational limitations include a tracked legacy third-party vendor tree with PHP 8.1 syntax incompatibility, existing Sass deprecation warnings, and the need for a repeatable seeded browser-test fixture.

## Out of scope

- Designing new SLR methodology or changing the meaning of the current workflow stages.
- Adding new roles, changing role permissions, or changing paper-status semantics without a separate business decision.
- Replacing CodeIgniter, Twig, MySQL, Apache, or the current Docker workflow.
- Creating a new public API, mobile application, or external integration contract.
- Introducing a new database schema, data migration, or destructive cleanup of legacy data.
- Implementing automated literature search, machine-learning classification, duplicate detection, or automatic conflict resolution.
- Defining a new localization strategy or translating the current interface.
- Replacing the current export formats with new formats.
- Treating the current help pages as a complete user manual.

## Assumptions and open questions

### Assumptions based on the current repository

- A project is the primary collaboration boundary. Users can belong to multiple projects with different levels.
- The project creator is the initial Administrator and the current help text indicates that this role is not intended to be transferred, although the member-management implementation must be treated as the authoritative behavior until confirmed.
- Researcher and Reviser are reviewer-capable roles. Viewer is read-oriented. Administrator has project-management authority and may also perform reviewer actions.
- The normal workflow order is planning → import → study selection → quality assessment → data extraction → reporting/export.
- “Accepted” at one stage is the normal eligibility condition for the next stage.
- The database dump is a representative legacy baseline and may not include all tables required by optional runtime paths.

### Open questions requiring product-owner confirmation

- OQ-01: Is the role officially named “Reviser” or “Reviewer”? The database uses “Reviser”, while comments and some business descriptions use “reviewer”.
- OQ-02: May an Administrator transfer or remove the original project creator? The help text says the administrator role cannot be changed, but the current mutation paths need a definitive business rule.
- OQ-03: What are the intended differences between Administrator, Researcher, and Reviser for each planning, selection, quality, extraction, and export action? The current endpoints do not apply one uniform permission matrix.
- OQ-04: Is the `password_resets` table managed outside `docs/database/thoth.sql`? The reset controller and model use that table, but it is not visible in the inspected database dump.
- OQ-05: Is the one-hour reset-token lifetime and single-use rule an approved business policy or only an implementation default?
- OQ-06: Should a project’s stage progress be derived dynamically on every read, persisted as currently implemented, or both? The current model calculates weighted progress and stores it in project columns.
- OQ-07: What exact criteria determine final acceptance when reviewer decisions disagree? The current system provides conflict pages and administrator/reviser resolution actions, but the governing policy is not stated in the help content.
- OQ-08: Is the `Total` quality status a user-visible state, an aggregate marker, or a legacy value? Its meaning differs from the other quality status names.
- OQ-09: Should deletion of a project, member, bibliography, protocol element, or answer be reversible or auditable beyond the current activity log?
- OQ-10: Which projects are intended to be discoverable through global search, and should non-members see project metadata or only public records?
- OQ-11: Which export sections and paper subsets are required for a publication-ready SLR deliverable? The current endpoints expose format-specific options, but the product contract does not define a complete export schema.
- OQ-12: What accessibility level and supported browsers are required for production use?
- OQ-13: What retention, deletion, consent, and institutional privacy rules apply to user profiles, project data, activity logs, and imported study content?
