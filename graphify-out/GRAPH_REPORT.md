# Graph Report - safestart-demo  (2026-11-30)

## Corpus Check
- 58 files · ~51,766 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 902 nodes · 1454 edges · 119 communities (29 shown, 90 thin omitted)
- Extraction: 92% EXTRACTED · 8% INFERRED · 0% AMBIGUOUS · INFERRED: 120 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Module Base and Caseworker Flow
- Module Base Class and Registry
- Caseworker Check Tests
- Evidence Vault and Hashing
- Composer Dependencies
- Demo Preflight and Security Settings
- E2E Specs and Helpers
- Triage Unit Tests
- CI Tests Workflow
- Frontend Packages and Vite
- Phone Handover Module
- Organisation Side Module
- Module Render Closures
- Phone Handover Tests
- Dependabot Config
- Scan Simulator
- Module Registry and Start Tests
- Phone Donor Module
- App Service Provider and Rate Limit
- Contributing Guide and Hypotheses
- Start Page Component
- Session Log
- AGENTS.md Project Overview
- Module Build Recipe and Done Criteria
- Experiment 3 and Business Model
- Caseworker Triage Logic
- Results Feature Tests
- Doc Navigation and Git Workflow
- Security Headers and Locale Middleware
- Results Text and Privacy Rules
- Results Text Builder
- Template Module Tests
- Caseworker Config Test Helpers
- Laravel Bootstrap
- Module 1 Caseworker (H1) and Shared Files
- Phone Donor Tests
- Frontend Alpine Components
- Coming Soon Component
- Rate Limit Tests
- Results Download Controller
- Results Component
- Definition of Done and Testing
- Module 2 Phone Handover (H2)
- Test Base Setup
- Calculator Screen
- Order Screen
- Scan Screen
- Pilot Screen
- Base Controller
- Back Action Partial
- Results View
- Advice Screen
- Route Screen
- Design and Accessibility Rules
- Confirm Screen
- Caseworker Page View
- Donor Page View
- Handover Page View
- Organisation Page View
- Template Page View
- Vault Page View
- Subscription Screen
- Language Toggle
- Scenario Screen
- Donor How Screen
- Donor Impact Screen
- Donor Status Screen
- Handover Move Screen
- Handover Old Phone Screen
- Vault Package Screen

## God Nodes (most connected - your core abstractions)
1. `SessionLog` - 46 edges
2. `CaseworkerCheck` - 37 edges
3. `Module` - 35 edges
4. `PhoneHandover` - 24 edges
5. `OrganisationSide` - 21 edges
6. `EvidenceVault` - 20 edges
7. `startDemo()` - 19 edges
8. `answers()` - 17 edges
9. `playToRoute()` - 16 edges
10. `Template` - 14 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt: disallow all crawlers` --semantically_similar_to--> `X-Robots-Tag: noindex, nofollow`  [INFERRED] [semantically similar]
  public/robots.txt → CONTRIBUTING.md
- `Changing module 1 via config and lang` --references--> `Module 1: Caseworker check`  [INFERRED]
  README.md → docs/TEAM.md
- `H3: CAW offices buy a subscription` --references--> `CAW (Flemish social work organisations)`  [INFERRED]
  docs/TEAM.md → README.md
- `{closure#1}()` --calls--> `Triage`  [EXTRACTED]
  tests/Unit/Caseworker/TriageTest.php → app/Support/Caseworker/Triage.php
- `SafeStart team plan (experiment 3, MVP)` --references--> `Shared files (Amalia merges)`  [EXTRACTED]
  docs/TEAM.md → CONTRIBUTING.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Five SafeStart demo modules, one per member** — docs_team_module_1_caseworker_check, docs_team_module_2_phone_handover, docs_team_module_3_evidence_vault, docs_team_module_4_organisation_side, docs_team_module_5_phone_donor, docs_team_shared_results_screen [EXTRACTED 1.00]
- **Nothing-stored, no-personal-data privacy rules** — readme_session_only_storage, contributing_no_personal_data, contributing_no_third_party_runtime, contributing_demo_banner, agents_hard_rules [INFERRED 0.85]
- **Demo security hardening controls** — contributing_content_security_policy, contributing_rate_limiting, contributing_input_validation, contributing_x_robots_tag, contributing_locked_state, public_robots_disallow_all [INFERRED 0.85]
- **Five SafeStart demo modules (each tests one business hypothesis)** — agents_module_caseworker, agents_module_handover, agents_module_vault, agents_module_organisation, agents_module_donor [EXTRACTED 1.00]
- **Module build recipe (Template copy, base class, shared components, finish, tests)** — agents_template_module, agents_module_base_class, agents_shared_components, agents_finish_results_screen, agents_modules_registry, agents_pest_tests, agents_playwright_e2e [EXTRACTED 1.00]
- **Privacy and security constraints of the demo** — agents_no_storage_rule, agents_made_up_data_rule, agents_blade_escaping_rule, agents_csp_rule, agents_professionals_only_rule [INFERRED 0.85]

## Communities (119 total, 90 thin omitted)

### Community 0 - "Module Base and Caseworker Flow"
Cohesion: 0.06
Nodes (3): CaseworkerCheck, Module, Template

### Community 1 - "Module Base Class and Registry"
Cohesion: 0.07
Nodes (35): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+27 more)

### Community 2 - "Caseworker Check Tests"
Cohesion: 0.10
Nodes (28): {closure#10}(), {closure#11}(), {closure#13}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#19}(), {closure#20}() (+20 more)

### Community 3 - "Evidence Vault and Hashing"
Cohesion: 0.08
Nodes (18): EvidenceVault, EvidenceHash, {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+10 more)

### Community 4 - "Composer Dependencies"
Cohesion: 0.05
Nodes (41): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+33 more)

### Community 5 - "Demo Preflight and Security Settings"
Cohesion: 0.08
Nodes (22): DemoPreflight, Content-Security-Policy with per-request nonce, Server-side input validation, #[Locked] state and screen checks, Rate limiting (throttle:demo), Security requirements, Stack: Laravel, Livewire 4 CSP-safe, Alpine.data, Tailwind 4, Pest, Playwright, X-Robots-Tag: noindex, nofollow (+14 more)

### Community 6 - "E2E Specs and Helpers"
Cohesion: 0.16
Nodes (18): ANSWERS, Lang, TEXT, TEXT, MOVES, OLD_PHONE, TEXT, BANNER (+10 more)

### Community 7 - "Triage Unit Tests"
Cohesion: 0.11
Nodes (17): answers(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}() (+9 more)

### Community 9 - "CI Tests Workflow"
Cohesion: 0.08
Nodes (24): concurrency, cancel-in-progress, group, jobs, pest, name, on, pull_request (+16 more)

### Community 10 - "Frontend Packages and Vite"
Cohesion: 0.12
Nodes (21): devDependencies, @fontsource/atkinson-hyperlegible@^5.3.0, @fontsource/source-serif-4@^5.3.1, laravel-vite-plugin@^3.1, @playwright/test@^1.65.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^8.0.0 (+13 more)

### Community 14 - "Phone Handover Tests"
Cohesion: 0.29
Nodes (12): advisedMoves(), advisedOldPhone(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+4 more)

### Community 15 - "Dependabot Config"
Cohesion: 0.12
Nodes (15): patterns, update-types, default-days, actions, composer, npm, update-types, interval (+7 more)

### Community 16 - "Scan Simulator"
Cohesion: 0.15
Nodes (3): ScanSimulator, {closure#1}(), {closure#28}()

### Community 19 - "App Service Provider and Rate Limit"
Cohesion: 0.20
Nodes (3): AppServiceProvider, {closure#1}(), GET /trusted proxies/_proxy()

### Community 20 - "Contributing Guide and Hypotheses"
Cohesion: 0.18
Nodes (12): Contributing to the SafeStart demo, Module-owned files, H4: corporate IT partners supply 60 used phones, Hypothesis: police / justice centres accept the evidence package, Module 3: Evidence vault, Module 5: Phone donor and refurb partner, Refurb flow statuses (pick-up to CAW delivery in 5 days), SHA-256 evidence hash (+4 more)

### Community 21 - "Start Page Component"
Cohesion: 0.27
Nodes (3): StartPage, Modules, {closure#1}()

### Community 22 - "Session Log"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#3}(), {closure#4}(), {closure#7}()

### Community 23 - "AGENTS.md Project Overview"
Cohesion: 0.24
Nodes (10): AGENTS.md (AI assistant instructions), Clickable Laravel demo (Livewire, Tailwind, Pest, Playwright), Module 1: Caseworker check (CaseworkerCheck, /m/caseworker), Module 5: Phone donor and refurb partner (PhoneDonor, /m/donor), Module 2: Phone handover and data transfer (PhoneHandover, /m/handover), Module 4: Organisation side (OrganisationSide, /m/organisation), Module 3: Evidence vault (EvidenceVault, /m/vault), SafeStart project (+2 more)

### Community 24 - "Module Build Recipe and Done Criteria"
Cohesion: 0.24
Nodes (6): Shared results screen via $this->finish(), Module base class (app/Livewire/Modules, one public method per button), Module registry (config/safestart/modules.php), Pest feature/unit tests (php artisan test), Playwright e2e specs (NL + EN, 390 px + 1280 px), Shared Blade components (x-module-sheet, x-step-indicator, x-actions, x-tri-choice)

### Community 25 - "Experiment 3 and Business Model"
Cohesion: 0.22
Nodes (10): Ana-Maria, Business Model Canvas (BMC), Four shared interview questions, H3: CAW offices buy a subscription, Interviewee invite message, Module 4: Organisation side, Pricing model (EUR 1,800/year + EUR 350 per package), Documentation experiment 3 report (+2 more)

### Community 27 - "Results Feature Tests"
Cohesion: 0.31
Nodes (4): {closure#2}(), {closure#4}(), {closure#6}(), finishTemplate()

### Community 29 - "Doc Navigation and Git Workflow"
Cohesion: 0.25
Nodes (5): CONTRIBUTING.md (rules, shared files, security, design), graphify-out/GRAPH_REPORT.md, graphify-out/wiki (index.md and area articles), README.md (setup, how it works, tests), docs/TEAM.md (module briefs, task lists, timeline)

### Community 33 - "Template Module Tests"
Cohesion: 0.32
Nodes (3): {closure#3}(), {closure#4}(), templateTask()

### Community 34 - "Caseworker Config Test Helpers"
Cohesion: 0.25
Nodes (8): caseworkerConfig(), {closure#1}(), {closure#30}(), {closure#31}(), {closure#32}(), {closure#33}(), {closure#34}(), {closure#35}()

### Community 36 - "Module 1 Caseworker (H1) and Shared Files"
Cohesion: 0.33
Nodes (6): Shared files (Amalia merges), Amalia, H1: caseworkers use the scan and checklist, Module 1: Caseworker check, Git branch and pull request workflow, Changing module 1 via config and lang

### Community 39 - "Frontend Alpine Components"
Cohesion: 0.60
Nodes (4): finish(), init(), show(), skip()

### Community 43 - "Rate Limit Tests"
Cohesion: 0.70
Nodes (4): asSession(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 46 - "Definition of Done and Testing"
Cohesion: 0.50
Nodes (4): Definition of done, Dutch text review by Flemish teammate, GitHub Actions tests workflow, Test suite (Pest + Playwright)

### Community 47 - "Module 2 Phone Handover (H2)"
Cohesion: 0.50
Nodes (4): H2: survivors accept the replacement phone, Module 2: Phone handover and data transfer, Noah, Sara (made-up client, case A)

## Knowledge Gaps
- **55 isolated node(s):** `closeWithoutOrder`, `orderPackage`, `continueFromScan`, `startScan`, `back` (+50 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 389 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **90 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `SessionLog` connect `Module Base Class and Registry` to `Module Base and Caseworker Flow`, `Results Download Controller`, `Results Component`, `Session Log`?**
  _High betweenness centrality (0.095) - this node is a cross-community bridge._
- **What connects `closeWithoutOrder`, `orderPackage`, `continueFromScan` to the rest of the system?**
  _55 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Module Base and Caseworker Flow` be split into smaller, more focused modules?**
  _Cohesion score 0.06442058496853018 - nodes in this community are weakly interconnected._
- **Why does `SafeStart team plan (experiment 3, MVP)` connect `Contributing Guide and Hypotheses` to `Experiment 3 and Business Model`, `Module 1 Caseworker (H1) and Shared Files`, `Results Text and Privacy Rules`, `Module 2 Phone Handover (H2)`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `Module Base Class and Registry` be split into smaller, more focused modules?**
  _Cohesion score 0.0744466800804829 - nodes in this community are weakly interconnected._
- **Why does `CaseworkerCheck` connect `Module Base and Caseworker Flow` to `Caseworker Check Tests`, `Module Render Closures`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `Caseworker Check Tests` be split into smaller, more focused modules?**
  _Cohesion score 0.10101010101010101 - nodes in this community are weakly interconnected._