<?php
echo "PHP is working!<br>";
echo "Current directory: " . __DIR__ . "<br>";

// Test database connection
require_once __DIR__ . '/includes/db.php';
echo "Database connection: OK<br>";
echo "Connected to: " . $mysqli->host_info . "<br>";

// Test if tables exist
$result = $mysqli->query("SHOW TABLES");
if ($result) {
    echo "Tables found: ";
    while ($row = $result->fetch_array()) {
        echo $row[0] . " ";
    }
} else {
    echo "No tables found or database error: " . $mysqli->error;
}
?>
