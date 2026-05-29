<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
function rp($n)
{
  return 'Rp ' . number_format((float)($n ?? 0), 0, ',', '.');
}

$logoPath = FCPATH . 'file/logo/logo-sm-black.png';
$logoSrc  = '';
if (file_exists($logoPath)) {
  $logoSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
}

$rows        = $rows ?? [];
$filter_info = $filter_info ?? '';

$total_kasbon  = 0;
$total_bayar   = 0;
$total_sisa    = 0;
foreach ($rows as $r) {
  $total_kasbon += (float)$r['jumlah'];
  $total_bayar  += (float)$r['jumlah'] - (float)$r['sisa'];
  $total_sisa   += (float)$r['sisa'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Kasbon Karyawan</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 11px;
      color: #1a1a2e;
      background: #fff;
    }

    .page {
      padding: 28px 32px;
    }

    /* Kop Surat */
    .kop-table {
      width: 100%;
      border-bottom: 3px solid #1a1a2e;
      padding-bottom: 12px;
      margin-bottom: 18px;
    }

    .company-name {
      font-size: 16px;
      font-weight: bold;
      color: #1a1a2e;
      margin-bottom: 3px;
    }

    .company-addr {
      font-size: 9px;
      color: #555;
      line-height: 1.6;
    }

    .doc-title {
      font-size: 22px;
      font-weight: 900;
      letter-spacing: 1px;
      color: #1a1a2e;
      text-align: right;
    }

    .doc-sub {
      font-size: 10px;
      color: #666;
      text-align: right;
      font-style: italic;
      margin-top: 3px;
    }

    /* Filter info */
    .filter-info {
      font-size: 10px;
      color: #555;
      margin-bottom: 12px;
    }

    /* Tabel */
    table.data {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
    }

    table.data th {
      background: #1e293b;
      color: #fff;
      padding: 7px 8px;
      font-size: 10px;
      text-align: left;
      font-weight: 700;
      letter-spacing: .3px;
    }

    table.data th.text-right,
    table.data td.text-right {
      text-align: right;
    }

    table.data th.text-center,
    table.data td.text-center {
      text-align: center;
    }

    table.data td {
      padding: 6px 8px;
      border-bottom: 1px solid #e5e7eb;
      font-size: 11px;
    }

    table.data tr:nth-child(even) td {
      background: #f8fafc;
    }

    .status-aktif {
      color: #d97706;
      font-weight: 700;
    }

    .status-lunas {
      color: #16a34a;
      font-weight: 700;
    }

    /* Total row */
    tr.total-row td {
      background: #1e293b !important;
      color: #fff;
      font-weight: 700;
      font-size: 11px;
      padding: 8px 8px;
      border-top: 2px solid #334155;
    }

    /* Footer */
    .footer {
      margin-top: 24px;
      font-size: 9px;
      color: #aaa;
      text-align: center;
      border-top: 1px solid #e5e7eb;
      padding-top: 8px;
    }

    @media print {
      body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .no-print {
        display: none !important;
      }

      .page {
        padding: 16px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="page">

    <!-- KOP SURAT -->
    <table class="kop-table" cellpadding="0" cellspacing="0">
      <tr>
        <td style="vertical-align:top">
          <table cellpadding="0" cellspacing="0">
            <tr>
              <?php if ($logoSrc) : ?>
                <td style="vertical-align:top;padding-right:12px">
                  <img src="<?= $logoSrc ?>" alt="Logo" style="height:52px;width:auto">
                </td>
              <?php endif; ?>
              <td style="vertical-align:top">
                <div class="company-name">PT. Ryan Catering</div>
                <div class="company-addr">
                  Jl. Puri Telukjambe No.12 Blok A18 Telukjambe Timur<br>
                  ryancatering@yahoo.com<br>
                  Karawang
                </div>
              </td>
            </tr>
          </table>
        </td>
        <td style="vertical-align:top;text-align:right">
          <div class="doc-title">LAPORAN KASBON</div>
          <div class="doc-sub">Dicetak: <?= date('d/m/Y H:i') ?></div>
        </td>
      </tr>
    </table>

    <?php if ($filter_info) : ?>
      <div class="filter-info">Filter: <?= htmlspecialchars($filter_info) ?></div>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <table class="data" cellpadding="0" cellspacing="0">
      <thead>
        <tr>
          <th class="text-center" width="32">No</th>
          <th>Nama Karyawan</th>
          <th>Jabatan</th>
          <th>Tgl Pengajuan</th>
          <th class="text-right">Total Kasbon</th>
          <th class="text-right">Total Pembayaran</th>
          <th class="text-right">Sisa Kasbon</th>
          <th class="text-center">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)) : ?>
          <tr>
            <td colspan="8" style="text-align:center;color:#888;padding:16px">Tidak ada data</td>
          </tr>
        <?php else : ?>
          <?php foreach ($rows as $i => $r) :
            $bayar = (float)$r['jumlah'] - (float)$r['sisa'];
            $tgl   = !empty($r['tanggal']) ? date('d/m/Y', strtotime($r['tanggal'])) : '-';
          ?>
            <tr>
              <td class="text-center"><?= $i + 1 ?></td>
              <td>
                <strong><?= htmlspecialchars($r['nama_karyawan'] ?? '-') ?></strong><br>
                <span style="font-size:9px;color:#888"><?= htmlspecialchars($r['nip'] ?? '') ?></span>
              </td>
              <td><?= htmlspecialchars($r['jabatan'] ?? '-') ?></td>
              <td><?= $tgl ?></td>
              <td class="text-right"><?= rp($r['jumlah']) ?></td>
              <td class="text-right"><?= rp($bayar) ?></td>
              <td class="text-right"><?= rp($r['sisa']) ?></td>
              <td class="text-center <?= $r['status'] === 'lunas' ? 'status-lunas' : 'status-aktif' ?>">
                <?= strtoupper($r['status']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <!-- Total Row -->
          <tr class="total-row">
            <td colspan="4" style="text-align:right">TOTAL (<?= count($rows) ?> karyawan)</td>
            <td class="text-right"><?= rp($total_kasbon) ?></td>
            <td class="text-right"><?= rp($total_bayar) ?></td>
            <td class="text-right"><?= rp($total_sisa) ?></td>
            <td></td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="footer">
      Dokumen ini digenerate otomatis oleh sistem &mdash; PT. Ryan Catering
    </div>

  </div>

  <script>
    window.onload = function() {
      window.print();
    }
  </script>
</body>

</html>