# Test log
| ID | Area | Test case | Input | Expected | Actual | Pass/Fail | Defect/Fix |
|---|---|---|---|---|---|---|---|
| D3 | Diagram | Validate MVP use case diagram (2026-11-05) | `MVP/diagrams/bookblog-use-case.drawio` | Valid XML; associations match planned scope; readable preview | Skill validator: 0 errors, 0 warnings, 0 through-vertex edges, 0 crossings, 0 overlaps. Local PNG visually checked. Native renderer/DOM check unavailable: missing CLI and network-denied viewer. | Pass (structural/local preview) | No runtime features tested; official draw.io rendering not verified. |
| D2 | Documentation | Verify saved MVP plan and task breakdown (2026-11-05) | `MVP/Plan.md`, task index, 12 task files, AGENT.md | 12 Todo tasks, required sections, valid links, acyclic dependencies and lab/PDO compatibility | Automated checks passed: 12 Todo tasks, all required sections, dependencies to earlier tasks, 162 resolved Markdown links, balanced fences. Manually reviewed lab/PDO compatibility. | Pass | Documentation only; no PHP/database implementation or runtime tests performed. |
| D1 | Documentation | Check coding guide registration and Markdown links (2026-11-05) | `AGENT.md`, `coding_style.md` | Guide linked, file links resolve, code fences balanced; rules retain lab/PDO requirements | Automated link/registration/fence checks passed; manually reviewed lab/PDO compatibility. PHP lint and browser tests not applicable to this documentation-only change. | Pass | No runtime code changed; `scripts/lint.sh` and PHP source files are not present in bookblog yet. |
| T1 | Validation | Empty title | "" | Error shown | | | |
| T2 | CRUD | Delete review | click delete | Row removed | | | |
| T3 | Accessibility | Keyboard tab order | Tab | Logical order | | | |
| T4 | Compatibility | Chrome / Firefox / mobile | open site | Same layout | | | |
