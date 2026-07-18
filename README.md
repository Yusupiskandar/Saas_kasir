# AI Coding Agent Skills Framework

A collection of **21 specialized skills** organized into **6 development phases** to turn any AI coding agent (like Cursor or Claude) into a disciplined, high-performing senior software engineer.

This framework introduces a structured workflow using simple slash commands (`/spec`, `/plan`, `/build`, `/test`, `/review`, `/ship`) that guide the agent through defining, planning, building, testing, reviewing, and shipping code.

---

## 📂 Project Structure

```
├── .cursorrules                  # Main router and command mappings for Cursor
├── .cursor/
│   └── rules/                    # MDC (Markdown Cursor) rules for specific engineering skills
│       ├── 1-spec-writing.mdc
│       ├── 2-architecture-design.mdc
│       ...
│       └── 21-migration-execution.mdc
├── scripts/
│   └── compile-rules.js          # Compiler to bundle rules for Claude Projects
└── README.md                     # This documentation
```

---

## 🛠 How to Use

### 1. In Cursor (Native Support)
Cursor natively supports `.cursorrules` and MDC files in the `.cursor/rules/` directory:
*   Simply copy `.cursorrules` and the `.cursor/` folder into the root of your project workspace.
*   In Cursor Chat, type a command (e.g., `/plan` or `/build`) to direct the agent.
*   Cursor will automatically index and apply the relevant `.mdc` rules depending on your context, file paths, or mentions in chat.

### 2. In Claude (Claude Projects / Custom Instructions)
Since Claude Projects only accept documents or custom instructions:
1.  Run the compilation script in your terminal:
    ```bash
    node scripts/compile-rules.js
    ```
2.  This generates a single `claude_custom_instructions.md` file in the root.
3.  Copy the content of this file and paste it into the **Custom Instructions** section of your Claude Project, or upload the file directly to your project's knowledge files.

---

## 🚀 The Development Workflow (Slash Commands)

When working with your AI assistant, prompt it using these commands:

| Command | Phase | Description | Key Skills Applied |
| :--- | :--- | :--- | :--- |
| **`/spec`** | **Define** | Create PRDs, architecture diagrams, and DB schemas. | Spec Writing, Architecture, Database Design |
| **`/plan`** | **Plan** | Break down work, assess technical risks, and estimate tasks. | Task Decomposition, Risk Assessment, Estimation |
| **`/build`** | **Build** | Write clean, accessible, and secure backend & frontend code. | Clean Code, UI/UX/A11y, API Design, State, Errors |
| **`/test`** | **Test** | Write unit tests, E2E integrations, and apply TDD rules. | TDD, Unit Tests, E2E Tests, Mocking/Stubs |
| **`/review`** | **Review** | Audit code quality, refactor safely, and update docs. | Code Review, Refactoring, Documentation |
| **`/ship`** | **Ship** | Build/lint validation, zero-downtime database migrations. | CI/CD Readiness, Migration Execution |

---

## 📜 The 21 Engineering Skills

### 📐 Phase 1: Define (/spec)
1.  **Spec Writing (`1-spec-writing.mdc`):** Drafting thorough requirements and specifications.
2.  **Architecture Design (`2-architecture-design.mdc`):** Creating scalable, simple systems.
3.  **Database Design (`3-database-design.mdc`):** Planning tables, indexing, and normalization.

### 📋 Phase 2: Plan (/plan)
4.  **Task Decomposition (`4-task-decomposition.mdc`):** Dividing work into vertical slices.
5.  **Risk Assessment (`5-risk-assessment.mdc`):** Spotting technical traps and performance hot-spots.
6.  **Estimation (`6-estimation.mdc`):** Establishing complexity scores and criteria.

### 💻 Phase 3: Build (/build)
7.  **Clean Code (`7-clean-code.mdc`):** Applying SOLID, DRY, and reducing cognitive complexity.
8.  **UI/UX & Accessibility (`8-ui-ux-accessibility.mdc`):** WCAG 2.1 AA compliancy and semantic HTML.
9.  **Secure API Design (`9-secure-api-design.mdc`):** Inputs validation, security tokens, OWASP guidelines.
10. **State Management (`10-state-management.mdc`):** Unidirectional data flows and clean states.
11. **Error Handling (`11-error-handling.mdc`):** Graceful recovery, detailed logging, and custom errors.
12. **Performance Optimization (`12-performance-optimization.mdc`):** Query optimization and client asset tuning.

### 🧪 Phase 4: Test (/test)
13. **Test-Driven Development (`13-test-driven-development.mdc`):** TDD red-green-refactor loop.
14. **Unit Testing (`14-unit-testing.mdc`):** Writing isolated, resilient unit test suites.
15. **Integration & E2E Testing (`15-integration-e2e-testing.mdc`):** Workflow validation and browser automation.
16. **Mocking & Stubs (`16-mocking-and-stubs.mdc`):** Fake servers, mocks, and test double guidelines.

### 🔍 Phase 5: Review (/review)
17. **Code Review (`17-code-review.mdc`):** Self-auditing code for performance and correctness.
18. **Refactoring (`18-refactoring.mdc`):** Restructuring code without changing behavior.
19. **Documentation (`19-documentation.mdc`):** Maintaining code docstrings, READMEs, and API docs.

### 🚢 Phase 6: Ship (/ship)
20. **CI/CD Readiness (`20-ci-cd-readiness.mdc`):** Verifying builds, formats, and environments.
21. **Migration Execution (`21-migration-execution.mdc`):** Safe, zero-downtime DB migrations.
