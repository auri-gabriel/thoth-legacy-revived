# Project structure

Adapt the structure to the repository's existing conventions and technology. Do not reorganize a project only to match this example.

```text
.
├── src/                 # Application and domain source code
│   ├── domain/          # Business rules and domain models, when applicable
│   ├── application/     # Use cases and orchestration, when applicable
│   ├── interfaces/      # HTTP, CLI, UI, messaging, or other adapters
│   └── infrastructure/  # Persistence, external clients, configuration
├── tests/               # Unit, integration, contract, and end-to-end tests
├── docs/                # Architecture, operations, and maintained references
├── .env.example         # Names and safe example values for required settings
└── README.md            # Setup, usage, and validation commands
```

Keep dependency direction explicit. Inner business rules MUST NOT depend on delivery or infrastructure details. Use ports, interfaces, or equivalent contracts when an external dependency must cross a boundary.
