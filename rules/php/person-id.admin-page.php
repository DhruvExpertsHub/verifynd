<?php
session_start();
require 'db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit; }
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
// ok: person-id-from-request
$stmt->bind_param('i', $_GET['user_id']);
