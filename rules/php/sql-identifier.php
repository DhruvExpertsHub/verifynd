<?php
// Test cases for rules/php/sql-identifier.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.
function a($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY $sort";
}
function b($conn) {
    $sort = $conn->real_escape_string($_GET['sort']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY " . $sort . " LIMIT 10";
}
function c($conn) {
    $t = addslashes($_POST['table']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "SELECT * FROM `{$t}` WHERE id = 1";
}
function d($conn) {
    $dir = mysqli_real_escape_string($conn, $_GET['dir']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY score " . $dir;
}
function e($conn) {
    $name = mysqli_real_escape_string($conn, $_GET['name']);
    $col = 'score';
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results WHERE name = '$name' ORDER BY $col";
}
function f($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    if (!in_array($sort, ['date', 'score'], true)) { exit; }
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY $sort";
}
function g($conn) {
    $name = mysqli_real_escape_string($conn, $_GET['name']);
    // ok: sqli-escaped-value-as-name
    echo "Message from $name";
}
function h($conn) {
    $lim = mysqli_real_escape_string($conn, $_GET['n']);
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY score LIMIT " . $lim;
}
function i($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    $sql = "SELECT s.id, s.name
              FROM scores s
             # ruleid: sqli-escaped-value-as-name
             ORDER BY $sort";
}
function j($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY `" . $sort . "` DESC";
}
function k($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY '$sort'";
}
function l($conn) {
    $t = mysqli_real_escape_string($conn, $_POST['table']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "INSERT INTO $t (a, b) VALUES (1, 2)";
}
function m($conn) {
    $t = mysqli_real_escape_string($conn, $_POST['table']);
    // ruleid: sqli-escaped-value-as-name
    $sql = "UPDATE {$t} SET a = 1 WHERE id = 2";
}
function n($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    $sql = "SELECT * FROM results";
    // ruleid: sqli-escaped-value-as-name
    $sql .= " ORDER BY $sort";
}
function o($conn) {
    $cols = ['date' => 'created_at', 'score' => 'score'];
    $key = mysqli_real_escape_string($conn, $_GET['sort']);
    $col = $cols[$key] ?? 'created_at';
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY $col";
}
function p($conn) {
    $sort = mysqli_real_escape_string($conn, $_GET['sort']);
    $col = match ($sort) { 'score' => 'score', default => 'created_at' };
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results ORDER BY $col";
}
function q($conn) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // ok: sqli-escaped-value-as-name
    $sql = "SELECT * FROM results WHERE id = '$id' ORDER BY score";
}
