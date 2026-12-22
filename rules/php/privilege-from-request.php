<?php
// Test cases for rules/php/privilege-from-request.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- extract-from-request ----------

// ruleid: extract-from-request
extract($_POST);

// ruleid: extract-from-request
extract($_GET, EXTR_SKIP);

// ruleid: extract-from-request
extract($_REQUEST);

// Safe: extract() on the app's own array, not on visitor input.
$config = ['site_name' => 'EduAdapt', 'max_tries' => 3];
// ok: extract-from-request
extract($config);

// Safe: reading fields one by one.
// ok: extract-from-request
$email = $_POST['email'] ?? '';

// ---------- request-fields-to-variables ----------

foreach ($_POST as $key => $value) {
    // ruleid: request-fields-to-variables
    $$key = $value;
}

foreach ($_GET as $name => $val) {
    // ruleid: request-fields-to-variables
    ${$name} = trim($val);
}

// Safe: copying into a normal array.
$clean = [];
foreach ($_POST as $key => $value) {
    // ok: request-fields-to-variables
    $clean[$key] = trim($value);
}

// Safe: variable variables from the app's own list.
foreach ($defaults as $key => $value) {
    // ok: request-fields-to-variables
    $$key = $value;
}

// ruleid: extract-from-request
extract(filter_input_array(INPUT_POST));
