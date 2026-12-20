<?php
// Test cases for rules/php/sql-injection-escaping.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- sqli-escaped-value-unquoted ----------

// Escaped, then used as a number with no quotes: "1 OR 1=1" gets through.
$id = mysqli_real_escape_string($conn, $_POST['id']);
// ruleid: sqli-escaped-value-unquoted
$q = "SELECT name FROM users WHERE user_id = $id;";
mysqli_query($conn, $q);

// Same, joined in with a dot.
$id = $conn->real_escape_string($_GET['id']);
// ruleid: sqli-escaped-value-unquoted
mysqli_query($conn, "DELETE FROM quiz WHERE id=" . $id);

// Inside braces, with LIMIT after.
$cat = addslashes($_GET['cat']);
// ruleid: sqli-escaped-value-unquoted
$q = "SELECT * FROM posts WHERE category_id = {$cat} LIMIT 10";

// In an IN (...) list.
$ids = mysqli_real_escape_string($conn, $_POST['ids']);
// ruleid: sqli-escaped-value-unquoted
$q = "UPDATE t SET done = 1 WHERE id IN (" . $ids . ")";

// Safe: escaped and inside quotes (the way escaping is meant to be used).
$name = mysqli_real_escape_string($conn, $_POST['name']);
// ok: sqli-escaped-value-unquoted
$q = "SELECT * FROM users WHERE name = '$name'";

// Safe: same, joined in with dots.
// ok: sqli-escaped-value-unquoted
$q = "SELECT * FROM users WHERE name = '" . $name . "'";

// Safe: turned into a number after escaping.
$id = (int) mysqli_real_escape_string($conn, $_GET['id']);
// ok: sqli-escaped-value-unquoted
$q = "SELECT * FROM t WHERE id = $id";

// Safe: an unquoted value that was never escaped and is not from the visitor.
$limit = 20;
// ok: sqli-escaped-value-unquoted
$q = "SELECT * FROM t WHERE active = 1 LIMIT $limit";

// Not confused by code between two different strings on later lines.
$pass = mysqli_real_escape_string($conn, $_POST['password']);
$pass = md5($pass);
if ($failed > 3) {
    // ok: sqli-escaped-value-unquoted
    echo "<p>Too many attempts.</p>";
    $html .= "<pre>Try again in $wait minutes.</pre>";
}

// Known gap: SQL written across several lines with the value inside.
$id = mysqli_real_escape_string($conn, $_GET['id']);
$q = "SELECT name
        FROM users
// todoruleid: sqli-escaped-value-unquoted
       WHERE user_id = $id";
