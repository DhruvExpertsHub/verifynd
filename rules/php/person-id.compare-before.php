<?php
session_start();
require 'db.php';
$id = (int) $_GET['user_id'];
if ($id !== (int) $_SESSION['user_id']) { http_response_code(403); exit; }
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
// ok: person-id-from-request
$stmt->bind_param('i', $id);
