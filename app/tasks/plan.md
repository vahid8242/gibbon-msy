# Implementation Plan: ECOLE COMMUNAUTAIRE MSY — Gibbon Customization

Spec: `docs/superpowers/specs/2026-12-05-msy-branding-design.md`
Base: Gibbon 30.0.03, `/home/vahid/gibbon-test/app`, Docker, no git.
Task list target: `tasks/todo.md`. **No pre-existing incomplete plan found.**

## Overview
Progressively rebrand Gibbon as ECOLE COMMUNAUTAIRE MSY + sobre professional UI + security hardening + real-data dashboard, preserving native features/data + license. Additive first; existing core edits require explicit approval (stable-operation Rule 5).

## Architecture Decisions
- **Additive + protected existing code.** New files; append-only; no rename/delete; no core rewrite; no unrelated refactor.
- **Name**: `gibbonSetting.organisationName` **already `ECOLE COMMUNAUTAIRE MSY`**; `organisationNameShort=MSY`. Verify title rendering before changing short. Keep Gibbon attribution + license.
- **Theme**: keep `themes/Default`. `Page::getAllStylesheets` loads `themes/Default/css/main.css` + `resources/assets/css/theme.min.css` + `core.min.css` + `getTheme()->stylesheets`. **Recommended**: append-only MSY overrides + `:root` palette at END of `themes/Default/css/main.css` (no core edit; backup saved). Alternative `msy.css` + `Page::add('msy',...,weight:20)` (core edit + approval).
- **Palette**: `--msy-green #78C51D`, `--msy-pink #E50078`, `--msy-orange #F28A00`, `--msy-white #FFFFFF`, `--msy-bg #F7F8F6`, `--msy-text #252A25`, `--msy-gray #737A73`. Green dominant; pink/orange moderate. No emojis/gradients.
- **Logo**: `gibbonSetting.organisationLogo=themes/Default/img/logo.png`. **Cannot verify provided PNG (no vision).** Additive copy `themes/Default/img/msy-logo.png` + set `organisationLogo`, backup; reversible.
- **Security**: no existing protection removed; `gibbonPermission`; prepared; CSRF; escaping; sessions; `composer audit`. No schema/data arbitrary.
- **No git -> no-git fallback.** Baseline `/tmp/user/1000/opencode/msy-backup`. Diff before/after; no deletion; temp backups removed only after user confirms.
- **DB**: no migration; no schema change. `gibbonSetting` reversible only after key verification + dump backup (`gibbonSetting.orig.sql`).

## Task List

### Phase P3: Identity / Theming
- [ ] T1 Baseline + scope (done: backup; verify no core edits)
- [ ] T2 Verify title/name rendering + `organisationName`/`organisationNameShort` (read-only)
- [ ] T3 `:root` palette + MSY append-only CSS at end `main.css`; `php -l`; app 8088; no regression
- [ ] T4 Logo copy + `organisationLogo`, favicon backup; **cannot verify image**; app 8088
- [ ] Checkpoint P3: app starts, identity, no native break, diff append-only

### Phase P4: Dashboard + Sidebar
- [ ] T5 Inspect real dashboard modules + `gibbonPerson`/`gibbonFormGroup`/`gibbonAttendance` sources (read-only)
- [ ] T6 Real DB stats (no invented numbers); **no fake features**; role-filtered; additive rendering
- [ ] T7 Sidebar organized + role-aware; existing modules; additive
- [ ] Checkpoint P4: tests + roles + mobile

### Phase P5: Business configuration
- [ ] T8 School info/contacts/logo, years, periods, form groups, levels, subjects, grading, docs, bulletin/report + print headers; native preserved; no arbitrary data
- [ ] Checkpoint P5: native admin flows tested

### Phase P6: Security
- [ ] T9 `composer audit`; verify `gibbonPermission` IDOR per role; review `extract()`/`exec()`; CSRF all POST; sessions Secure/HttpOnly/SameSite; uploads; `X-Frame-Options`/CSP; `display_errors=Off`; secrets
- [ ] Checkpoint P6: security tests; no protection weakened

### Phase P7 + P8: Tests + Production
- [ ] T10 `php -l`, `composer test` (phpunit/codeception) if available; forms; nav; roles; HTTP; mobile; no regressions
- [ ] T11 backup; `docker compose` restart; cache; docs; rollback plan
- [ ] Checkpoint: all acceptance; human review; no data loss

## Risks and Mitigations
| Risk | Impact | Mitigation |
|------|--------|------------|
| No git | High | no-git backup + diff; no delete; rollback restore |
| No vision | Med | cannot verify logo/layout; user screenshots + Inspecteur |
| `organisationNameShort` title | Med | verify rendering before change |
| CSS load order | Med | append-only `main.css`; verify `Page::getAllStylesheets` |
| Core edits | High | Rule 5 stop + explicit yes; additive preferred |
| `gibbonSetting` data | High | verify key + dump backup; reversible; no schema |
| Native break | High | `php -l` + tests + app 8088 + no delete |
| No `writing-plans` skill | Low | use `planning-and-task-breakdown`; honest |
| Vendor `extract()`/`exec()` | Med | P6 audit; not auto-fix core |
| No tests claimed | — | only claim run tests |

## Open Questions
- Approve append-only `main.css` vs `msy.css`+core `Page::add`?
- `organisationNameShort` change for title?
- Provided logo verification (no vision)?
- `composer test` availability?
- `writing-plans` unavailable; proceed `planning-and-task-breakdown`?
