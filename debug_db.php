<?php
// debug_db.php - shows current DB connection error (safe, development helper)
include __DIR__ . '/config/db.php';
echo "<h2>DB debug</h2>\n";
echo "<pre>";
var_export(isset($db_connect_error) ? $db_connect_error : null);
echo "</pre>\n";
if ($conn) {
    echo "<div style=\"color:green\">Connected (mysqli object)</div>\n";
} else {
    echo "<div style=\"color:red\">Not connected</div>\n";
}
?>
