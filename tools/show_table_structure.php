<?php
/**
 * Show table structure
 */

$mysqli = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Columns in tb_karyawan:\n";
echo str_repeat("-", 50) . "\n";

$result = $mysqli->query('DESCRIBE tb_karyawan');

while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}

echo str_repeat("-", 50) . "\n";

$mysqli->close();
