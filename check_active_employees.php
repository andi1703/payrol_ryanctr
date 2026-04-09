<?php
/**
 * Check active employees in database
 */

$mysqli = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Active Employees in Database:\n";
echo str_repeat("-", 100) . "\n";

$sql = "SELECT id, nama, nip, qr_code, active 
        FROM tb_karyawan 
        WHERE active = 'Y'
        LIMIT 10";

$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        printf("ID: %-5s | Nama: %-30s | NIP: %-15s | QR: %-20s | Active: %s\n", 
            $row['id'], 
            $row['nama'], 
            $row['nip'] ?: 'NULL', 
            $row['qr_code'] ?: 'NULL', 
            $row['active']
        );
    }
} else {
    echo "No active employees found!\n";
}

echo str_repeat("-", 100) . "\n";
echo "Total active employees: " . ($result ? $result->num_rows : 0) . "\n";

$mysqli->close();
