<?php
// Debug Data Absensi - Direct Database Connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'payrol_ryancatering';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h1>Debug Data Absensi Hari Ini</h1>";
echo "<p>Tanggal: " . date('Y-m-d') . "</p>";
echo "<style>table { border-collapse: collapse; } td, th { padding: 5px; border: 1px solid #ddd; }</style>";

// Get semua karyawan
echo "<h2>1. Data Karyawan</h2>";
$sql = "SELECT id, nama, nip, jabatan, tipe_gaji, gaji_pokok, active FROM tb_karyawan ORDER BY id";
$result = $conn->query($sql);
$karyawan = [];
$sql = "SELECT id, nama, nip, jabatan, tipe_gaji, gaji_pokok, active FROM tb_karyawan ORDER BY id";
$result = $conn->query($sql);
$karyawan = [];
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Tipe Gaji</th><th>Gaji Pokok</th><th>Active</th></tr>";
while ($k = $result->fetch_assoc()) {
    $karyawan[] = $k;
    echo "<tr>";
    echo "<td>{$k['id']}</td>";
    echo "<td>{$k['nama']}</td>";
    echo "<td>{$k['nip']}</td>";
    echo "<td>{$k['jabatan']}</td>";
    echo "<td><strong style='color: " . ($k['tipe_gaji'] == 'harian' ? 'green' : 'blue') . "'>{$k['tipe_gaji']}</strong></td>";
    echo "<td>" . number_format($k['gaji_pokok']) . "</td>";
    echo "<td>{$k['active']}</td>";
    echo "</tr>";
}
echo "</table>";
echo "<p><strong>Total Karyawan: " . count($karyawan) . "</strong></p>";

// Get absensi hari ini
echo "<h2>2. Data Absensi Hari Ini (Raw dari Database)</h2>";
$today = date('Y-m-d');
$sql = "SELECT 
    a.*,
    k.nama as nama_karyawan,
    k.tipe_gaji,
    k.gaji_pokok
FROM tb_absensi a
LEFT JOIN tb_karyawan k ON k.id = a.karyawan_id
WHERE a.tanggal = '$today'
ORDER BY a.absensi_id";
$result = $conn->query($sql);
$absen_raw = [];

echo "<table border='1' cellpadding='5' style='font-size: 11px;'>";
echo "<tr>";
echo "<th>ID</th><th>Karyawan ID</th><th>Nama</th><th>Tanggal</th>";
echo "<th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th>";
echo "<th>Kategori</th><th>Tipe Gaji</th><th>Gaji Pokok</th>";
echo "</tr>";
while ($a = $result->fetch_assoc()) {
    $absen_raw[] = $a;
    $tipe_color = ($a['tipe_gaji'] == 'harian' ? 'green' : 'blue');
    echo "<tr>";
    echo "<td>{$a['absensi_id']}</td>";
    echo "<td>{$a['karyawan_id']}</td>";
    echo "<td><strong>{$a['nama_karyawan']}</strong></td>";
    echo "<td>{$a['tanggal']}</td>";
    echo "<td>{$a['jam_scan_masuk']}</td>";
    echo "<td>{$a['jam_scan_pulang']}</td>";
    echo "<td>{$a['status_kehadiran']}</td>";
    echo "<td>{$a['kategori_absen']}</td>";
    echo "<td><strong style='color: $tipe_color'>{$a['tipe_gaji']}</strong></td>";
    echo "<td>" . number_format($a['gaji_pokok']) . "</td>";
    echo "</tr>";
}
echo "</table>";
echo "<p><strong>Total Absensi Hari Ini: " . count($absen_raw) . "</strong></p>";

// Get absensi 7 hari terakhir
echo "<h2>3. Data Absensi 7 Hari Terakhir</h2>";
$start = date('Y-m-d', strtotime('-7 days'));
$end = date('Y-m-d');
$sql = "SELECT 
    a.*,
    k.nama as nama_karyawan,
    k.jabatan,
    k.tipe_gaji,
    k.gaji_pokok,
    k.active as status_karyawan
FROM tb_absensi a
LEFT JOIN tb_karyawan k ON k.id = a.karyawan_id
WHERE a.tanggal BETWEEN '$start' AND '$end'
ORDER BY a.tanggal DESC, a.karyawan_id";
$result = $conn->query($sql);
$data_periode = [];

echo "<p><strong>Periode: $start s/d $end</strong></p>";
echo "<table border='1' cellpadding='5' style='font-size: 11px;'>";
echo "<tr>";
echo "<th>Karyawan ID</th><th>Nama</th><th>Tanggal</th><th>Status</th><th>Kategori</th><th>Tipe Gaji</th><th>Gaji Pokok</th>";
echo "</tr>";
while ($d = $result->fetch_assoc()) {
    $data_periode[] = $d;
    $tipe_color = ($d['tipe_gaji'] == 'harian' ? 'green' : 'blue');
    echo "<tr>";
    echo "<td>{$d['karyawan_id']}</td>";
    echo "<td><strong>{$d['nama_karyawan']}</strong></td>";
    echo "<td>{$d['tanggal']}</td>";
    echo "<td>{$d['status_kehadiran']}</td>";
    echo "<td>{$d['kategori_absen']}</td>";
    echo "<td><strong style='color: $tipe_color'>{$d['tipe_gaji']}</strong></td>";
    echo "<td>" . number_format($d['gaji_pokok']) . "</td>";
    echo "</tr>";
}
echo "</table>";
echo "<p><strong>Total Records: " . count($data_periode) . "</strong></p>";

// Test grouping seperti di JavaScript
echo "<h2>4. Grouping Test (seperti JavaScript)</h2>";
$grouped = [];
foreach ($data_periode as $row) {
    $key = $row['karyawan_id'];
    if (!isset($grouped[$key])) {
        $grouped[$key] = [
            'nama' => $row['nama_karyawan'],
            'tipe_gaji' => $row['tipe_gaji'],
            'count' => 0
        ];
    }
    $grouped[$key]['count']++;
}

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Karyawan ID</th><th>Nama</th><th>Tipe Gaji</th><th>Jumlah Record</th></tr>";
foreach ($grouped as $key => $g) {
    $tipe_color = ($g['tipe_gaji'] == 'harian' ? 'green' : 'blue');
    echo "<tr>";
    echo "<td>{$key}</td>";
    echo "<td><strong>{$g['nama']}</strong></td>";
    echo "<td><strong style='color: $tipe_color'>{$g['tipe_gaji']}</strong></td>";
    echo "<td>{$g['count']}</td>";
    echo "</tr>";
}
echo "</table>";

// Test filter by tipe_gaji
echo "<h2>5. Filter by tipe_gaji</h2>";
$harian = array_filter($data_periode, function($row) {
    return $row['tipe_gaji'] === 'harian';
});
$bulanan = array_filter($data_periode, function($row) {
    return $row['tipe_gaji'] === 'bulanan';
});

echo "<p><strong style='color: green;'>Total Harian: " . count($harian) . " records</strong></p>";
echo "<p><strong style='color: blue;'>Total Bulanan: " . count($bulanan) . " records</strong></p>";

// Test unique karyawan per tipe
$unique_harian = [];
$unique_bulanan = [];
foreach ($data_periode as $row) {
    if ($row['tipe_gaji'] === 'harian' && !in_array($row['karyawan_id'], $unique_harian)) {
        $unique_harian[] = $row['karyawan_id'];
    }
    if ($row['tipe_gaji'] === 'bulanan' && !in_array($row['karyawan_id'], $unique_bulanan)) {
        $unique_bulanan[] = $row['karyawan_id'];
    }
}

echo "<p>Unique Karyawan Harian: " . count($unique_harian) . " orang</p>";
echo "<p>Unique Karyawan Bulanan: " . count($unique_bulanan) . " orang</p>";

echo "<h2>6. Kesimpulan</h2>";
echo "<div style='background: #f0f0f0; padding: 15px; border-left: 4px solid #007bff;'>";
echo "<p><strong>Masalah yang mungkin terjadi:</strong></p>";
echo "<ul>";
echo "<li>Jika Aang tidak muncul di tabel atas: Cek field <code>tipe_gaji</code> di database</li>";
echo "<li>Jika Aang ada di database tapi tidak muncul di laporan: Mungkin filter <code>tipe_gaji</code> di JavaScript tidak cocok</li>";
echo "<li>Field <code>tipe_gaji</code> harus PERSIS <code>'harian'</code> atau <code>'bulanan'</code> (case-sensitive)</li>";
echo "<li>Pastikan tidak ada spasi atau karakter aneh di field <code>tipe_gaji</code></li>";
echo "</ul>";
echo "</div>";

$conn->close();
