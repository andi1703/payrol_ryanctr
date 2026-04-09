<?php
/**
 * Show all employees imported today
 */

$mysqli = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Employees created today (2026-02-16):\n";
echo str_repeat("-", 100) . "\n";

$sql = "SELECT id, nama, nip, qr_code, active, tanggal_registrasi 
        FROM tb_karyawan 
        WHERE DATE(tanggal_registrasi) = '2026-02-16'
        ORDER BY id DESC";

$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Total: " . $result->num_rows . " records\n\n";
    while ($row = $result->fetch_assoc()) {
        printf("ID: %-4s | %-30s | NIP: %-15s | QR: %-20s | %s\n", 
            $row['id'],
            substr($row['nama'], 0, 30),
            $row['nip'],
            $row['qr_code'],
            $row['tanggal_registrasi']
        );
    }
} else {
    echo "No employees created today!\n";
}

echo "\n" . str_repeat("-", 100) . "\n";
echo "\nAll employees (last 10):\n";
echo str_repeat("-", 100) . "\n";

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
}

$mysqli->close();
