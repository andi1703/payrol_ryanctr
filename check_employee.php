<?php
/**
 * Check specific employee QR code
 */

$mysqli = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Searching for employee with NIP 1771245275...\n";
echo str_repeat("-", 80) . "\n";

$sql = "SELECT id, nama, nip, qr_code, active 
        FROM tb_karyawan 
        WHERE nip = '1771245275'";

$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Found employee:\n";
        echo "  ID: " . $row['id'] . "\n";
        echo "  Nama: " . $row['nama'] . "\n";
        echo "  NIP: " . $row['nip'] . "\n";
        echo "  QR Code: " . $row['qr_code'] . "\n";
        echo "  Active: " . $row['active'] . "\n";
    }
} else {
    echo "Employee with NIP 1771245275 not found!\n";
}

echo str_repeat("-", 80) . "\n";

$mysqli->close();
