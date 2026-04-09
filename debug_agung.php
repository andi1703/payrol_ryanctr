<?php
// Debug script untuk cek data Agung Guntur

$conn = new mysqli('localhost', 'root', '', 'payrol_ryancatering');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get Agung Guntur's karyawan_id
$sql = "SELECT id, nama FROM tb_karyawan WHERE nama LIKE '%Agung Guntur%'";
$result = $conn->query($sql);
$karyawan = $result->fetch_assoc();

if (!$karyawan) {
    die("Karyawan tidak ditemukan");
}

echo "=== KARYAWAN ===\n";
echo "ID: " . $karyawan['id'] . "\n";
echo "Nama: " . $karyawan['nama'] . "\n\n";

// Get today's attendance records
$sql = "SELECT * FROM tb_absensi 
        WHERE karyawan_id = {$karyawan['id']} 
        AND tanggal = CURDATE() 
        ORDER BY jam_scan_masuk ASC";

$result = $conn->query($sql);

echo "=== ABSENSI HARI INI (" . date('Y-m-d') . ") ===\n\n";

if ($result->num_rows == 0) {
    echo "Tidak ada data absensi hari ini\n";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "Record ID: " . $row['absensi_id'] . "\n";
        echo "Kategori: " . $row['kategori_absen'] . "\n";
        echo "Jam Masuk: " . ($row['jam_scan_masuk'] ?: '-') . "\n";
        echo "Jam Pulang: " . ($row['jam_scan_pulang'] ?: 'BELUM CHECKOUT') . "\n";
        echo "Status: " . $row['status_kehadiran'] . "\n";
        echo "Durasi Kerja: " . ($row['durasi_kerja'] ?: '-') . " menit\n";

        if ($row['kategori_absen'] == 'backup' && $row['karyawan_backup_untuk']) {
            $backup_sql = "SELECT nama FROM tb_karyawan WHERE id = {$row['karyawan_backup_untuk']}";
            $backup_result = $conn->query($backup_sql);
            if ($backup_result && $backup_row = $backup_result->fetch_assoc()) {
                echo "Backup untuk: " . $backup_row['nama'] . "\n";
            }
        }

        echo "\n---\n\n";
    }
}

$conn->close();
