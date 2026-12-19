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

### #1 SQL injection: `sqli-request-in-query`, `sqli-request-pasted-into-prepare`

| DVWA page | Level | Expected | Result |
|---|---|---|---|
| SQL injection | low | flag | ✅ flagged (MySQL and SQLite code paths) |
| SQL injection | medium | flag | ❌ missed: escaping used on an unquoted number (planned rule 1b) |
| SQL injection | high | flag | ❌ missed: the value is stored in the session on another page; one-file rules cannot follow it |
| SQL injection | impossible | quiet | ✅ quiet |
| Blind SQL injection | low | flag | ✅ flagged |
| Blind SQL injection | medium | flag | ✅ flagged on the SQLite path; the MySQL path is the same miss as above |
| Blind SQL injection | high | flag | ✅ flagged (value from a cookie) |
| Blind SQL injection | impossible | quiet | ✅ quiet |

EduAdapt: no findings on the current code (50 PHP files, heavy mysqli use).
On the version before its "month filter" fix, the prepare rule flagged the one
place where a value was pasted into `prepare()`: the issue that fix addressed.

**Changed because of this evaluation:** the first version flagged the
recommended fix for column names (picking the column from a fixed list with
the visitor's input as the key). Fixed with Opengrep's
`taint_assume_safe_indexes` option, and kept as a test case.

### #3 File upload: `upload-keeps-visitor-filename`, `upload-trusts-browser-type`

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

## Running totals

| | DVWA | EduAdapt |
|---|---|---|
| Pages or places that should be flagged | 10 | 10 |
| Flagged | 8 | 10 |
| False alarms (after fixes) | 0 | 0 |
| False alarms found and fixed during development | 1 | 3 |

**Caveats.** These samples are small and were chosen by the author, and DVWA
is built to be vulnerable, so these figures show the rules work as intended.
They are not an unbiased accuracy rate.
