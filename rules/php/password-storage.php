<?php
// Test cases for rules/php/password-storage.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- weak-password-hash ----------
function weak($conn) {
    // ruleid: weak-password-hash
    $p = md5($_POST['password']);
    // ruleid: weak-password-hash
    $p = sha1($salt . $user_pass);
    // ruleid: weak-password-hash
    $p = hash('sha256', $pwd);
    // ruleid: weak-password-hash
    $p = base64_encode($newPassword);
    // ruleid: weak-password-hash
    $sql = "SELECT * FROM users WHERE name = ? AND password = MD5('$password')";
    // ruleid: weak-password-hash
    $sql = "INSERT INTO users (name, password) VALUES (?, SHA1(?))";
}
function not_passwords($conn) {
    // ok: weak-password-hash
    $key = md5($cache_key . $page);
    // ok: weak-password-hash
    $etag = md5($passage . $compass);
    // ok: weak-password-hash
    $sum = hash('sha256', $file_text);
    // ok: weak-password-hash
    $sql = "SELECT MD5(email) FROM users WHERE id = ?";
}
function strong() {
    // ok: weak-password-hash
    $h = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // ok: weak-password-hash
    $h = password_hash(base64_encode(hash('sha256', $password, true)), PASSWORD_DEFAULT);
}

// ---------- plain-text-password ----------
function register_plain($conn) {
    $pass = trim($_POST['password']);
    $stmt = $conn->prepare("INSERT INTO users (name, password) VALUES (?, ?)");
    // ruleid: plain-text-password
    $stmt->bind_param('ss', $_POST['name'], $pass);
}
function register_plain_pdo($pdo) {
    $in = json_decode(file_get_contents('php://input'), true);
    // ruleid: plain-text-password
    $pdo->prepare('INSERT INTO users (name, pwd) VALUES (?, ?)')->execute([$in['name'], $in['pwd']]);
}
function login_plain($conn) {
    $u = $_POST['user'];
    $p = $_POST['pass'];
    // ruleid: plain-text-password
    $sql = "SELECT * FROM users WHERE name = '$u' AND pass = '$p'";
}
function login_compare($row) {
    // ruleid: plain-text-password
    if ($_POST['password'] === $row['password']) { login(); }
}
function register_hashed($conn) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, password) VALUES (?, ?)");
    // ok: plain-text-password
    $stmt->bind_param('ss', $_POST['name'], $hash);
}
function register_own_function($conn) {
    $p = hashPassword($_POST['password']);
    $stmt = $conn->prepare("INSERT INTO users (password) VALUES (?)");
    // ok: plain-text-password
    $stmt->bind_param('s', $p);
}
function typed_twice() {
    // ok: plain-text-password
    if ($_POST['password'] !== $_POST['confirm_password']) { exit; }
    $data = json_decode(file_get_contents('php://input'), true);
    // ok: plain-text-password
    if ($data['password'] !== $data['confirm_password']) { exit; }
}
function login_verify($row) {
    // ok: plain-text-password
    if (password_verify($_POST['password'], $row['password'])) { login(); }
}

// ---------- loose-secret-comparison ----------
function loose($row) {
    // ruleid: loose-secret-comparison
    if ($_GET['token'] == $row['reset_token']) { reset_it(); }
    // ruleid: loose-secret-comparison
    if ($_SESSION['csrf_token'] != $_POST['csrf']) { exit; }
    // ruleid: loose-secret-comparison
    if (md5($text) == $given) { accept(); }
    // ruleid: loose-secret-comparison
    if ($user->otp == $_POST['code']) { accept(); }
}
function strict($row) {
    // ok: loose-secret-comparison
    if ($_GET['token'] === $row['reset_token']) { reset_it(); }
    // ok: loose-secret-comparison
    if (hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) { go(); }
    // ok: loose-secret-comparison
    if ($token == '' || $token == null) { exit; }
    // ok: loose-secret-comparison
    if ($token_type == $wanted || strlen($token) == $size) { go(); }
    // ok: loose-secret-comparison
    if ($password == $confirm) { go(); }
}
