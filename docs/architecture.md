# Thoth Architecture Notes

## Application operation boundaries

CodeIgniter controllers handle HTTP input, authorization, redirects, and response rendering. Application services handle reusable business operations and orchestration. Services MUST NOT depend on CodeIgniter globals when a model adapter can be passed explicitly.

Project access now has an explicit application boundary. `ProjectAccessService` evaluates membership through the `ProjectMembershipReader` contract, while `CodeIgniterProjectMembershipReader` adapts the existing `Project_Model` method. `Pattern_Controller` remains responsible for session state and redirect behavior.

Application operations use `ApplicationError` for safe, categorized failures and explicit input objects such as `CreateProjectInput` for validation at the application boundary. Controllers remain responsible for mapping these failures to the existing HTTP messages and redirects.

The protocol-copy path has characterization coverage in `ProjectProtocolServiceTest`. The coverage uses explicit fakes for the current CodeIgniter service locator and records the existing planning-section mapping before dependency extraction.

`ProjectProtocolService` now depends on `ProjectProtocolGateway`. `CodeIgniterProjectProtocolGateway` owns model loading and persistence adaptation. This keeps protocol orchestration independent from CodeIgniter while the project-creation use case remains on the legacy controller path until its transaction boundary is defined.

Project creation now uses `ProjectCreationService`, `CreateProjectInput`, and explicit project, protocol, and activity-log ports. The current persistence path still performs project creation, optional protocol copying, and activity logging as separate writes. A transaction boundary remains a documented follow-up because the existing model contract does not expose one.

The LaTeX export flow uses this boundary:

1. `Project_Export_Controller` validates the request and project access.
2. `LatexExportDataService` loads only the additional data required by the selected export sections.
3. `LatexExportService` renders the export response.

This extraction preserves existing route names, response generation, and model method contracts. It also makes the section-to-data mapping testable without a database.

## Trade-off

The service accepts the existing model object as an adapter instead of introducing a new repository interface. This keeps the change reversible and avoids a broad persistence rewrite. A repository port MAY be introduced when more export operations require the same boundary.
