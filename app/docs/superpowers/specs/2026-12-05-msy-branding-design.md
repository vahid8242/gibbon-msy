# ECOLE COMMUNAUTAIRE MSY — Gibbon Customization Design Spec

Date: 2026-12-05
Base: Gibbon 30.0.03 (gibbonedu/core, GPL-3.0), `/home/vahid/gibbon-test/app`, Docker `gibbon-test-web` + `gibbon-test-db` (`gibbon_school`, MySQL 8.0, PHP 8.3-apache, port 127.0.0.1:8088).
(Note: mission referenced OpenSIS; OpenSIS was removed; target = Gibbon, user-confirmed.)

## 1. Intent
Transform Gibbon into school-specific platform named **ECOLE COMMUNAUTAIRE MSY**, preserve all native functionality + data + security, professional sobre UI. NOT rebuild from scratch, NOT fake features, NOT invented statistics, NOT remove security, NOT break native.

## 2. Shared understanding / assumptions (to correct)
- Keep GPL-3.0 + Gibbon attribution; never strip required license. (Mission: don't remove mandatory legal/license notices.)
- Native Gibbon roles (5): Administrator, Teacher, Student, Parent, Support Staff + gibbonPermission. Mission roles (Direction, Personnel administratif) map to Support Staff/Administrator + permissions; NOT invent new roles.
- "Don't modify data or schema arbitrarily; migrations reversible + documented + tested." Identity via `gibbonSetting` (organisationName etc.), not raw SQL edits without key verification.
- No emojis in UI; no excessive gradients/artificial colors; no generic AI template.
- Provided logo `/home/vahid/Images/Captures d’écran/Capture d’écran du 2026-09-15 19-18-18.png`; **agent has no vision, cannot verify**; may copy file as asset.
- No git repo -> no-git fallback: backup every file before editing; diff against backup; verify only intended lines changed; delete temp backups only after user confirms. Do not delete existing files.

## 3. Architecture strategy (PHASE 2)
- **Additive + protected existing code**: prefer NEW files; append at END; no rename/delete of existing exports/endpoints/files; no core rewrite; no unrelated refactor.
- **Theme**: keep `themes/Default` working; add overrides (new `themes/MSY` child OR new CSS loaded after core, not replace). Centralize colors in `:root`.
- **Palette**:
  - `--msy-green: #78C51D` (primary, dominant)
  - `--msy-pink: #E50078` (secondary accent, moderate)
  - `--msy-orange: #F28A00` (accent/indicators, moderate)
  - `--msy-white: #FFFFFF`
  - `--msy-bg: #F7F8F6`
  - `--msy-text: #252A25`
  - `--msy-gray: #737A73`
- **Name**: `ECOLE COMMUNAUTAIRE MSY` via existing `gibbonSetting` keys (verify key name first; currently renders `MSY - Gibbon`).
- **Branding surfaces**: header logo, login logo, favicon, school name, login, dashboard, sidebar, nav, buttons, forms, tables, stat cards, modals, notifications, error pages, footer, print + school documents where possible. Remove generic openSIS/visual references replaceable without breaking; not Gibbon-required attribution.
- **Logo**: copy provided PNG to `app/themes/Default/img/` + `app/favicon` (ico if convertible); cannot verify image.

## 4. Subsystems (decomposed; order = PHASES)
### A. Identity / Theming (PHASE 3)
Name, logo, favicon, CSS `:root`, login, dashboard shell, sidebar/nav, buttons/forms/tables/cards/modals/notifications/errors/footer/print. Verify `gibbonSetting` keys. No data/schema change unless reversible+documented. Existing files: state scope + approval (Rule 5).
### B. Dashboard + Sidebar (PHASE 4)
Real DB stats: total students, teachers, classes, per-level effectifs, attendance/absences, school stats, admin info, recent activity, alerts. **No invented numbers.** Sidebar organized by category + **role-filtered** (existing modules only; no fake features). Don't reduce native modules.
### C. Business configuration (PHASE 5)
School info/contacts/logo, school years, academic periods, classes, levels/form groups, subjects, grading config, admin docs, bulletin/report headers, report templates, print templates. Preserve native. Map to School Admin/Reports/Form Groups/Departments/System Admin. No arbitrary data wipe.
### D. Security (PHASE 6) — see §5
### E. Tests + Production (PHASE 7 + 8) — see §6

## 5. Security (PHASE 6, priority, nothing weakened)
Audit + harden:
- Auth: login robustness, `src/Auth`, `PasswordPolicy`, `gibbonPersonReset`, secure salted password hashing, never plaintext. Rate-limit / lockout login (verify existing). Password reset secure.
- Sessions: `src/Session`, `DatabaseSessionHandler`, `SessionEncryption`; HttpOnly, Secure (prod HTTPS), SameSite; idle+absolute expiry; anti-hijacking; `X-Frame-Options`/CSP; logout. Don't disable existing.
- Authorization: server-side `gibbonPermission` per role; no privilege escalation; least privilege; **IDOR test**: user cannot access others' data by changing id in URL/request. Verify per-role + per-module. Don't rely on client.
- Vulnerabilities audit + fix: SQL injection (prepared only), XSS (output escaping `htmlentities`/`htmlspecialchars`), CSRF (existing `csrftoken`+nonce, OAuth state; verify all POST), Broken Access Control, IDOR, Session Hijacking, Directory Traversal, malicious uploads, sensitive data exposure, error info leaks, server misconfig. Review found `extract()` (Importer/ImportType) + `exec()` (BackgroundProcessor) + installer `CREATE DATABASE`. `composer audit`. 
- Data protection: server validation, output escaping, prepared queries, sensitive-file protection, upload validation, admin audit logging, secret management (config.php/.env not in repo/client), HTTPS prod, backup+restore, protect student/family PII. No secrets in client. Never disable protection. `display_errors=Off`. 

## 6. Testing (PHASE 7) + Production (PHASE 8)
- After each change: app starts; modified pages; forms; navigation; all roles; permissions; HTTP req/res; native school features; mobile; `php -l`; run available `phpunit`/`codeception` (`composer test`); fix regressions. Never claim done unverified.
- PHASE 8: `php -l`, tests, `composer audit`, cache clear, restart container, backup before changes, doc, `docker compose up -d`. No data loss. Rollback via backup restore + revert edits (no git; saved copies).

## 7. Non-negotiables
No rebuild; no data destroy; no break native; no fake features; no invented stats; no removed security; no massive unexplained changes; no emojis; no excessive gradients; no artificial colors; no AI-template look; sobre professional; keep Gibbon license + `gibbonedu.org` attribution; preserve native Gibbon features; don't print secrets; `ECOLE COMMUNAUTAIRE MSY`.

## 8. Scope (stable-operation)
**Touch (additive first; existing only with explicit approval, stated risk + alternatives):** new `themes/MSY`/CSS, `gibbonSetting` name keys, logo/favicon assets, documented `gibbonSetting`, docs. **Not touch:** core `src/`, `gibbon.sql`, `CHANGEDB.php`, existing modules, `config.php` secrets, `.env`, `gibbonPerson` data, `gibbonPermission`, `rosariosis_db`, anything outside `/home/vahid/gibbon-test/app`. No deletion. 

## 9. Open / verify during implementation
`gibbonSetting` key names (organisationName etc.); whether child theme supported vs CSS append; logo visibility; existing CSP/HSTS/rate-limit; `composer audit`; tests availability; mobile rendering; which rendering components emit header/logo/footer. 

## 10. Honest limits
No vision -> cannot verify logo pixels/layout. No git -> backup+diff. Cannot verify visual unless user screenshots + Inspecteur; user has no-vision agent. No tests claimed run unless executed. 
