<?php
// "Is a teacher" does not say "is this student's teacher".
session_start();
require 'db.php';
if ($_SESSION['role'] !== 'teacher') { exit; }
$user_id = (int) $_SESSION['user_id'];
if ($user_id === 0) { exit; }
$student_id = (int) $_GET['student_id'];
$stmt = $conn->prepare("SELECT * FROM scores WHERE student_id = ?");
// ruleid: person-id-from-request
$stmt->bind_param('i', $student_id);
