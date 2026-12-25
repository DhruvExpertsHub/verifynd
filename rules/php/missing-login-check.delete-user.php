<?php
require 'db.php';
// ruleid: data-change-without-login-check
mysqli_query($conn, "DELETE FROM users WHERE id=" . intval($_GET['id']));
header('Location: users.php');
exit;
