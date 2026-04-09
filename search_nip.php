<?php
/**
 * Search for employee by partial NIP match
 */

$mysqli = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Searching for NIP containing '1771245275' or similar long numbers...\n";
echo str_repeat("-", 100) . "\n";

// Search for long numeric NIPs
$sql = "SELECT id, nama, nip, qr_code, active, tanggal_registrasi 
        FROM tb_karyawan 
        WHERE nip LIKE '%1771245275%'
           OR nip REGEXP '^[0-9]{10,}$'
        ORDER BY id DESC";

$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Found " . $result->num_rows . " employees:\n\n";
    while ($row = $result->fetch_assoc()) {
        printf("ID: %-4s | %-30s | NIP: %-20s | QR: %-25s\n", 
            $row['id'],
            substr($row['nama'], 0, 30),
            $row['nip'],
            $row['qr_code']
        );
    }
} else {
    echo "No employees found with long numeric NIP!\n\n";
    echo "Showing all NIPs that were imported today:\n";
    echo str_repeat("-", 100) . "\n";
    
    $sql2 = "SELECT id, nama, nip, qr_code 
             FROM tb_karyawan 
             WHERE DATE(tanggal_registrasi) = '2026-02-16'
             ORDER BY nip ASC
             LIMIT 20";
    
    $result2 = $mysqli->query($sql2);
    while ($row = $result2->fetch_assoc()) {
        printf("NIP: %-20s | %-30s | QR: %s\n", 
            $row['nip'],
            substr($row['nama'], 0, 30),
            $row['qr_code']
        );
    }
}

$mysqli->close();
