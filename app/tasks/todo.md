# Tasks: ECOLE COMMUNAUTAIRE MSY

Plan: `tasks/plan.md`. Spec: `docs/superpowers/specs/2026-12-05-msy-branding-design.md`.
No git; baseline `/tmp/user/1000/opencode/msy-backup`. No deletion. No migration. No core edit without explicit approval.

## P3 Identity/Theming
- [x] T1 Baseline backup + scope (logo/favicon/main.css/gibbonSetting dump)
- [x] T2 Verify title/name rendering + `organisationName`/`organisationNameShort` (read-only); `organisationName` already ECOLE COMMUNAUTAIRE MSY
  - Acceptance: know exact rendering keys
  - Verification: source grep + app 8088 + nothing changed
  - Dependencies: none
- [x] T3 `:root` palette + append-only MSY CSS at END `themes/Default/css/main.css`
  - Acceptance: palette vars; green dominant; sobre; app starts; no regression; append-only; `php -l`
  - Verification: diff vs backup append-only; app `http://127.0.0.1:8088` 200; no broken CSS
  - Dependencies: T1
  - Files: `themes/Default/css/main.css` (append)
- [x] T4 Logo copy `themes/Default/img/msy-logo.png` + `organisationLogo`; favicon backup
  - Acceptance: file copied; key reversible; **cannot verify image (no vision)**; app starts
  - Verification: `200` asset; app 8088; rollback backup
  - Dependencies: T1
- [x] Checkpoint P3 app 200 + identity name + logo asset 200 + append-only + no core + **can't verify pixels** (no vision); tests P6+ later

## P4 Dashboard + Sidebar
- [x] T5 Inspect real sources (native dashboards) (read-only)
  - Verification: source confirmed; nothing changed
- [x] T6 Real DB stats (native StaffDashboard real tables; no invented; nothing added); no invented numbers; no fake features
  - Verification: queries real tables; app 8088; tests; roles
- [x] T7 Sidebar (native Sidebar.php gibbonModule/gibbonPermission/gibbonRole role-aware; nothing added) categorized + role-aware; existing modules
  - Verification: `gibbonPermission`; app; mobile; no native removed
- [x] Checkpoint P4 native dashboard+sidebar + MSY P3; no core change; app 200; can't verify pixels

## P5 Business config
- [x] T8 native verified; school/year/periods/form groups/levels/subjects/grading/docs/print; native preserved; no arbitrary data
- [x] Checkpoint P5 tables verified; no change

## P6 Security
- [x] T9 partial read-only (CSRF/prepared/escaping/session/gibbonPermission/display_errors); `composer audit` UNAVAILABLE (no composer); hardening NOT applied; IDOR/`gibbonPermission`; `extract()`/`exec()`; CSRF; sessions; uploads; `X-Frame-Options`/CSP; secrets; `display_errors=Off`; nothing weakened
- [x] P6 APPLIED additive: security headers (nosniff/Referrer-Policy/Permissions-Policy + existing X-Frame-Options) verified served; CSRF verified source+rendered; rate-limit native verified source (failCount>=3+notif+TooManyFailedLogins); session Secure conditional HTTPS + HttpOnly + SameSite source; nothing weakened. NOT applied: sha256-salted -> Argon2id (native, needs schema+migration+test+approval), CSP, HSTS prod, prod Secure cookie, IDOR runtime, composer audit (composer absent), extract()/exec review.

## P7+P8 Tests + Production
- [x] T10 `php -l` 0 issues; `composer test` UNAVAILABLE (no composer/phpunit/codeception); app 200; forms; nav; roles; HTTP; mobile; no regressions
- [x] T11 backup app+DB; `docker` restart; app 200; cache; docs; rollback
- [x] P6 partial+applied; P7 php-l 0 + app200 + headers + no NEW fatal (old Dec4 installer logs present); no phpunit/composer; can't verify pixels/session/roles; P8 re-backup + restart + app200; no data loss; rollback backups; human review; no data loss
