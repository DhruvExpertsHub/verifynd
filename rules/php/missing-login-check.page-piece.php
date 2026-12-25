<?php
// Loaded by another page, which connects to the database first.
if (isset($_POST['send'])) {
    // ok: data-change-without-login-check
    $sql = "INSERT INTO guestbook (comment) VALUES ('hi')";
    mysqli_query($conn, $sql);
}
