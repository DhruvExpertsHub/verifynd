<?php
// Test cases for rules/php/sql-injection.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- sqli-request-in-query ----------

// The classic tutorial login.
$u = $_POST['username'];
$p = $_POST['password'];
$sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
// ruleid: sqli-request-in-query
$res = mysqli_query($conn, $sql);

// Pasted straight in, number with no quotes.
// ruleid: sqli-request-in-query
mysqli_query($conn, "DELETE FROM quiz WHERE id=" . $_GET['id']);

// Object style, value from a cookie.
$theme = $_COOKIE['theme'];
// ruleid: sqli-request-in-query
$conn->query("UPDATE prefs SET theme='" . $theme . "' WHERE uid=1");

// Through a helper array and string building.
$filters = ['subject' => $_GET['subject']];
$where = "subject = '" . $filters['subject'] . "'";
// ruleid: sqli-request-in-query
$result = $mysqli->query("SELECT * FROM questions WHERE " . $where);

// multi_query is even worse: several statements at once.
// ruleid: sqli-request-in-query
mysqli_multi_query($conn, "INSERT INTO log (msg) VALUES ('" . $_POST['msg'] . "')");

// Safe: prepared statement, value passed separately.
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $_POST['username']);
// ok: sqli-request-in-query
mysqli_stmt_execute($stmt);

// Safe: cast to a number first.
$id = (int) $_GET['id'];
// ok: sqli-request-in-query
mysqli_query($conn, "DELETE FROM quiz WHERE id=$id");

// Safe: intval().
// ok: sqli-request-in-query
mysqli_query($conn, "SELECT * FROM t WHERE id=" . intval($_GET['id']));

// Safe: escaped and inside quotes.
$name = mysqli_real_escape_string($conn, $_POST['name']);
// ok: sqli-request-in-query
mysqli_query($conn, "SELECT * FROM t WHERE name='$name'");

// Safe: nothing from the visitor.
// ok: sqli-request-in-query
mysqli_query($conn, "SELECT COUNT(*) FROM users");

// Not this rule's job: a hash is safe to paste (weak hashing is rule #10).
$h = md5($_POST['password']);
// ok: sqli-request-in-query
mysqli_query($conn, "SELECT id FROM users WHERE pw='$h'");

// ---------- sqli-request-pasted-into-prepare ----------

$name = $_POST['name'];
// ruleid: sqli-request-pasted-into-prepare
$stmt = $conn->prepare("SELECT * FROM t WHERE name = '$name'");

// ruleid: sqli-request-pasted-into-prepare
$stmt = mysqli_prepare($conn, "SELECT * FROM results ORDER BY " . $_GET['sort']);

// Safe: placeholder.
// ok: sqli-request-pasted-into-prepare
$stmt = $conn->prepare("SELECT * FROM t WHERE name = ?");

// Safe: column picked from a fixed list (the recommended fix for ORDER BY).
$cols = ['date' => 'created_at', 'score' => 'score'];
$col = $cols[$_GET['sort'] ?? 'date'] ?? 'created_at';
// ok: sqli-request-pasted-into-prepare
$stmt = $conn->prepare("SELECT * FROM results ORDER BY $col");

// ---------- Column and table names (family #5) ----------
// A checked list before use counts as safe (in_array / array_key_exists).
function names_raw_sort($conn) {
    // ruleid: sqli-request-in-query
    $res = mysqli_query($conn, "SELECT * FROM results ORDER BY " . $_GET['sort']);
}
function names_guard_sort($conn) {
    $sort = $_GET['sort'];
    if (!in_array($sort, ['date', 'score'], true)) { exit; }
    // ok: sqli-request-in-query
    $res = mysqli_query($conn, "SELECT * FROM results ORDER BY $sort");
}
function names_guard_key($conn) {
    $cols = ['date' => 'created_at', 'score' => 'score'];
    $sort = $_GET['sort'];
    if (!array_key_exists($sort, $cols)) { die('bad'); }
    // ok: sqli-request-in-query
    $res = mysqli_query($conn, "SELECT * FROM results ORDER BY " . $sort);
}
function names_guard_direct_reuse($conn) {
    if (!in_array($_GET['sort'], ['date', 'score'], true)) { exit; }
    // Known false alarm: each new read of $_GET counts as fresh visitor text.
    // todook: sqli-request-in-query
    $res = mysqli_query($conn, "SELECT * FROM results ORDER BY " . $_GET['sort']);
}
function names_lookup_sort($conn) {
    $cols = ['date' => 'created_at', 'score' => 'score'];
    $col = $cols[$_GET['sort']] ?? 'created_at';
    // ok: sqli-request-in-query
    $res = mysqli_query($conn, "SELECT * FROM results ORDER BY $col");
}
function names_match_sort($conn) {
    $col = match ($_GET['sort'] ?? '') {
        'score' => 'score',
        default => 'created_at',
    };
    // ok: sqli-request-in-query
    $res = mysqli_query($conn, "SELECT * FROM results ORDER BY $col");
}
function names_guard_prepare($conn) {
    $dir = $_GET['dir'];
    if (!in_array($dir, ['ASC', 'DESC'], true)) { $dir = 'ASC'; }
    // ok: sqli-request-pasted-into-prepare
    $stmt = $conn->prepare("SELECT * FROM results WHERE user_id = ? ORDER BY score $dir");
}

// ---------- Visitor input read with filter_input() ----------
function fi_plain($conn) {
    $name = filter_input(INPUT_POST, 'name');
    // ruleid: sqli-request-in-query
    mysqli_query($conn, "SELECT * FROM users WHERE name = '$name'");
}
function fi_array($conn) {
    $in = filter_input_array(INPUT_POST);
    // ruleid: sqli-request-in-query
    mysqli_query($conn, "SELECT * FROM users WHERE name = '" . $in['name'] . "'");
}
function fi_header($conn) {
    $ua = filter_input(INPUT_SERVER, 'HTTP_USER_AGENT');
    // ruleid: sqli-request-pasted-into-prepare
    $stmt = $conn->prepare("INSERT INTO log (agent) VALUES ('$ua')");
}
function fi_email_is_not_enough($conn) {
    // An email address may contain a single quote: o'neil@example.com
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    // ruleid: sqli-request-in-query
    mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
}
function fi_number($conn) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    // ok: sqli-request-in-query
    mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
}
function fi_number_options($conn) {
    $n = filter_input(INPUT_GET, 'n', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    // ok: sqli-request-pasted-into-prepare
    $stmt = $conn->prepare("SELECT * FROM results LIMIT $n");
}
function fi_server_own($conn) {
    $host = filter_input(INPUT_SERVER, 'SERVER_NAME');
    // ok: sqli-request-in-query
    mysqli_query($conn, "SELECT * FROM sites WHERE host = '$host'");
}
function fi_bound($conn) {
    $name = filter_input(INPUT_POST, 'name');
    // ok: sqli-request-pasted-into-prepare
    $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
    $stmt->bind_param('s', $name);
}
