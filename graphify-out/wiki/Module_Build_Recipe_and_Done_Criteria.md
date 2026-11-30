# Module Build Recipe and Done Criteria

> 10 nodes · cohesion 0.24

## Key Concepts

- **Template module (copy-and-rename scaffold)** (5 connections) — `AGENTS.md`
- **Done means (tests green, feature test + Playwright spec, 390/1280 px, NL/EN)** (3 connections) — `AGENTS.md`
- **All text in lang/nl and lang/en (same keys)** (3 connections) — `AGENTS.md`
- **Module base class (app/Livewire/Modules, one public method per button)** (3 connections) — `AGENTS.md`
- **Shared results screen via $this->finish()** (2 connections) — `AGENTS.md`
- **No database, accounts, or stored/sent data (session only)** (2 connections) — `AGENTS.md`
- **Pest feature/unit tests (php artisan test)** (2 connections) — `AGENTS.md`
- **Playwright e2e specs (NL + EN, 390 px + 1280 px)** (2 connections) — `AGENTS.md`
- **Module registry (config/safestart/modules.php)** (1 connections) — `AGENTS.md`
- **Shared Blade components (x-module-sheet, x-step-indicator, x-actions, x-tri-choice)** (1 connections) — `AGENTS.md`

## Relationships

- [Hard Rules for AI Assistants](Hard_Rules_for_AI_Assistants.md) (2 shared connections)

## Source Files

- `AGENTS.md`

## Audit Trail

- EXTRACTED: 10 (77%)
- INFERRED: 3 (23%)
- AMBIGUOUS: 0 (0%)

---

*Part of the graphify knowledge wiki. See [index](index.md) to navigate.*