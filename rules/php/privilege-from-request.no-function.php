<?php
// The same checks in a page whose code is not inside any function, which is
// how many student pages are written. See docs/EVALUATION.md.
require 'db.php';
$raw = $_POST['role'];
// ruleid: role-saved-from-request
$_SESSION['role'] = $raw;

$role = $_POST['role'];
if (!in_array($role, ['student', 'teacher'], true)) { exit; }
// ok: role-saved-from-request
$_SESSION['role'] = $role;
// ok: role-saved-from-request
$sql = "INSERT INTO users (role) VALUES ('$role')";

$type = $_POST['user_type'];
if ($type !== 'student' && $type !== 'teacher') { $type = 'student'; }
// ok: role-saved-from-request
$_SESSION['user_type'] = $type;

$wide = $_POST['role'];
if (!in_array($wide, ['student', 'admin'], true)) { exit; }
// ruleid: role-saved-from-request
$_SESSION['role'] = $wide;
