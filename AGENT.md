# AGENT.md — COMP1841 Book Review Blog

Instructions for any AI assistant (Claude Code, Copilot, etc.) working in this repo.
Read this file first, then the files in `references/` and `docs/` before changing code.

## Coding style (required)
- Read and follow [coding_style.md](coding_style.md) before creating, editing, or reviewing code.
- It defines the shared PHP, PDO, template, validation, and MVP implementation conventions, adapted from `../monastore/` for the lab structure.
- The hard rules below take precedence if there is a conflict. Apply the style guide to new and changed code without unrelated rewrites.

## Project
Read the [MVP MVC plan](MVP/Plan.md) and [task index](MVP/tasks/README.md) before implementing MVP features. Follow task dependencies and keep task statuses aligned with actual work.

- Module: COMP1841 Web Programming 1 (University of Greenwich)
- Theme: blog platform for book reviews (reviews, authors/reviewers, categories/genres)
- Stack: PHP + PDO + MySQL (XAMPP / localhost), HTML5, CSS, small amount of JS
- Base: the lab-built Jokes CRUD site. It is EXTENDED, never replaced.

## Hard rules (from the assignment brief)
1. Keep the lab Jokes structure: controller files + `templates/` + `includes/` (DatabaseConnection, DatabaseFunctions). Re-contextualise names (joke -> review, author, category), do not rewrite from scratch.
2. PDO only. Never MySQLi. Always prepared statements with bound parameters.
3. Only add code the student can explain in a 10-minute viva. No clever patterns the student has not been taught. Prefer simple named functions, then generic reusable ones.
4. Every AI-generated snippet or external source is logged in `docs/ai-usage-log.md` (what, where, why, changes made) so it can be referenced in Harvard style.
5. The written report is NOT AI-written. The agent must not draft report prose. It may help with diagrams' structure, test-case ideas, or proofreading only if the student asks, and that gets logged.
6. Required features: list entries, add/edit/delete, a JOIN shown on screen, an image per entry, contact form emailing an admin.
7. Accessibility + validation must be real and testable: labels on inputs, alt text, semantic HTML, contrast, keyboard use, HTML5 validation plus PHP server-side validation.

## Workflow for each task
1. Read `docs/progress.md` and the relevant file in `references/`.
2. State a short plan and which files will change.
3. Make the smallest change that works; comment the code in plain English.
4. Explain what changed and why in 3-5 lines (the student must understand it).
5. Run `scripts/lint.sh` and test manually; add rows to `docs/test-log.md`.
6. Update `docs/progress.md` and, if AI code was used, `docs/ai-usage-log.md`.

## Folder map
| Path | Purpose |
|---|---|
| `public/` or project root | controllers (index.php, addreview.php, ...) |
| `templates/` | HTML view files |
| `includes/` | DatabaseConnection.php, DatabaseFunctions.php |
| `images/` or `uploads/` | review cover images |
| `references/` | assignment brief, lab notes, schema, sources list |
| `docs/` | progress, test log, AI usage log, report notes |
| `scripts/` | helper scripts (db export, lint, zip for submission) |

## Conventions
- Naming: `snake_case` for DB columns, `camelCase` for PHP functions (match the labs).
- Escape all output with `htmlspecialchars()`.
- File upload: check type + size, rename file, store only filename in DB.
- Never commit real passwords; DB credentials stay in `includes/DatabaseConnection.php` for localhost only.

## Definition of done
All required features working, no PHP warnings, ERD matches the exported SQL, test log filled, viva notes written.
