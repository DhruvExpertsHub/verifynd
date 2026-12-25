<?php
// Only functions: the page that calls them does the checking.
function delete_user(mysqli $conn, int $id): void {
    // ok: data-change-without-login-check
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
