<?php
// Test cases for rules/php/xss.yaml
// A "ruleid" comment means the next line MUST be flagged; an "ok" comment
// means it must NOT be.

// ---------- xss-request-in-page ----------

// Printed straight back: the classic "Hello, <name>".
// ruleid: xss-request-in-page
echo "Hello, " . $_GET['name'];

$q = $_GET['q'];
?>
<!-- ruleid: xss-request-in-page -->
<p>You searched for: <?= $q ?></p>
<?php

// The form that posts to itself: the address can carry a script.
?>
<!-- ruleid: xss-request-in-page -->
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<?php

// Removing "<script>" is not protection.
$name = str_replace('<script>', '', $_GET['name']);
// ruleid: xss-request-in-page
$html .= "<pre>Hello {$name}</pre>";

// Built into HTML with dots, printed somewhere else later.
// ruleid: xss-request-in-page
$html .= '<div class="msg">' . $_POST['message'] . '</div>';

// print and printf count too.
// ruleid: xss-request-in-page
printf("<p>%s</p>", $_COOKIE['nickname']);

// Safe: made safe where it is printed.
// ok: xss-request-in-page
echo "Hello, " . htmlspecialchars($_GET['name'], ENT_QUOTES, 'UTF-8');

// Safe: made safe first, then used.
$safe = htmlspecialchars($_GET['q']);
// ok: xss-request-in-page
$html .= "<pre>You searched for {$safe}</pre>";

// Safe: a number cannot carry a script.
$page = (int) $_GET['page'];
// ok: xss-request-in-page
echo "<p>Page $page</p>";

// Safe: not visitor input.
$title = "Dashboard";
// ok: xss-request-in-page
echo "<h1>$title</h1>";

// Filled into an HTML template with sprintf.
// ruleid: xss-request-in-page
$out = sprintf('<p class="greet">Hi %s</p>', $_GET['name']);

// Text spread over several lines is still checked.
$who = $_POST['who'];
// ruleid: xss-request-in-page
$html .= "
    <div class=\"card\">
        <h2>{$who}</h2>
    </div>";

// Picked from our own fixed list: the visitor only chooses which one.
$labels = ['home' => 'Home', 'help' => 'Help'];
$label = $labels[$_GET['tab']];
// ok: xss-request-in-page
echo "<h1>$label</h1>";


// A finished piece of HTML used again in a bigger piece is reported again
// (a "follow-on"); the report groups it under the first finding.
function login_box($ok) {
    $user = $_POST['username'];
    if ($ok) {
        // ruleid: xss-request-in-page
        $state = "<h3 class=\"ok\">Valid password for '{$user}'</h3>";
    } else {
        // ruleid: xss-request-in-page
        $state = "<h3 class=\"bad\">Wrong password for '{$user}'</h3>";
    }
    // ruleid: xss-request-in-page
    $form = "<form method=\"post\">" . $state . "</form>";
    // ruleid: xss-request-in-page
    echo $form;
}

// A finished block and fresh visitor text in the same string: the fresh
// text must still be found.
function mixed_block() {
    $header = "<h1>" . htmlspecialchars($_GET['title']) . "</h1>";
    // ruleid: xss-request-in-page
    $page = "<div>{$header}<p>{$_GET['note']}</p></div>";
}

// Removing "<script>" first is not protection, and is not HTML-building.
function strip_then_print() {
    $name = str_replace('<script>', '', $_GET['name']);
    // ruleid: xss-request-in-page
    $out = "<pre>Hello {$name}</pre>";
}

// HTML started on one line, visitor text added on another.
function split_build() {
    $h = "<p>";
    $h .= $_GET['x'];
    $h .= "</p>";
    // ruleid: xss-request-in-page
    echo $h;
}


// An HTML string glued to the output of a function is still checked.
// ruleid: xss-request-in-page
$page['body'] .= "Hosted at: <em>{$_SERVER['HTTP_HOST']}</em> <li>" . link_to('help') . "</li>";

// One report per line, not two, for a printed HTML string.
// ruleid: xss-request-in-page
echo "<p>Hi {$_GET['n']}</p>";

// Visitor input read with filter_input(). With no filter named, PHP
// changes nothing.
// ruleid: xss-request-in-page
echo "<p>" . filter_input(INPUT_GET, 'q') . "</p>";
$fi_all = filter_input_array(INPUT_POST);
// ruleid: xss-request-in-page
echo $fi_all['note'];
$fi_url = filter_input(INPUT_GET, 'url', FILTER_SANITIZE_URL);
// ruleid: xss-request-in-page
echo "<p>$fi_url</p>";
$fi_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
// ok: xss-request-in-page
echo "<p>Page $fi_page</p>";
// ok: xss-request-in-page
echo "<p>" . filter_input(INPUT_GET, 'q', FILTER_SANITIZE_FULL_SPECIAL_CHARS) . "</p>";
// ok: xss-request-in-page
echo filter_var($_GET['q'], FILTER_SANITIZE_SPECIAL_CHARS);

// ---------- xss-stored-value-in-page ----------

$res = mysqli_query($conn, "SELECT name, comment FROM guestbook");
while ($row = mysqli_fetch_assoc($res)) {
    // ruleid: xss-stored-value-in-page
    echo "<p>" . $row['comment'] . "</p>";
}

$r = $conn->query("SELECT title FROM posts");
while ($post = $r->fetch_assoc()) {
    $t = $post['title'];
    // ruleid: xss-stored-value-in-page
    $list .= "<li>$t</li>";
}

// Safe: made safe where it is printed.
$res = mysqli_query($conn, "SELECT name FROM users");
while ($u = mysqli_fetch_assoc($res)) {
    // ok: xss-stored-value-in-page
    echo "<td>" . htmlspecialchars($u['name']) . "</td>";
}

// Safe: a number column.
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM users"));
// ok: xss-stored-value-in-page
echo "<b>" . (int) $row['n'] . "</b> users";

// ---------- JSON replies are data, not pages ----------
// (Kept last: once a file says it sends JSON, everything printed after
// that is treated as data.)

header('Content-Type: application/json');
// ok: xss-request-in-page
echo json_encode(['success' => true, 'query' => $_GET['q']]);

$res = mysqli_query($conn, "SELECT name FROM users");
// ok: xss-stored-value-in-page
echo json_encode(mysqli_fetch_all($res, MYSQLI_ASSOC));
