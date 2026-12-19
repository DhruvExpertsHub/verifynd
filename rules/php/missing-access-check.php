<?php
// Test cases for rules/php/missing-access-check.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- redirect-without-exit ----------

// The classic login guard with the exit forgotten: the admin page below
// is still built and sent to anyone who ignores the redirect.
session_start();
if (!isset($_SESSION['user_id'])) {
    // ruleid: redirect-without-exit
    header("Location: login.php");
}
echo "Admin panel: all users and their emails";

// Role check, single-quoted, with a space before the colon.
if ($_SESSION['role'] !== 'admin') {
    // ruleid: redirect-without-exit
    header('Location : ../index.php');
}

// One-line if without braces.
// ruleid: redirect-without-exit
if (empty($_SESSION['user_id'])) header("Location: login.php");

// Redirect built from a variable.
if (!$allowed) {
    // ruleid: redirect-without-exit
    header("Location: " . $base . "/login.php");
}

// In the else branch.
if ($ok) {
    show_page();
} else {
    // ruleid: redirect-without-exit
    header("Location: error.php");
}

// Safe: exit straight after.
if (!isset($_SESSION['user_id'])) {
    // ok: redirect-without-exit
    header("Location: login.php");
    exit;
}

// Safe: exit() and die() count too.
if ($_SESSION['role'] !== 'teacher') {
    // ok: redirect-without-exit
    header("Location: dashboard.php");
    exit();
}
if (!$ok) {
    // ok: redirect-without-exit
    header("Location: login.php?error=1");
    die();
}

// Safe: exit later in the same branch.
if (!isset($_SESSION['user_id'])) {
    // ok: redirect-without-exit
    header("Location: login.php");
    $_SESSION['flash'] = "Please log in first.";
    exit;
}

// Safe: one exit after the whole if/else (EduAdapt's login.php does this).
if ($user['role'] === 'teacher') {
    // ok: redirect-without-exit
    header("Location: teacher_dashboard.php");
} else {
    // ok: redirect-without-exit
    header("Location: dashboard.php");
}
exit();

// Safe: the same, nested inside an outer if (EduAdapt's exact shape).
if ($user && password_verify($password, $user['password'])) {
    if ($user['role'] === 'teacher') {
        // ok: redirect-without-exit
        header("Location: teacher_dashboard.php");
    } else {
        // ok: redirect-without-exit
        header("Location: dashboard.php");
    }
    exit();
}

// Unsafe: nested, and the exit is missing.
if ($logged_in) {
    if (!$is_admin) {
        // ruleid: redirect-without-exit
        header("Location: dashboard.php");
    }
    echo "Admin settings";
}

// Safe: not a redirect at all.
if ($json) {
    // ok: redirect-without-exit
    header("Content-Type: application/json");
}

// Not flagged: a redirect as the last line of a script, e.g. logout.php,
// has nothing after it to leak.
session_destroy();
// ok: redirect-without-exit
header("Location: login.html");
