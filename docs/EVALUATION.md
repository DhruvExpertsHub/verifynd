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

### #2 Cross-site scripting: `xss-request-in-page`, `xss-stored-value-in-page`

| DVWA page | Level | Expected | Result |
|---|---|---|---|
| Reflected XSS | low | flag | ✅ flagged |
| Reflected XSS | medium | flag | ✅ flagged: removing `<script>` first does not count as made safe |
| Reflected XSS | high | flag | ✅ flagged: a pattern that strips `script` does not count either |
| Reflected XSS | impossible | quiet | ✅ quiet (`htmlspecialchars`) |
| Stored XSS | low, medium, high | flag | ✅ flagged where the guestbook is printed: one shared function for all levels (`dvwaGuestbook()`), with name and message reported separately |
| Stored XSS | impossible | — | not scored: this level escapes the text *before saving* it, but the shared function still prints it raw, so the one finding above covers it |
| DOM XSS | all | — | not this rule: the bug is in JavaScript, not PHP (family #14) |

EduAdapt: no findings on any of the three versions scanned. Its PHP mostly
answers with JSON (8 places print database values; all send a JSON content
type, which a test run without that exception confirmed). Its 7 PHP files
that print HTML escape their output. Its XSS risk sits in the browser-side
JavaScript, which these rules do not cover (family #14 will).

**Changed because of this evaluation:**
- The first version found HTML strings with a text pattern that could not
  tell where a string starts and ends. On DVWA's
  `or die('<pre>' . mysqli_error(...))` lines it read code as a string: 15
  false alarms. Replaced with a check on one whole string at a time.
- `highlight_string()` (which escapes what it shows) was not yet listed as
  made safe; nor was `json_encode` with `JSON_HEX_TAG`, which was the one
  EduAdapt finding (`teacher_question_bank.php`, already safe). Both added.
- A page that picks a help document from a fixed list by the visitor's
  choice was flagged; fixed as for SQL injection (`taint_assume_safe_indexes`).
- Double reports removed: the visitor's text followed into a database query
  and back out (now left to the stored rule), long joined strings reported
  once per piece, and printed strings reported by two checks.
- The output of a command the server ran (`shell_exec`) was treated as the
  visitor's text: on the *impossible* command page, which only runs `ping`
  on a checked address, that was a false alarm. Now left to command
  injection (#7).
- An attempt to stop follow-on reports by "stamping" finished HTML (taint
  labels) was dropped: when finished HTML and fresh visitor text met in one
  string, it hid the fresh text, which made it miss DVWA's view-source bug
  below. Follow-ons are left to the report builder instead.
- After the "one whole string" change, an HTML string glued to the output
  of a function was missed (DVWA's `HTTP_HOST` line); fixed and kept as a
  test case.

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

### #5 Column and table names: `sqli-escaped-value-as-name` (+ family #1 change)

DVWA has no lesson that uses visitor input as a column or table name, and
no such code: quiet, as expected. EduAdapt has one name built from a
variable, `ORDER BY $order` in its review list, where `$order` is one of
two fixed strings chosen with `?:`: quiet on all three versions. The rule
is therefore checked mainly by its 17 test cases for now; outside projects
(step P4) will test it on real code.

Adding the `in_array()` / `array_key_exists()` check as cleaning to family
#1 changed nothing on DVWA or EduAdapt: the same 101 and 0 / 9 / 10
findings, line for line.

**Changed because of this evaluation:** the first version required two
SQL words in the string (`SELECT ... FROM`) and so missed `UPDATE $t SET`
and queries built in pieces (`$sql .= " ORDER BY $sort"`). It also flagged
`ORDER BY '$sort'`, which only sorts by a fixed text and cannot be
injected. All fixed and kept as test cases.

### #6 Include paths: `include-path-from-request`, `include-path-not-set-here`

DVWA's file inclusion lesson reads the visitor's value in one file
(`source/low.php` and so on) and runs `include($file)` in another
(`index.php`). One-file rules cannot follow that, so
`include-path-from-request` finds **nothing** on DVWA as it is. The audit
rule was added because of this, and it flags that `include($file)` line:
its only finding on all of DVWA. All four levels share the line, so it
cannot tell the vulnerable levels from the safe one.

To check the first rule on the lesson's own logic, each level was pasted
into a scratch copy of `index.php` where that file is loaded:

| File inclusion, joined into one file | Expected | Result |
|---|---|---|
| low | flag | ✅ flagged |
| medium | flag | ✅ flagged: removing `../` and `http://` is not enough |
| high | flag | ✅ flagged: `fnmatch("file*", ...)` still allows `file://` paths |
| impossible | quiet | ✅ quiet (`in_array` with a fixed list) |

EduAdapt: quiet on all three versions; none of its includes has a variable
in the path. All other findings are unchanged on both projects.

### #7 Running code: `shell-command-from-request`, `code-from-request`, `unserialize-from-request`

| DVWA page | Level | Expected | Result |
|---|---|---|---|
| Command injection | low | flag | ✅ flagged |
| Command injection | medium | flag | ✅ flagged: removing `&&` and `;` is not enough |
| Command injection | high | flag | ✅ flagged: a longer list of removed characters is not enough either |
| Command injection | impossible | quiet | ✅ quiet: all four parts of the address are checked as numbers |
| API, health check | high | flag | ✅ flagged: the address to ping comes from a JSON request body |

Each command injection level is reported twice, once for its Windows
command and once for its Linux command.

Outside those lessons, `code-from-request` flags two lines in DVWA's own
help page (`view_help.php`). It builds a file path from the address bar,
reads that file and runs it with `eval()`, so the visitor influences which
file is run as code.

`unserialize-from-request` finds nothing: neither project uses
`unserialize()`. It is checked by its 7 test cases only. EduAdapt: quiet on
all three versions.

**Changed because of this evaluation:**
- The first version treated the function name in
  `file_get_contents('php://input')` as something the visitor chose. That
  was a false alarm in 12 EduAdapt files and on 15 DVWA lines. The check now
  only looks at names held in a variable.
- The *impossible* ping page was flagged twice. A first fix let one checked
  piece clear the whole list and still did not work; the final one checks
  piece by piece, and flags a list where only some pieces were checked.

### #4b Data changed without a login check: `data-change-without-login-check`

**EduAdapt:** quiet on all three versions. To make sure that means "checks
found" and not "nothing noticed", every `$_SESSION` in a scratch copy was
renamed, which breaks every login check. The rule then flagged all 15 pages
that change data and need a login, and nothing else. It correctly left out
`login.php`, `register.php` and the shared helper file.

**DVWA:** 3 findings, all false alarms, and one known miss.

- *False alarms:* the low, medium and high upload lessons save a file with
  no check of their own. They are pieces loaded by a page that does check.
- *Miss:* `authbypass/change_user_details.php` lets any visitor change user
  details below the *impossible* level. It does call `dvwaCurrentUser()`,
  but only acts on it at that level. The rule sees a check and stops there.

**Changed because of this evaluation:**
- Pieces of a page that write to the database but never connect to it are
  now skipped (3 false alarms in DVWA's stored XSS lesson).
- `dvwaPageStartup(array('authenticated'))` now counts as a check (1 false
  alarm).
- In the scratch copy, `save_problem.php` was missed at first, because it
  calls `ea_admin_subjects()`, which has "admin" in its name but checks
  nothing. A name now needs a checking word too (`is`, `require`, `check`).

### #8a Request fields turned into variables: `extract-from-request`, `request-fields-to-variables`

EduAdapt: none present, none flagged.

### #8b Role chosen by the browser: `role-saved-from-request`, `role-trusted-from-cookie`

**EduAdapt:** quiet on all three versions. Its sign-up form does send a
hidden `role` field, but `register.php` only accepts `learner` or `teacher`.
To check the rule sees that code, it was broken on purpose in scratch copies:

| Change | Expected | Result |
|---|---|---|
| `register.php`: the list check removed | flag | ✅ flagged |
| `register.php`: `admin` added to the allowed list | flag | ✅ flagged |
| `login.php`: role taken from the form, not the database | flag | ✅ flagged |

**DVWA:** no findings, and one known miss. The API lesson (medium) lets a
user send `level` to make themselves an admin. The rule does not treat a
plain `level` as a role, and that code saves it in an object, not in a
database. The broken access control lesson (low) reads a role from a cookie
but only displays it, so the cookie rule is correctly quiet.

**Changed because of this evaluation:** the first version flagged
`register.php` as it is, because it did not understand
`in_array($raw, [...], true) ? $raw : 'learner'`. Fixed and kept as a test
case.

### #9 IDOR: `person-id-from-request`

| DVWA page | Level | Expected | Result |
|---|---|---|---|
| Broken access control | low | flag | ✅ flagged: compares the ID with a cookie, which the visitor can edit |
| Broken access control | medium | flag | ✅ flagged |
| Broken access control | high | quiet | ✅ quiet: compares with the session (its remaining weakness is of another kind) |
| Broken access control | impossible | quiet | ✅ quiet |

Low and medium are each reported twice: once where the page looks up whether
the user exists (counted as a follow-on) and once where it reads the profile.

**EduAdapt:** quiet on all three versions. To check that this means "checks
found", the ownership check was broken in scratch copies of 5 pages
(`save_tier_goal`, `get_learner_analytics`, `get_score`, `respond_session`,
`save_session`). All 5 were then flagged.

**Changed because of this evaluation:**
- Two DVWA lines that only write the ID to a log table were flagged. Log
  tables are now skipped.
- `save_tier_goal.php` was flagged although it checks properly. The cause is
  in the scanner: in code outside any function, it forgets that a variable
  was checked when that variable is next used in an assignment. This rule
  now recognises checks in a second way that works there.

The same problem was then found and fixed in seven earlier rules: see below.

### #10 Passwords: `weak-password-hash`, `plain-text-password`, `loose-secret-comparison`

**DVWA:** 22 findings.
- `weak-password-hash`: 17, all real. DVWA stores every password as `md5`,
  also on its *impossible* pages, so those are weak in this one respect.
- `loose-secret-comparison`: 5. Two are real: the API lesson compares a
  secret made only of digits. Three are false alarms on the JavaScript
  lesson, where the other side is a fixed word or hash that `==` cannot
  confuse; the rule cannot work that out.

**EduAdapt:** quiet on all three versions. It uses `password_hash()`,
`password_verify()` and `hash_equals()`. Broken on purpose in scratch copies:

| Change | Result |
|---|---|
| `register.php`: `password_hash()` replaced by `md5()` | ✅ flagged |
| `register.php`: password saved as typed | ✅ flagged |
| `login.php`: `password_verify()` replaced by `===` | ✅ flagged |
| `save_score.php`: `hash_equals()` replaced by `!=` | ✅ flagged |

### #12 File paths and web addresses: `file-path-from-request`, `web-address-from-request`

**DVWA:** 8 findings, no false alarms, none of them in a lesson. The pages
that show the source code (`view_source.php`, `view_source_all.php`) build a
file path from the address bar: 6 real findings. The other 2 are on the
`view_help.php` lines already reported by `code-from-request` (follow-ons).

**EduAdapt:** quiet; it never builds a file path or a web address from
visitor input. `web-address-from-request` finds nothing in either project,
so it is checked by its 11 test cases only.

### #11 Errors shown to visitors: `db-error-shown-to-visitor`, `exception-message-shown-to-visitor`, `display-errors-enabled`, `phpinfo-left-in-code`

EduAdapt before its error-handling fixes: 9 findings, all real leaks of
database error text to the browser (8 confirmed; 1 was already limited to the
developer's own machine by a condition the rule cannot evaluate). After the
fixes: 0.

**Changed because of this evaluation:** the first version only caught errors
printed in one step. Real code mostly stored the message in a variable first,
so the two error rules were rewritten as taint rules.

### Visitor input read with `filter_input()` (22 Dec 2026)

Neither DVWA nor EduAdapt uses `filter_input()`, so this gap was found by
reading the rules, not by a scan. Running the 16 new test cases against the
rules as they were gave 8 misses (3 SQL in a query, 1 in `prepare()`, 3 XSS,
1 `extract()`) and 2 false alarms (a number filter before an `include`, and
an HTML-encoding filter before `echo`). All pass now, and every finding on
both projects is unchanged.

### Checks forgotten outside functions (25 Dec 2026)

Work on #9 showed that the scanner forgets a check such as `in_array()` when
the code is not inside a function and the checked variable is next used in an
assignment (`$res = mysqli_query(...)`). The rules then flagged correct code.
Every earlier test of these checks was inside a function, so it went
unnoticed. Neither DVWA nor EduAdapt showed it.

27 new test cases without functions gave 15 false alarms and no misses, in
seven rules: `sqli-request-in-query`, `sqli-request-pasted-into-prepare`,
`sqli-escaped-value-as-name`, `include-path-from-request`,
`shell-command-from-request`, `code-from-request` and
`role-saved-from-request`. The rules now recognise each check in a second way
that works everywhere, and all cases pass.

To make sure the extra leniency hides nothing, every finding was compared
before and after, on DVWA, on three versions of EduAdapt and on all the
copies broken on purpose for #4b, #6, #8b and #9: no finding was lost.

This also fixed the known false alarm where `$_GET['sort']` is checked and
then read again.

## All rules on all of DVWA (21 Dec 2026)

All 15 rules on every DVWA page: **101 findings: 93 real, 6 false alarms,
2 follow-ons** (a real problem reported a second time where an
already-reported block of HTML is printed again).

Since then:

| Date | Rules added | Findings | Real | False alarms | Follow-ons |
|---|---|---|---|---|---|
| 22 Dec | #5 column and table names (1 rule) | 101 | 93 | 6 | 2 |
| 22 Dec | #6 include paths (2 rules) | 102 | 94 | 6 | 2 |
| 25 Dec | #7 running code (3 rules) | 111 | 103 | 6 | 2 |
| 25 Dec | #4b missing login check (1 rule) | 114 | 103 | 9 | 2 |
| 25 Dec | #8b role from the browser (2 rules) | 114 | 103 | 9 | 2 |
| 25 Dec | #9 IDOR (1 rule) | 118 | 105 | 9 | 4 |
| 25 Dec | #10 passwords (3 rules) and #12 file paths (2 rules) | 148 | 130 | 12 | 6 |

**Correction:** the 20 Dec entry below said 45 findings for the 13 older
rules. A re-run of the same 13 rule files on the same DVWA version gives
47 (46 lines: the upload rule reports one line twice, once per comparison),
still with the same 2 false alarms. The earlier count was 2 short.

XSS (54 findings: 48 real, 4 false alarms, 2 follow-ons):

- **The 4 false alarms:** three print database columns that can only hold a
  number or a date (an ID, a login count, timestamps); the rule cannot know
  a column's type, and the message says `(int)` is enough for such
  columns. The fourth is the same digits-only check described below.
- **Real findings outside the XSS lessons:**
  - DVWA's own "view source" page, linked from every lesson, prints the
    `id` and `security` values from the address bar unescaped in three
    places, one inside a button's `onclick` code. When the `id` is not a
    known lesson the page carries on anyway, so this is a working
    reflected XSS. It is not one of DVWA's lessons.
  - The API lesson pages put the page's own address into JavaScript code
    unescaped (3 places), and four forms use `$_SERVER['PHP_SELF']` as
    their `action`.
  - Request headers the browser controls (`User-Agent`, `Referer`, `Host`,
    `X-Forwarded-For`) printed on a file-inclusion page.
  - The CAPTCHA pages put the new password back into hidden form fields
    unescaped; the CSRF "test credentials" page prints the username.
  - The broken access control pages print a role taken from a cookie and,
    in the access log, the IP address taken from `X-Forwarded-For` (the
    same header behind the SQL injection noted below).
  - The auth-bypass lesson's user-data endpoint prints JSON without a JSON
    content type, so a name containing HTML would run if the address is
    opened directly.
  - Several *impossible* (secure) pages print database values such as
    names and avatars without escaping. Low risk in DVWA, where those
    values come from its setup, but the same code is risky where visitors
    can set them.

DVWA asks people not to report bugs in its code (it is vulnerable on
purpose), so these are recorded here only.

### Earlier run: 13 rules (20 Dec 2026)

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

| | DVWA: SQL injection, upload, XSS, file inclusion, command injection, API, auth bypass and broken access control lessons | DVWA: all pages, all rules | EduAdapt |
|---|---|---|---|
| Pages or places that should be flagged | 23 | | 10 |
| Flagged | 21 | | 10 |
| Findings | | 148 | |
| Real problems among them | | 130 | |
| Follow-ons (a real problem reported again) | | 6 | |
| False alarms now | 3 | 12 | 0 |
| False alarms found and fixed during development | 47 | | 18 |

**Caveats.** These samples are small and were chosen by the author, and DVWA
is built to be vulnerable, so these figures show the rules work as intended.
They are not an unbiased accuracy rate.
