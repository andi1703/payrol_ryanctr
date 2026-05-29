<?php
/**
 * Add test employee with NIP 1771245275
 */

$mysqli = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Creating test employee with NIP 1771245275...\n";
echo str_repeat("-", 100) . "\n";

// Check if employee already exists
$check_sql = "SELECT * FROM tb_karyawan WHERE nip = '1771245275'";
$result = $mysqli->query($check_sql);

if ($result && $result->num_rows > 0) {
    echo "Employee with NIP 1771245275 already exists!\n";
    $row = $result->fetch_assoc();
    echo "  ID: " . $row['id'] . "\n";
    echo "  Nama: " . $row['nama'] . "\n";
    echo "  NIP: " . $row['nip'] . "\n";
    echo "  QR Code: " . $row['qr_code'] . "\n";
    echo "  Active: " . $row['active'] . "\n";
} else {
    // Insert new employee with all required fields
    $insert_sql = "INSERT INTO tb_karyawan 
                   (nama, nip, qr_code, jabatan, lokasi_id, whatsapp, jenis_kelamin, active, tanggal_registrasi) 
                   VALUES 
                   ('Test Employee', '1771245275', 'QR-1771245275', 'Staff', 1, '081234567890', 'Laki-laki', 'Y', NOW())";
    
    if ($mysqli->query($insert_sql)) {
        echo "Employee created successfully!\n";
        echo "  ID: " . $mysqli->insert_id . "\n";
        echo "  Nama: Test Employee\n";
        echo "  NIP: 1771245275\n";
        echo "  QR Code: QR-1771245275\n";
        echo "  Active: Y\n";
    } else {
        echo "Error creating employee: " . $mysqli->error . "\n";
    }
}

echo str_repeat("-", 100) . "\n";

$mysqli->close();
