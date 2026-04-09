<?php
/**
 * Fix QR Codes - Update QR codes to use NIP-based format
 * Run this file once to update existing employee QR codes
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'payrol_ryancatering';

// Connect to database
$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Update QR codes to format QR-{nip}
$sql = "UPDATE tb_karyawan 
        SET qr_code = CONCAT('QR-', nip) 
        WHERE nip IS NOT NULL 
          AND nip != '' 
          AND (qr_code NOT LIKE CONCAT('QR-', nip) OR qr_code LIKE 'QR-%-%')";

$result = $mysqli->query($sql);

if ($result) {
    echo "✓ Successfully updated " . $mysqli->affected_rows . " QR codes\n\n";
} else {
    echo "✗ Error updating QR codes: " . $mysqli->error . "\n\n";
}

// Display updated records
echo "Recent employee records:\n";
echo str_repeat("-", 80) . "\n";

$sql2 = "SELECT id, nama, nip, qr_code, active 
         FROM tb_karyawan 
         ORDER BY id DESC 
         LIMIT 10";

$result2 = $mysqli->query($sql2);

if ($result2) {
    while ($row = $result2->fetch_assoc()) {
        printf("ID: %-4s | %-30s | NIP: %-15s | QR: %-25s | Active: %s\n", 
            $row['id'],
            substr($row['nama'], 0, 30),
            $row['nip'],
            $row['qr_code'],
            $row['active']
        );
    }
} else {
    echo "Error fetching records: " . $mysqli->error . "\n";
}

echo "\n" . str_repeat("-", 80) . "\n";
echo "Done!\n";

$mysqli->close();
