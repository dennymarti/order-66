<!-- leaf.context v1 -->

# Project Context

This file is the shared memory for this project. Every AI assistant working here — Claude, Codex, Cursor, or anything else — reads it before making changes and writes useful knowledge back when finished. Treat it as the source of truth for goals, decisions, and conventions.

---

## Working With This File

Read this file before performing any task, together with the project's code and the generated Leaf context. Do not ignore the decisions documented here unless the user explicitly overrides them. When uncertain, prefer preserving existing patterns over introducing new ones.

Format rules, so every agent's edits stay compatible:

1. The first line of this file is its format marker. Never remove or edit it.
2. Sections are `##` headings. Keep them in their current order. Preserve sections you don't recognize — another agent may own them. You may add project-specific sections at the end.
3. A line wrapped in underscores is a placeholder. If it contains `agent:`, it is an instruction to you: act on it, then replace the line with real content (or delete it if it no longer applies).
4. Keep entries to a single line each where possible, so edits from different agents merge cleanly.
5. Never store secrets, keys, or tokens here. Refer to `.env` keys by name only.
6. Do not duplicate mechanical information (routes, models, structure, modules). That lives in the code and in `leaf context`. This file holds only what the code cannot say: goals, decisions, and the reasoning behind them.

When your work is complete:

1. Add a line to Recent Changes: `* YYYY-MM-DD — what changed (key files)`. Newest first, five entries maximum; fold older entries into Known Decisions or delete them.
2. If the Current Goal is done, note it in Recent Changes and replace the goal. If you don't know the next goal, ask the user. Exactly one current goal at a time.
3. Record lasting choices in Known Decisions as `* Decision — reasoning.` A decision without its why gets relitigated by the next agent.
4. Keep this file concise. Summarize instead of appending indefinitely, remove outdated information, and prefer references to files over copying their contents.

---

## Project Summary

Order 66: customers sign up, get a generated Star Wars username and order customized sandwiches (bread, length, toppings).
Port of the original plain-PHP MVC school project (`../order-66-master`) to Leaf MVC 5 with Blade.

---

## Current Goal

Feature parity with `order-66-master` is done; the next goal hasn't been set yet, so ask the user.

---

## Architecture

### General

* Simplicity is preferred over cleverness.
* Explicit code is preferred over magic.
* Features should remain easy for humans and AI to understand.

### Services

* Service classes are preferred for external APIs and business logic.
* Controllers should remain thin.
* Avoid placing complex logic inside controllers.

### Validation

* Request validation should happen as early as possible.

### Database

* Database schemas are defined in `app/database`.
* Schema files are the source of truth for relationships.

### Frontend

* Blade views extending `layouts/app.blade.php`.
* Plain CSS ported from the original (`public/assets/css/style.css`), no Tailwind/Vite.

---

## External Providers

_agent: when the user adopts a provider, replace this line with a yaml block mapping one provider per concern, for example `billing: stripe`, `email: resend-smtp`, `storage: local`._

---

## Coding Conventions

* Keep controllers focused.
* Keep methods small and readable.
* Prefer service classes over duplicated logic.
* Reuse existing abstractions before introducing new ones.
* Follow existing naming patterns.

---

## Recent Changes

* 2026-12-12 — Ported order-66-master to Leaf: schemas + seeds (app/database), models, OrderService/UsernameGenerator, Auth/User/Order controllers, Blade views, leafs/auth with config/auth.php.

---

## Known Decisions

* This is a Leaf MVC app — all important files are in the `app` directory.
* Login is by generated `username`, not email — keeps the original product idea; `config/auth.php` sets `unique` to `['username']` and the redirects.
* Passwords use bcrypt via leafs/auth instead of the original unsalted SHA-256, for security. Old hashes are not compatible.
* Schema `relationships` create FK columns without DB constraints, so cascades (order toppings, a user's orders) are done in `OrderService` inside transactions.
* Orders are always looked up scoped to `auth()->id()` (`OrderService::findForUser`) — the original let anyone edit/delete any order or user by id.
* Mutating actions (delete order/account) are POST, not GET links as in the original.
* Timestamps are stored in UTC and shown in `APP_TIMEZONE` (.env), because Leaf has no app timezone setting.

---

## Future Ideas

* Prices exist on breads/lengths/toppings (from the original ERM) but are unused and unseeded; could show an order total.
