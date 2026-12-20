# Evaluation log

How verifynd's rules behave on real code, written down as each rule lands.
This is a working log, not the final accuracy measurement: that comes later,
on NIST's labelled PHP test suite and on outside projects (see
[RULES.md](RULES.md#how-rules-are-tested-and-measured)).

**Terms.** A *true positive* is a real problem the rule flags. A *false
alarm* (false positive) is safe code the rule flags. A *miss* (false
negative) is a real problem the rule does not flag.

**Setup.** Opengrep 2.2.0 (rules first written on 2.0.0 and re-checked on
2.2.0). Each project was scanned read-only; no code from these projects is
copied into verifynd.

## Projects used

| Project | What it is | Version scanned |
|---|---|---|
| DVWA (Damn Vulnerable Web Application) | A public practice app ([github.com/digininja/DVWA](https://github.com/digininja/DVWA)). Each page comes in *low*, *medium* and *high* versions that are deliberately vulnerable and an *impossible* version that is written safely, which gives known answers for both catches and false alarms. | commit `5c41a21`, 11 Dec 2026 |
| EduAdapt | A private PHP + mysqli learning platform (the author's team capstone), scanned before and after its own security fixes. Reported here as counts only. | several commits, Oct–Dec 2026 |

## Results by rule family

### #1 SQL injection: `sqli-request-in-query`, `sqli-request-pasted-into-prepare`, `sqli-escaped-value-unquoted`

| DVWA page | Level | Expected | Result |
|---|---|---|---|
| SQL injection | low | flag | ✅ flagged (MySQL and SQLite code paths) |
| SQL injection | medium | flag | ✅ flagged by rule 1b: escaping used on an unquoted number (MySQL and SQLite paths) |
| SQL injection | high | flag | ❌ missed: the value is stored in the session on another page; one-file rules cannot follow it |
| SQL injection | impossible | quiet | ✅ quiet |
| Blind SQL injection | low | flag | ✅ flagged |
| Blind SQL injection | medium | flag | ✅ flagged: SQLite path by rule 1a, MySQL path by rule 1b |
| Blind SQL injection | high | flag | ✅ flagged (value from a cookie) |
| Blind SQL injection | impossible | quiet | ✅ quiet |

EduAdapt: no findings on the current code (50 PHP files, heavy mysqli use).
On the version before its "month filter" fix, the prepare rule flagged the one
place where a value was pasted into `prepare()`: the issue that fix addressed.

**Changed because of this evaluation:** the first version flagged the
recommended fix for column names (picking the column from a fixed list with
the visitor's input as the key). Fixed with Opengrep's
`taint_assume_safe_indexes` option, and kept as a test case. The first
version of rule 1b let its text check run across line breaks, so it joined
two unrelated strings and flagged 4 safe *impossible* pages (plus one
duplicate). Fixed by keeping the check to one line; a value in a multi-line
SQL string is now a documented gap.

### #3 File upload: `upload-keeps-visitor-filename`, `upload-trusts-browser-type`, `upload-without-extension-allowlist`

| DVWA page | Level | Expected | Result |
|---|---|---|---|
| File upload | low | flag | ✅ flagged: keeps the visitor's file name |
| File upload | medium | flag | ✅ flagged: keeps the name, and trusts the browser's file type (reported twice on one line, one per comparison) |
| File upload | high | flag | ✅ flagged: keeps the name (extension is checked, the name is not) |
| File upload | impossible | quiet | ✅ quiet |

EduAdapt has no upload code.

**Changed because of this evaluation:** the browser-type rule wrongly
flagged the *impossible* page, whose `if` also checks the real image content
but has an `else` branch. Fixed, and kept as a test case.

Rule 3c (`upload-without-extension-allowlist`) on the same four pages: flags
*low* (no check) and *medium* (only the browser's file type is checked), and
stays quiet on *high* and *impossible*, which compare the extension with a
fixed list. While testing it, all its test cases first sat in one file, and
a check written for one case silenced the cases below it. That showed the
rule treats any check earlier in the file as covering every later upload;
kept deliberately (fewer false alarms, some misses) and documented.

### #4a Redirect without exit: `redirect-without-exit`

EduAdapt: 28 redirects. The first version flagged 2 safe ones, where a single
`exit` comes straight after a whole `if`/`else`. Fixed (and the nested shape
added as a test case); now 0 findings.

### #8a Request fields turned into variables: `extract-from-request`, `request-fields-to-variables`

EduAdapt: none present, none flagged.

### #11 Errors shown to visitors: `db-error-shown-to-visitor`, `exception-message-shown-to-visitor`, `display-errors-enabled`, `phpinfo-left-in-code`

EduAdapt before its error-handling fixes: 9 findings, all real leaks of
database error text to the browser (8 confirmed; 1 was already limited to the
developer's own machine by a condition the rule cannot evaluate). After the
fixes: 0.

**Changed because of this evaluation:** the first version only caught errors
printed in one step. Real code mostly stored the message in a variable first,
so the two error rules were rewritten as taint rules.

## All rules on all of DVWA (20 Dec 2026)

All 13 rules on every DVWA page, not only the SQL injection and upload
lessons: **45 findings, 43 real, 2 false alarms.**

- **The 2 false alarms:** a page that only continues if the ID matches
  `preg_match('/^\d+$/', ...)` (digits only), then puts it in SQL. Taint rules
  do not understand "only continue if this check passes", so the digits-only
  check is not seen. A known limit of the technique.
- **Real findings outside the lessons they were built for:**
  - `ini_set('display_errors', 1)` switched on in a page that is otherwise
    the secure version of its lesson.
  - SQL injection through the `X-Forwarded-For` request header, which the
    browser can set freely, in the access-log query of the newer broken
    access control pages. That lesson is about access control, so this
    looks unintended.
  - Database errors printed with `or die(mysqli_error(...))` on most pages.

## Running totals

| | DVWA: SQL injection and upload lessons | DVWA: all pages, all rules | EduAdapt |
|---|---|---|---|
| Pages or places that should be flagged | 10 | | 10 |
| Flagged | 10 | | 10 |
| Findings | | 45 | |
| Real problems among them | | 43 | |
| False alarms now | 0 | 2 | 0 |
| False alarms found and fixed during development | 6 | | 3 |

**Caveats.** These samples are small and were chosen by the author, and DVWA
is built to be vulnerable, so these figures show the rules work as intended.
They are not an unbiased accuracy rate.
