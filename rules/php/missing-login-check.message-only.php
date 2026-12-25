<?php
session_start();
include 'config.php';
$title = $_POST['title'];
// ruleid: data-change-without-login-check
$stmt = $conn->prepare("INSERT INTO quiz (title) VALUES (?)");
$stmt->bind_param('s', $title);
$stmt->execute();
$_SESSION['message'] = 'Saved!';
