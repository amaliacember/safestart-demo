# Security Headers and Locale Middleware

> 8 nodes · cohesion 0.43

## Key Concepts

- **SecurityHeaders.php** (6 connections) — `app/Http/Middleware/SecurityHeaders.php`
- **SetLocale.php** (5 connections) — `app/Http/Middleware/SetLocale.php`
- **.handle()** (4 connections) — `app/Http/Middleware/SecurityHeaders.php`
- **.handle()** (4 connections) — `app/Http/Middleware/SetLocale.php`
- **Closure** (4 connections)
- **Symfony\Component\HttpFoundation\Response** (4 connections)
- **SecurityHeaders** (3 connections) — `app/Http/Middleware/SecurityHeaders.php`
- **SetLocale** (3 connections) — `app/Http/Middleware/SetLocale.php`

## Relationships

- [App Service Provider and Rate Limit](App_Service_Provider_and_Rate_Limit.md) (4 shared connections)
- [Demo Preflight and Security Settings](Demo_Preflight_and_Security_Settings.md) (2 shared connections)
- [Laravel Bootstrap](Laravel_Bootstrap.md) (2 shared connections)
- [Module Render Closures](Module_Render_Closures.md) (1 shared connections)

## Source Files

- `app/Http/Middleware/SecurityHeaders.php`
- `app/Http/Middleware/SetLocale.php`

## Audit Trail

- EXTRACTED: 21 (100%)
- INFERRED: 0 (0%)
- AMBIGUOUS: 0 (0%)

---

*Part of the graphify knowledge wiki. See [index](index.md) to navigate.*