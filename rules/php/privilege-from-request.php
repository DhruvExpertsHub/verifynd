<?php
// Test cases for rules/php/privilege-from-request.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- extract-from-request ----------

// ruleid: extract-from-request
extract($_POST);

// ruleid: extract-from-request
extract($_GET, EXTR_SKIP);

// ruleid: extract-from-request
extract($_REQUEST);

// Safe: extract() on the app's own array, not on visitor input.
$config = ['site_name' => 'EduAdapt', 'max_tries' => 3];
// ok: extract-from-request
extract($config);

// Safe: reading fields one by one.
// ok: extract-from-request
$email = $_POST['email'] ?? '';

// ---------- request-fields-to-variables ----------

foreach ($_POST as $key => $value) {
    // ruleid: request-fields-to-variables
    $$key = $value;
}

foreach ($_GET as $name => $val) {
    // ruleid: request-fields-to-variables
    ${$name} = trim($val);
}

// Safe: copying into a normal array.
$clean = [];
foreach ($_POST as $key => $value) {
    // ok: request-fields-to-variables
    $clean[$key] = trim($value);
}

// Safe: variable variables from the app's own list.
foreach ($defaults as $key => $value) {
    // ok: request-fields-to-variables
    $$key = $value;
}

// ruleid: extract-from-request
extract(filter_input_array(INPUT_POST));

// ---------- role-saved-from-request ----------
function login_role() {
    // ruleid: role-saved-from-request
    $_SESSION['role'] = $_POST['role'];
}
function login_other_field() {
    // ruleid: role-saved-from-request
    $_SESSION['user_type'] = $_POST['login_as'];
}
function register_bound($conn) {
    $role = trim($_POST['role'] ?? 'student');
    $stmt = $conn->prepare("INSERT INTO users (name, role) VALUES (?, ?)");
    // ruleid: role-saved-from-request
    $stmt->bind_param('ss', $_POST['name'], $role);
}
function register_json($pdo) {
    $in = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare('INSERT INTO users (name, is_admin) VALUES (?, ?)');
    // ruleid: role-saved-from-request
    $stmt->execute([$in['name'], $in['is_admin']]);
}
function register_json_object($pdo) {
    $in = json_decode(file_get_contents('php://input'));
    // ruleid: role-saved-from-request
    $pdo->prepare('INSERT INTO users (name, role) VALUES (?, ?)')->execute([$in->name, $in->role]);
}
function number_does_not_help($conn) {
    $role_id = (int) $_POST['role_id'];
    $stmt = $conn->prepare("UPDATE users SET role_id = ? WHERE id = ?");
    // ruleid: role-saved-from-request
    $stmt->bind_param('ii', $role_id, $id);
}
function pasted_in($conn) {
    $type = $_POST['user_type'];
    // ruleid: role-saved-from-request
    $sql = "INSERT INTO users (name, user_type) VALUES ('x', '$type')";
}
function glued_on($conn) {
    // ruleid: role-saved-from-request
    $sql = "UPDATE users SET role = '" . $_POST['role'] . "' WHERE id = 1";
}
function list_with_admin($conn) {
    $role = $_POST['role'];
    if (!in_array($role, ['student', 'teacher', 'admin'], true)) { exit; }
    $stmt = $conn->prepare("INSERT INTO users (role) VALUES (?)");
    // ruleid: role-saved-from-request
    $stmt->bind_param('s', $role);
}
function if_prepared($conn) {
    $role = $_POST['role'];
    if ($stmt = mysqli_prepare($conn, "INSERT INTO users (role) VALUES (?)")) {
        // ruleid: role-saved-from-request
        mysqli_stmt_bind_param($stmt, 's', $role);
    }
}
function harmless_list($conn) {
    $raw = $_POST['role'] ?? '';
    $role = in_array($raw, ['learner', 'teacher'], true) ? $raw : 'learner';
    $stmt = $conn->prepare("INSERT INTO users (role) VALUES (?)");
    // ok: role-saved-from-request
    $stmt->bind_param('s', $role);
}
function put_right_when_wrong($conn) {
    $role = $_POST['role'];
    if ($role !== 'student' && $role !== 'teacher') { $role = 'student'; }
    $stmt = $conn->prepare("INSERT INTO users (role) VALUES (?)");
    // ok: role-saved-from-request
    $stmt->bind_param('s', $role);
}
function chosen_by_code($conn) {
    $role = ($_POST['role'] ?? '') === 'teacher' ? 'teacher' : 'student';
    $stmt = $conn->prepare("INSERT INTO users (role) VALUES (?)");
    // ok: role-saved-from-request
    $stmt->bind_param('s', $role);
}
function from_database($user) {
    // ok: role-saved-from-request
    $_SESSION['role'] = $user['role'];
}
function other_fields($conn) {
    // ok: role-saved-from-request
    $_SESSION['name'] = $_POST['name'];
    $level = $_POST['level'];
    $stmt = $conn->prepare("INSERT INTO questions (text, level) VALUES (?, ?)");
    // ok: role-saved-from-request
    $stmt->bind_param('si', $_POST['text'], $level);
}
function only_searching($conn) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE role = ?");
    // ok: role-saved-from-request
    $stmt->bind_param('s', $_GET['role']);
}

// ---------- role-trusted-from-cookie ----------
function cookie_compare() {
    // ruleid: role-trusted-from-cookie
    if ($_COOKIE['role'] === 'admin') { show_admin_menu(); }
}
function cookie_variable() {
    $admin = $_COOKIE['is_admin'] ?? 0;
    // ruleid: role-trusted-from-cookie
    if ($admin == 1) { show_admin_menu(); }
}
function cookie_list() {
    // ruleid: role-trusted-from-cookie
    if (!in_array($_COOKIE['user_role'], ['admin', 'teacher'], true)) { exit; }
}
function session_compare($role) {
    // ok: role-trusted-from-cookie
    if ($role === 'admin') { show_admin_menu(); }
    // ok: role-trusted-from-cookie
    if ($_COOKIE['theme'] === 'dark') { dark(); }
    // ok: role-trusted-from-cookie
    if (!isset($_COOKIE['user_role'])) { setcookie('user_role', 'guest'); }
}
