# Changelog

All notable changes to **verifynd** are recorded here, newest first.
Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Versions follow [Semantic Versioning](https://semver.org/).

## [Unreleased]

### 2026-12-25 — Rule families #10 (passwords) and #12 (file paths)

**Added**
- `rules/php/password-storage.yaml`: `weak-password-hash` (`ERROR`),
  `plain-text-password` (`ERROR`) and `loose-secret-comparison` (`WARNING`).
  35 test cases.
- `rules/php/file-path.yaml`: `file-path-from-request` and
  `web-address-from-request` (both `ERROR`). 28 test cases.

**Changed**
- `docs/RULES.md`: families #10 and #12 marked Tested, with what was left
  out of the plan and why.
- `docs/EVALUATION.md`: results for both families; updated totals.

### 2026-12-25 — Checks recognised in code outside functions

**Fixed**
- Seven rules in families #1, #5, #6, #7 and #8 flagged correct code when a
  check such as `in_array()` was in a page without functions.
- `sqli-request-in-query` no longer flags `$_GET['sort']` when that field was
  checked first and then read again.

**Added**
- 27 test cases in five `*.no-function.php` files.

**Changed**
- `docs/RULES.md`: checks are now tested inside and outside functions.
- `docs/EVALUATION.md`: how the problem was found, and proof that the fix
  hides no earlier finding.

### 2026-12-25 — Rule family #9: opening someone else's record (IDOR)

**Added**
- `rules/php/person-id.yaml`: `person-id-from-request` (`WARNING`, audit): a
  person's ID from the request used in a query, with no sign that the page
  compares it with the login. 26 test cases in 7 files.

**Changed**
- `docs/RULES.md`: family #9 marked Tested, with what counts as a check.
- `docs/EVALUATION.md`: results for family #9; updated totals; a known false
  alarm in four earlier rules, found during this work and not fixed yet.

### 2026-12-25 — Rule family #8: role chosen by the browser

**Added**
- `rules/php/privilege-from-request.yaml`, two rules, both `ERROR`:
  `role-saved-from-request` (a role from the visitor's form saved in the
  database or the session) and `role-trusted-from-cookie` (a decision made
  from a role stored in a cookie). 24 test cases.

**Changed**
- `docs/RULES.md`: family #8 marked Tested, with what the rules cannot see.
- `docs/EVALUATION.md`: results for these rules, including one miss on
  DVWA; updated totals.

### 2026-12-25 — Rule 4b: data changed without a login check

**Added**
- `rules/php/missing-login-check.yaml`: `data-change-without-login-check`
  (`WARNING`, audit): a page that takes visitor input and changes data, with
  no sign of a login check anywhere in the file. 18 test cases in 17 files.

**Changed**
- `docs/RULES.md`: family #4 marked Tested, with what counts as a check and
  what the rule cannot see. All of Tier 1 is now covered.
- `docs/EVALUATION.md`: results for rule 4b, including three false alarms
  and one miss on DVWA; updated totals.

### 2026-12-25 — Rule family #7: running code the visitor sent

**Added**
- `rules/php/run-code.yaml`, three rules, all `ERROR`:
  `shell-command-from-request` (visitor input in a server command),
  `code-from-request` (visitor input run with `eval()`, or used as the name
  of the function to call) and `unserialize-from-request` (visitor input
  turned back into PHP objects). 36 test cases.

**Changed**
- `docs/RULES.md`: family #7 marked Tested; why `assert()` is not covered.
- `docs/EVALUATION.md`: results for family #7; updated totals.

### 2026-12-22 — Visitor input read with filter_input()

**Fixed**
- The SQL injection and XSS rules missed visitor input read with
  `filter_input()` or `filter_input_array()`; `extract-from-request` missed
  `extract(filter_input_array(...))`.
- False alarms: `include-path-from-request` flagged `filter_input()` with a
  number filter, and `xss-request-in-page` flagged `filter_var()` with an
  HTML-encoding filter. Both now count as safe.

**Added**
- 16 test cases for the above.

**Changed**
- `docs/RULES.md`: which PHP filters count as safe, and where.
- `docs/EVALUATION.md`: what the rules missed before this fix.

### 2026-12-22 — Rule family #6: include and require built from input

**Added**
- `rules/php/file-include.yaml`: `include-path-from-request` (`ERROR`), the
  visitor's value used as the path of an `include`/`require`; and
  `include-path-not-set-here` (`WARNING`, audit), an include whose path
  variable is never set in the same file. 25 test cases.

**Changed**
- `docs/RULES.md`: family #6 marked Tested.
- `docs/EVALUATION.md`: results for family #6; updated totals.

### 2026-12-22 — Rule family #5: column and table names in SQL

**Added**
- `rules/php/sql-identifier.yaml`: `sqli-escaped-value-as-name` (family
  #5): a value escaped with `mysqli_real_escape_string()` or `addslashes()`
  used as a column or table name (after `ORDER BY`, `GROUP BY`, `FROM`,
  `INTO`, `UPDATE`, `JOIN`), where escaping does nothing. 17 test cases.

**Changed**
- `rules/php/sql-injection.yaml`: checking a value with `in_array()` or
  `array_key_exists()` before use now counts as cleaning (this was a false
  alarm on the recommended fix); the message says a column or table name
  must come from a fixed list. 7 new test cases.
- `docs/RULES.md`: family #5 marked Tested, with how it splits the work
  with family #1.
- `docs/EVALUATION.md`: results for family #5.

**Fixed**
- The XSS rule, `docs/RULES.md` and `docs/EVALUATION.md` called command
  injection family #5; it is #7. JavaScript XSS now points to family #14.

### 2026-12-21 — Rule family #2: cross-site scripting (XSS)

**Added**
- `rules/php/xss.yaml`: `xss-request-in-page` (`ERROR`) and
  `xss-stored-value-in-page` (`WARNING`). Taint rules from request data,
  or from database rows, to output: `echo`/`print`/`printf`/`<?= ?>`, and
  HTML built in strings to print later (glued with `.`, written inside a
  double-quoted HTML string, or an HTML `sprintf` template). JSON replies,
  escaping functions, number casts and fixed-list lookups are not flagged.
  19 must-flag and 9 must-not-flag test cases.

**Changed**
- `docs/RULES.md`: family #2 marked Tested; how the rule works; why a
  missing `ENT_QUOTES` is not flagged on PHP 8.1 and newer.
- `docs/EVALUATION.md`: XSS results on DVWA and EduAdapt; a full scan of
  every DVWA page with all 15 rules (101 findings: 93 real, 6 false alarms,
  2 follow-ons); corrected the 20 Dec count (47 findings, not 45); updated
  totals.

### 2026-12-20 — Rules 1b and 3c: SQL injection and file upload complete

**Added**
- `rules/php/sql-injection-escaping.yaml`: `sqli-escaped-value-unquoted`
  (family #1b): values escaped with `mysqli_real_escape_string()` or
  `addslashes()` used in SQL with no quotes around them. 10 test cases.
- `rules/php/file-upload-allowlist.yaml`: `upload-without-extension-allowlist`
  (family #3c, audit): an upload with no extension allow-list. 7 test cases.

**Changed**
- `docs/RULES.md`: families #1 and #3 marked Tested.
- `docs/EVALUATION.md`: DVWA's SQL injection *medium* pages now caught;
  results for 3c; a full scan of every DVWA page with all 13 rules
  (45 findings, 43 real, 2 false alarms); updated totals.

### 2026-12-19 — SQL injection and file upload rules; evaluation log

**Added**
- `rules/php/sql-injection.yaml`: `sqli-request-in-query` and
  `sqli-request-pasted-into-prepare` (family #1a). Taint rules from
  request data to mysqli/PDO query functions and to the SQL given to
  `prepare()`; casts, `intval`, escaping, hashes and fixed-list lookups
  count as safe. 15 test cases.
- `rules/php/file-upload.yaml`: `upload-keeps-visitor-filename` and
  `upload-trusts-browser-type` (family #3a, #3b). 10 test cases.
- `docs/EVALUATION.md`: results on DVWA and EduAdapt, the false alarms
  found and fixed on the way, and running totals.

**Changed**
- `docs/RULES.md`: #1a and #3a/#3b marked Tested, with next steps 1b and 3c.

### 2026-12-19 — Automatic rule tests; redirect and request-to-variable rules

**Added**
- `.github/workflows/test-rules.yml`: on every push and pull request,
  downloads Opengrep 2.2.0, checks its SHA-256 fingerprint and runs every
  rule's test file. A wrong answer or a rule file that does not load
  fails the run. Read-only access; actions pinned by commit SHA.
- `.github/dependabot.yml`: weekly pull requests for newer GitHub Actions.
- `rules/php/missing-access-check.yaml`: `redirect-without-exit` (family
  #4a): a `header("Location: ...")` decision with no `exit` after it.
  16 test cases in `missing-access-check.php`.
- `rules/php/privilege-from-request.yaml`: `extract-from-request` and
  `request-fields-to-variables` (family #8a): turning visitor input into
  PHP variables. 9 test cases in `privilege-from-request.php`.

**Changed**
- `README.md`: rule-test status badge.
- `docs/RULES.md`: #4a and #8a marked Tested; #8 now also lists the
  `$$key = $value` loop; testing section mentions the automatic run.

### 2026-11-16 — First rules: errors shown to visitors (family #11)

**Added**
- `rules/php/error-disclosure.yaml`: four rules. Two taint rules follow
  database error text (`mysqli_error()`, `$conn->error`) and caught
  exception messages through variables to `echo`, `die`, `exit` and
  `print`; two pattern rules flag `display_errors` switched on and
  `phpinfo()` left in.
- `rules/php/error-disclosure.php`: 20 test cases (14 must be flagged,
  6 must not), including common tutorial lines.

**Changed**
- `docs/RULES.md`: family #11 marked Tested.

### 2026-11-16 — Research-backed rule catalogue

**Added**
- `docs/RULES.md`: the catalogue of 19 rule families in priority order,
  ranked by how common each flaw is in tutorial-style PHP, how often it
  is exploited, and how reliably a rule can catch it. Each entry has the
  vulnerable and safe code, the detection approach and its sources, plus
  a manual checklist for what rules cannot see.

### 2026-11-03 — Project set up

**Added**
- `README.md`: what verifynd is, how it will work, and its status.
- `LICENSE`: MIT.
- `docs/RULES.md`: placeholder for the catalogue of mistakes verifynd
  will look for.
- `rules/`, `report/`: folders for the rules and the report builder.
