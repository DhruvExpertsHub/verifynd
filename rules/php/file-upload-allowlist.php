<?php
// Test cases for rules/php/file-upload-allowlist.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- upload-without-extension-allowlist ----------
// Each case is in its own function: a check counts when it is around the
// upload or earlier in the same block.

function no_check() {
    // ruleid: upload-without-extension-allowlist
    move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . uniqid() . ".bin");
}

function only_checks_form_was_sent() {
    if (isset($_POST['upload'])) {
        // ruleid: upload-without-extension-allowlist
        move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . uniqid());
    }
}

function only_checks_browser_type() {
    if ($_FILES['f']['type'] == "image/jpeg") {
        // ruleid: upload-without-extension-allowlist
        move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . uniqid() . ".jpg");
    }
}

function allowlist_around() {
    $ext = strtolower(pathinfo($_FILES['f']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'png', 'pdf'], true)) {
        // ok: upload-without-extension-allowlist
        move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . uniqid() . "." . $ext);
    }
}

function allowlist_before_then_stop() {
    $ext = strtolower(pathinfo($_FILES['f']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'png'], true)) {
        die("Only JPG and PNG are allowed.");
    }
    $new = bin2hex(random_bytes(16)) . "." . $ext;
    // ok: upload-without-extension-allowlist
    move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . $new);
}

function compared_one_by_one_with_else() {
    $ext = strtolower(pathinfo($_FILES['f']['name'], PATHINFO_EXTENSION));
    if ($ext == "jpg" || $ext == "jpeg" || $ext == "png") {
        // ok: upload-without-extension-allowlist
        move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . uniqid() . "." . $ext);
    } else {
        echo "Not allowed.";
    }
}

function checked_with_a_pattern() {
    $ext = strtolower(pathinfo($_FILES['f']['name'], PATHINFO_EXTENSION));
    if (preg_match('/^(jpe?g|png)$/', $ext)) {
        // ok: upload-without-extension-allowlist
        move_uploaded_file($_FILES['f']['tmp_name'], "uploads/" . uniqid() . "." . $ext);
    }
}
