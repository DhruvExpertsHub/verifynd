<?php
// The same checks in a page whose code is not inside a function.
session_start();
require 'db.php';
$teacher_id = (int) $_SESSION['user_id'];
$student_id = (int) $_POST['student_id'];
$learner = find_my_learner($conn, $teacher_id, $student_id);
if (!$learner) { exit; }
// ok: person-id-from-request
$progress = get_progress($conn, $student_id, $learner['subject']);
// ok: person-id-from-request
$sql = "SELECT * FROM scores WHERE student_id = $student_id";
$other = (int) $_POST['learner_id'];
// ruleid: person-id-from-request
$sql2 = "SELECT * FROM scores WHERE student_id = $other";
$third = (int) $_GET['student_id'];
if (!in_array($third, $my_students, true)) { exit; }
// ok: person-id-from-request
$sql3 = "SELECT * FROM scores WHERE student_id = $third";
