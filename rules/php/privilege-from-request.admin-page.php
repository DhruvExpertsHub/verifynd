<?php
// An admin page: admins are allowed to set someone's role.
session_start();
require 'db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit; }
$role = $_POST['role'];
$stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
// ok: role-saved-from-request
$stmt->bind_param('si', $role, $_POST['id']);
