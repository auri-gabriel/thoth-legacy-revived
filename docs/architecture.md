# Thoth Architecture Notes

## Application operation boundaries

CodeIgniter controllers handle HTTP input, authorization, redirects, and response rendering. Application services handle reusable business operations and orchestration. Services MUST NOT depend on CodeIgniter globals or legacy `*_Model` types. CodeIgniter adapter classes isolate those dependencies at the infrastructure boundary.

Project access now has an explicit application boundary. `ProjectAccessService` evaluates membership through the `ProjectMembershipReader` contract, while `CodeIgniterProjectMembershipReader` adapts the existing `Project_Model` method. `Pattern_Controller` remains responsible for session state and redirect behavior.

`Pattern_Controller::validate_level()` loads the project persistence adapter before evaluating access. Project-scoped controllers reuse that loaded adapter when composing readers and command gateways; they MUST NOT load `Project_Model` again in the same request.

Application operations use `ApplicationError` for safe, categorized failures and explicit input objects such as `CreateProjectInput` for validation at the application boundary. Controllers remain responsible for mapping these failures to the existing HTTP messages and redirects.

Study-selection policy is implemented in the framework-independent domain classes under `application/libraries/domain/selection`. `SelectionStatus`, `SelectionRule`, and `SelectionEvaluation` provide typed immutable values, while `SelectionStatusPolicy` owns protected-status handling, criterion-identity matching, rule evaluation, exclusion precedence, and change detection. `SelectionStatusResolver` is the compatibility adapter that converts legacy model values and preserves the existing application result shape.

`InclusionCriteria` and `ExclusionCriteria` now share typed `SelectionCriterion` getter contracts, explicit description and pre-selection invariants, and compatible fluent setters. Their empty constructors remain available to legacy model hydration.

`ResearchQuestion`, `QuestionExtraction`, and `QuestionQuality` now declare typed identifiers and descriptions. Extraction questions validate option strings, preserve insertion order, and accept only the database-backed `Text`, `Multiple Choice List`, and `Pick One List` types. Quality questions validate finite numeric weights and `ScoreQuality` associations while retaining setter-based model hydration.

`QualityScore` and `ScoreQuality` now declare finite numeric interval and score state, reject invalid descriptions and rules, and retain fluent setter hydration. Their constructors remain compatible with the existing protocol and model adapters.

`QualityScore` also enforces ordered interval bounds. Both setter orders remain valid for model hydration, but a start value greater than the end value is rejected.

`QuestionQuality` requires a strictly positive weight. Numeric strings remain accepted for legacy model hydration, while zero, negative, boolean, and non-numeric values are rejected.

`User` now declares nullable projection state for identity, authentication, membership, and profile fields. Its setters validate non-empty scalar values and return the entity for compatible hydration composition. Optional fields remain nullable because current login and membership projections populate different subsets of the user data. `UserProfileCommandService` validates and whitelists profile update fields through the `User` entity before persistence.

`Project` now declares typed nullable core metadata for partial overview and dashboard projections. Its identity, title, description, objectives, and creator setters reject invalid values and return the entity for compatible hydration composition. Relation collections now have explicit array state and validation while preserving empty collection defaults. Workflow progress now has nullable numeric scalar state. Project dates require valid `YYYY-MM-DD` calendar values and enforce `start_date <= end_date` while still allowing partial projections. Search strategy and selection rules are nullable text projections; minimum quality score is a nullable object projection; and the legacy date flag is nullable boolean state. Planning state remains in the legacy aggregate contract for a separate hardening increment.

`Paper` now declares typed nullable core identity for partial selection, quality, extraction, and export projections. Its identifier, title, author, and year setters reject invalid values and preserve fluent hydration. Optional bibliographic text metadata is nullable and type-validated to match database projections; numeric page counts accept integer or string database representations. Persistence metadata (`database`, `added_at`, and `updated_at`) is also nullable text state. Workflow status projections have explicit nullable scalar state, while the derived quality score accepts finite numeric values and preserves numeric-string hydration and legacy quality-status semantics.

Paper-level quality evaluation is implemented in the framework-independent domain classes under `application/libraries/domain/quality`. `QualityStatus` and `QualityEvaluation` provide typed immutable values, while `QualityEvaluator` owns numeric validation, positive-weight enforcement, weighted score calculation, threshold handling, exact question-set completion, and incomplete-answer precedence. `QualityScoreCalculator` is the compatibility adapter that preserves the existing `score` and `status` result shape. The aggregate `Total` quality status remains outside this domain contract until its product meaning is confirmed.

Extraction completion is implemented in the framework-independent domain classes under `application/libraries/domain/extraction`. `ExtractionCompletionStatus` represents the two statuses produced by completion evaluation, while `ExtractionCompletionPolicy` validates non-negative counts and applies the equality rule. `ExtractionStatusResolver` remains the compatibility adapter for the existing `change/status` result shape. The broader extraction status vocabulary remains outside this completion contract.

The legacy `Term`, `Database`, and `SearchString` entities now declare typed state and getter contracts, reject invalid values, and return themselves from setters for compatible hydration composition. Their empty-constructor and setter APIs remain available to CodeIgniter model adapters during the migration. `SearchString` requires a `Database` domain object for its database association.

The protocol-copy path has characterization coverage in `ProjectProtocolServiceTest`. The coverage uses explicit fakes for the current CodeIgniter service locator and records the existing planning-section mapping before dependency extraction.

`ProjectProtocolService` now depends on `ProjectProtocolGateway` and the explicit `ProjectProtocolSource` planning-data port. `CodeIgniterProjectProtocolGateway` owns model loading and persistence adaptation, while `CodeIgniterProjectProtocolSource` adapts the legacy project object getter names. This keeps protocol orchestration independent from CodeIgniter. `ProjectCreationService` now owns the project-creation transaction boundary and receives protocol, activity-log, and persistence ports.

Project creation now uses `ProjectCreationService`, `CreateProjectInput`, explicit project, protocol, activity-log, and transaction ports. The CodeIgniter transaction adapter wraps project creation, optional protocol copying, and activity logging in one database transaction and converts failed transaction status to a safe infrastructure error.

The unused `Project_Model::created_project()`, `Project_Model::deleted_project()`, `Project_Model::get_researchs()`, `Project_Model::get_project_import()`, `Pattern_Model::get_ids_members()`, `Pattern_Model::get_score_evaluation()`, and `Pattern_Model::get_id_researches()` helpers were removed. The supported `Project_Controller` routes remain available and now use application services.

Project overview and planning pages now use focused query services. Their CodeIgniter readers adapt the existing `Project_Model` methods, while the query services preserve the arrays and domain objects expected by Twig. Controllers no longer coordinate those page reads directly.

The conducting page now uses `ProjectConductingQueryService` and `ProjectConductingReader`. The reader preserves the existing data keys required by all server-rendered conducting tabs.

AJAX conducting-tab endpoints now use `ProjectConductingTabQueryService` and a tab reader adapter. Each endpoint retains its previous data contract and query scope.

Reviewer selection and quality pages now use `ProjectReviewQueryService` and `ProjectReviewReader`. Their conflict reads remain explicit dependencies, and the existing view data keys are preserved.

Project edit and member-management page reads now use `ProjectAdministrationQueryService` and `ProjectAdministrationReader`, preserving the existing project, user, and level data keys. Project and member-management writes now use command services and CodeIgniter gateway adapters; `ProjectAdministrationCommandService` validates project title, description, and objectives through the `Project` entity before persistence, and `ProjectMemberCommandService` validates member email and the `ProjectMemberLevel` vocabulary before persistence. Authorization remains at the controller boundary during migration.

Planning writes for quality, extraction, research questions, selection criteria, overall metadata, and database sources now use application command services and persistence gateway adapters. These services preserve legacy activity messages while controllers retain HTTP input mapping, authorization, and error handling. `OverallCommandService` validates the project date range and overall text collections through the `Project` domain entity before it invokes persistence. Project administration and project-member commands validate project identifiers through `Project` before persistence. Research-question, quality-question, and extraction-question delete operations validate their identifiers through their respective domain entities before persistence. Research-question and extraction-question edits validate both current and previous identities. Quality-score deletion, minimum-score updates, and edit operations validate current and previous values through the quality domain entities. Selection, quality, and extraction execution commands validate paper identifiers and their status values through `Paper`, `SelectionStatus`, `QualityStatus`, and `ExtractionCompletionStatus`. Extraction-option deletion also validates the question identifier and option text through `QuestionExtraction`. `CriteriaCommandService` validates selection rules and criterion identity, description, type, and pre-selection state through the selection domain entities before it invokes persistence.

Bibliography import and deletion now use `ImportCommandService` and its gateway adapter, preserving the existing paper-count activity and deletion response. The service validates database names, bibliography names, and the structural shape of imported BibTeX records before persistence; optional bibliographic fields remain governed by the legacy importer contract.

Search-term and synonym commands now use `SearchStringCommandService`. The service validates term and synonym descriptions through `Term` and validates search-strategy text through `Project` before persistence. Database-specific search-string formatting now uses the framework-independent `SearchStringGenerator`, while `SearchStringGenerationService` coordinates term reads, persistence, and activity logging.

User dashboard, profile, project search, home statistics, and project-creation source reads now use focused query services and CodeIgniter reader adapters. Profile updates use `UserProfileCommandService` and a persistence gateway. These boundaries preserve the existing controller payloads while keeping model calls out of the application-facing orchestration.

Authentication and password-reset flows now use `AuthenticationService` and `AuthenticationGateway`. `AuthenticationGateway` exposes the framework-independent `UserIdentity` port, while `CodeIgniterUserIdentity` adapts the legacy user object and getter names. Activity logging uses the existing `ActivityLogWriter` port through the protected shared-controller adapter; the legacy logging helper is not a public controller action. CodeIgniter models remain infrastructure adapters at these boundaries.

Health readiness uses `HealthReadinessService` and `DatabaseAvailabilityProbe`; the CodeIgniter database object is isolated in the infrastructure adapter while the response and status-code contract remains framework-independent.

Study-selection status evaluation now uses `SelectionStatusResolver`, which is framework-independent and preserves the current `All`, `At Least`, and `Any` rules. Exclusion matches take precedence over inclusion matches, and Duplicate/Removed statuses remain unchanged. Persistence and conflict resolution remain in the existing model adapter.

Criteria evaluation now uses `SelectionEvaluationService` and `SelectionEvaluationGateway`. The service coordinates select/deselect persistence, status resolution, and conditional status persistence. HTTP and activity-log handling remain in the controller.

Selection status, bulk status, conflict resolution, and note updates now use `SelectionCommandService` and `SelectionCommandGateway`. The CodeIgniter gateway adapts the existing model persistence methods while the controller retains authorization, logging, and response handling.

Selection conflict reads now use `SelectionConflictQueryService` and `SelectionConflictReader`. The boundary preserves both project conflict summaries and paper conflict details.

Selection paper detail reads now use `SelectionPaperQueryService` and `SelectionPaperReader`, preserving the existing JSON response contract.

Quality conflict reads now use `QualityConflictQueryService` and `QualityConflictReader`. The boundary preserves both project conflict summaries and paper conflict details while keeping authorization in the controllers.

Quality paper detail reads now use `QualityPaperQueryService` and `QualityPaperReader`, preserving the existing JSON response contract.

Quality score calculation now uses `QualityScoreCalculator` for weighted scores, per-question minimums, project minimums, and incomplete-answer status. `Quality_Model` remains responsible for loading answers and persisting the calculated result.

Quality evaluation commands now use `QualityEvaluationService` and `QualityEvaluationGateway`. The service coordinates member and conflict score selection, calculation, and member status checks while preserving the existing controller response and activity-log behavior.

Quality status, note, and conflict-resolution commands now use `QualityCommandService` and `QualityCommandGateway`. The CodeIgniter gateway adapts the existing model persistence methods while the controller retains authorization, logging, and response handling.

Quality planning CRUD commands now use `QualityPlanningCommandService` and its CodeIgniter gateway adapter, keeping model calls and activity-log composition out of the controller. The service validates question weights, question scores, and general score intervals through the quality domain entities before persistence.

Extraction completion now uses `ExtractionStatusResolver` to decide whether all configured questions have answers. `Extraction_Model` retains question-type-specific persistence queries and status updates.

Extraction answer commands now use `ExtractionAnswerService` and `ExtractionAnswerGateway`. The CodeIgniter gateway delegates text, single-choice, and multiple-choice persistence to the existing model methods. The controller retains authorization, activity logging, and JSON response handling.

Extraction planning CRUD commands now use `ExtractionPlanningCommandService` and its CodeIgniter gateway adapter, keeping question and option model calls out of the controller. The service validates extraction question types, identifiers, descriptions, and options through the extraction domain entity before persistence.

Extraction paper reads and explicit status updates now use `ExtractionPaperQueryService` and `ExtractionStatusService`, preserving the existing JSON payload and status command contract.

Reporting page composition now uses `ProjectReportingQueryService` and `ProjectReportingReader`. The CodeIgniter reader preserves all existing report fields and activity-series fallbacks.

The export flow uses `ProjectExportQueryService` and `ProjectExportReader` for data preparation:

1. `CodeIgniterProjectExportReader` adapts the existing `Project_Model` export reads.
2. `LatexExportDataService` depends on the explicit `LatexExportDataReader` port; `CodeIgniterLatexExportDataReader` adapts the legacy model methods required for optional LaTeX sections.
3. `ProjectExportQueryService` exposes DOCX, LaTeX, BibTeX, and conditional LaTeX data reads.
4. The existing export services render the response or file.

The query boundary preserves the existing export data shape. It does not change authorization or rendering behaviour.

DOCX export resolves the template from the local filesystem, uses a writable temporary output path when the application export directory is not writable, and streams the generated document as an attachment. The bundled PHPWord ZIP adapter now passes an explicit zero flags value for PHP 8.1 compatibility.

This extraction preserves existing route names, response generation, and model method contracts. It also makes the section-to-data mapping testable without a database.

## Trade-off

The export boundary introduces a small reader port for optional LaTeX data while keeping the existing model methods inside a CodeIgniter adapter. This avoids a broad persistence rewrite and allows the framework-independent data service to be tested with an explicit fake.
