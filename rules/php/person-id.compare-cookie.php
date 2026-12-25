<?php
// Comparing with a cookie proves nothing: the visitor can edit it.
require 'db.php';
$id = (int) $_GET['user_id'];
if ($id == (int) $_COOKIE['user_id']) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    // ruleid: person-id-from-request
    $stmt->bind_param('i', $id);
}
