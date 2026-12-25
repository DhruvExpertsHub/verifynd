<?php
// Test cases for rules/php/person-id.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be. Pages that contain a comparison or an admin check are
// in their own files (person-id.*.php), because those are judged per file.

function marks($conn) {
    $id = (int) $_GET['student_id'];
    $stmt = $conn->prepare("SELECT * FROM scores WHERE student_id = ?");
    // ruleid: person-id-from-request
    $stmt->bind_param('i', $id);
}
function marks_text($conn) {
    $id = intval($_GET['user_id']);
    // ruleid: person-id-from-request
    $sql = "SELECT * FROM users WHERE id = $id";
}
function marks_glued($conn) {
    // ruleid: person-id-from-request
    $sql = "DELETE FROM users WHERE id = " . (int) $_POST['uid'];
}
function marks_list($pdo) {
    $st = $pdo->prepare("SELECT * FROM fees WHERE customer_id = ?");
    // ruleid: person-id-from-request
    $st->execute([$_GET['customer_id']]);
}
function from_json($conn) {
    $in = json_decode(file_get_contents('php://input'), true);
    // ruleid: person-id-from-request
    delete_progress($conn, $in['learner_id']);
}
function filtered($conn) {
    $id = filter_input(INPUT_GET, 'patient_id', FILTER_VALIDATE_INT);
    $stmt = $conn->prepare("SELECT * FROM visits WHERE patient_id = ?");
    // ruleid: person-id-from-request
    $stmt->bind_param('i', $id);
}
function from_cookie($conn) {
    // ruleid: person-id-from-request
    $sql = "SELECT * FROM orders WHERE user_id = " . (int) $_COOKIE['user_id'];
}
function role_is_not_ownership($conn) {
    $role = $_SESSION['role'];
    $id = (int) $_GET['student_id'];
    $stmt = $conn->prepare("SELECT * FROM scores WHERE student_id = ? AND viewer = ?");
    // ruleid: person-id-from-request
    $stmt->bind_param('is', $id, $role);
}

function own_marks($conn) {
    $id = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM scores WHERE student_id = ?");
    // ok: person-id-from-request
    $stmt->bind_param('i', $id);
}
function my_student($conn) {
    $teacher_id = (int) $_SESSION['user_id'];
    $student_id = (int) $_GET['student_id'];
    $stmt = $conn->prepare("SELECT * FROM scores WHERE student_id = ? AND teacher_id = ?");
    // ok: person-id-from-request
    $stmt->bind_param('ii', $student_id, $teacher_id);
}
function my_student_direct($pdo) {
    $st = $pdo->prepare("SELECT * FROM scores WHERE teacher_id = ? AND student_id = ?");
    // ok: person-id-from-request
    $st->execute([$_SESSION['user_id'], $_GET['student_id']]);
}
function checked_by_function($conn) {
    $teacher_id = (int) $_SESSION['user_id'];
    $student_id = (int) $_POST['student_id'];
    // ok: person-id-from-request
    $learner = find_my_learner($conn, $teacher_id, $student_id);
    if (!$learner) { exit; }
    $stmt = $conn->prepare("DELETE FROM goals WHERE student_id = ?");
    // ok: person-id-from-request
    $stmt->bind_param('i', $student_id);
}
function in_my_list($conn, array $my_students) {
    $id = (int) $_GET['student_id'];
    if (!in_array($id, $my_students, true)) { exit; }
    // ok: person-id-from-request
    $sql = "SELECT * FROM scores WHERE student_id = $id";
}
function other_ids($conn) {
    // ok: person-id-from-request
    $sql = "SELECT * FROM quiz WHERE id = " . (int) $_GET['quiz_id'];
}
function record_from_check($conn) {
    $teacher_id = (int) $_SESSION['user_id'];
    $student_id = (int) ($_POST['student_id'] ?? 0);
    $learner = find_my_learner($conn, $teacher_id, $student_id);
    // ok: person-id-from-request
    $progress = get_progress($conn, $student_id, $learner['subject']);
}
function only_logged($conn) {
    $id = (int) $_GET['user_id'];
    // ok: person-id-from-request
    $sql = "INSERT INTO access_log (target_id) VALUES ($id)";
}
