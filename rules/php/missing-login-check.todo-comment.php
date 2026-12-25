<?php
require_once 'db.php';
// TODO: check $_SESSION['role'] here
# require 'auth.php';
$id = (int) $_POST['id'];
// ruleid: data-change-without-login-check
$sql = "UPDATE users SET role = 'admin' WHERE id = $id";
mysqli_query($conn, $sql);
// Reported once per file, at the first change.
// ok: data-change-without-login-check
mysqli_query($conn, "DELETE FROM requests WHERE user_id = $id");
