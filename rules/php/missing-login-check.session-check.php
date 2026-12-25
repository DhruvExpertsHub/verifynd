<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }
// ok: data-change-without-login-check
mysqli_query($conn, "DELETE FROM notes WHERE id=" . intval($_GET['id']));
