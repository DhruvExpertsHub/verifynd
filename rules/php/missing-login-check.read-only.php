<?php
require 'db.php';
$q = $_GET['q'];
// ok: data-change-without-login-check
$stmt = $conn->prepare("SELECT title FROM posts WHERE title LIKE ?");
echo "Delete from your list, or update your settings.";
