# Application Service Organization

Application services are grouped by business capability. The directory is a
physical boundary. Class names remain unchanged during the incremental
migration so that this refactor does not change runtime behavior.

```text
application/services/
├── authentication/
├── extraction/
├── infrastructure/
│   └── health/
├── project/
│   ├── access/
│   ├── administration/
│   ├── conducting/
│   ├── creation/
│   ├── criteria/
│   ├── database/
│   ├── export/
│   ├── home/
│   ├── import/
│   ├── overview/
│   ├── overall/
│   ├── planning/
│   ├── protocol/
│   ├── reporting/
│   ├── research/
│   ├── review/
│   └── search/
├── quality/
├── search/
├── selection/
├── shared/
└── user/
```

Use the following rules for new services:

- Place application services with the capability that owns their use case.
- Keep framework adapters in the same capability directory until namespaces
  and dependency injection are introduced.
- Keep cross-cutting contracts and adapters in `shared/` only when they are
  used by more than one capability.
- Keep export renderers in `exports/`; project export query services belong in
  `project/export/`.
- Use relative `require_once` paths for services in the same capability.
- Update every entry point when moving a service. Do not add duplicate classes
  as path aliases.

There MUST be no service files directly under `application/services/`.
Namespace migration is a separate step and MUST preserve these capability
boundaries.
