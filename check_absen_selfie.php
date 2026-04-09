<?php
/**
 * Check QR code in absen_selfie database
 */

// Connect to absen_selfie database
$mysqli = new mysqli('localhost', 'root', '', 'absensi_v5_new_version');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Searching for QR code 1771245275 in absensi_v5_new_version database...\n";
echo str_repeat("-", 100) . "\n";

// Try different variations
$qr_variations = [
    '1771245275',
    'QR-1771245275',
    'QR-1771245275-3698',
    '1771245275-3698'
];

foreach ($qr_variations as $qr) {
    $sql = "SELECT user_id, nama_lengkap, telp, qrcode, active 
            FROM user 
            WHERE qrcode = '$qr'";
    
    $result = $mysqli->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo "\nFound with QR: $qr\n";
        while ($row = $result->fetch_assoc()) {
            echo "  User ID: " . $row['user_id'] . "\n";
            echo "  Nama: " . $row['nama_lengkap'] . "\n";
            echo "  Telp: " . $row['telp'] . "\n";
            echo "  QR Code: " . $row['qrcode'] . "\n";
            echo "  Active: " . $row['active'] . "\n";
        }
    }
}

echo "\n" . str_repeat("-", 100) . "\n";
echo "Showing first 5 users in absen_selfie database:\n";

$sql = "SELECT user_id, nama_lengkap, telp, qrcode, active 
        FROM user 
        WHERE active = 'Y'
        LIMIT 5";

$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        printf("User ID: %-5s | Nama: %-30s | Telp: %-15s | QR: %-20s | Active: %s\n", 
            $row['user_id'], 
            $row['nama_lengkap'], 
            $row['telp'] ?: 'NULL', 
            $row['qrcode'] ?: 'NULL', 
            $row['active']
        );
    }
}

$mysqli->close();
