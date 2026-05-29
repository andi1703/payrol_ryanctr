<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$print_mode = isset($print_mode) ? $print_mode : false;
$item       = $item ?? [];

$bln_id = [
  '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
list($y, $m) = explode('-', $item['periode'] ?? date('Y-m'));
$label_bulan = $bln_id[(int)$m] . '-' . substr($y, 2);
$label_full  = $bln_id[(int)$m] . ' ' . $y;

function rp($n)
{
  return 'Rp ' . number_format((float)($n ?? 0), 0, ',', '.');
}
function rpDash($n)
{
  return ((float)$n > 0) ? rp($n) : '-';
}
function terbilangDetail($n)
{
  $n = abs(intval($n));
  $kata = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
  if ($n < 12)   return $kata[$n];
  if ($n < 20)   return $kata[$n - 10] . ' Belas';
  if ($n < 100)  return $kata[intval($n / 10)] . ' Puluh' . ($n % 10 ? ' ' . $kata[$n % 10] : '');
  if ($n < 200)  return 'Seratus' . ($n > 100 ? ' ' . terbilangDetail($n - 100) : '');
  if ($n < 1000) return $kata[intval($n / 100)] . ' Ratus' . ($n % 100 ? ' ' . terbilangDetail($n % 100) : '');
  if ($n < 2000) return 'Seribu' . ($n > 1000 ? ' ' . terbilangDetail($n - 1000) : '');
  if ($n < 1000000)    return terbilangDetail(intval($n / 1000)) . ' Ribu' . ($n % 1000 ? ' ' . terbilangDetail($n % 1000) : '');
  if ($n < 1000000000) return terbilangDetail(intval($n / 1000000)) . ' Juta' . ($n % 1000000 ? ' ' . terbilangDetail($n % 1000000) : '');
  return terbilangDetail(intval($n / 1000000000)) . ' Miliar' . ($n % 1000000000 ? ' ' . terbilangDetail($n % 1000000000) : '');
}
function terbilangRupiahDetail($n)
{
  $n = (float)($n ?? 0);
  if ($n == 0) return 'Nol Rupiah';
  return terbilangDetail($n) . ' Rupiah';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Slip Gaji - <?php echo htmlspecialchars($item['nama'] ?? ''); ?></title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 12px;
      background: <?php echo $print_mode ? '#fff' : '#e8e8e5'; ?>;
      color: #222;
    }

    /* ── Screen wrapper ─────────────────────── */
    .screen-bar {
      background: #1a1a2e;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .screen-bar a,
    .screen-bar button {
      color: #fff;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      background: rgba(255, 255, 255, .12);
      border: 1px solid rgba(255, 255, 255, .2);
      padding: 6px 14px;
      border-radius: 7px;
      cursor: pointer;
    }

    .screen-bar button:hover,
    .screen-bar a:hover {
      background: rgba(255, 255, 255, .22);
    }

    .screen-bar .spacer {
      flex: 1;
    }

    .screen-bar .title-bar {
      color: rgba(255, 255, 255, .7);
      font-size: 13px;
    }

    @media print {

      .screen-bar,
      .no-print {
        display: none !important;
      }

      body {
        background: #fff;
      }

      .slip-page {
        margin: 0;
        box-shadow: none;
        padding: 20px;
      }
    }

    /* ── Slip Page ──────────────────────────── */
    .slip-page {
      max-width: 820px;
      margin: 24px auto;
      background: #fff;
      padding: 28px 36px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, .12);
      border-radius: 4px;
    }

    /* ── Header ─────────────────────────────── */
    .slip-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      border-bottom: 3px solid #1a1a2e;
      padding-bottom: 14px;
      margin-bottom: 18px;
    }

    .company-info {
      display: flex;
      gap: 14px;
      align-items: center;
    }

    .company-logo {
      width: 72px;
      height: 72px;
      object-fit: contain;
      border-radius: 4px;
    }

    .company-logo-placeholder {
      width: 72px;
      height: 72px;
      background: #1a1a2e;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      text-align: center;
      line-height: 1.2;
    }

    .company-text h2 {
      font-size: 15px;
      font-weight: 900;
      color: #1a1a2e;
    }

    .company-text p {
      font-size: 11px;
      color: #555;
      line-height: 1.6;
    }

    .company-text a {
      color: #1a7a3a;
      text-decoration: none;
    }

    .slip-title {
      text-align: right;
    }

    .slip-title h1 {
      font-size: 22px;
      font-weight: 900;
      color: #1a1a2e;
      letter-spacing: 1px;
    }

    .slip-title p {
      font-size: 13px;
      color: #555;
      font-style: italic;
      margin-top: 3px;
    }

    /* ── Employee Info ──────────────────────── */
    .emp-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px 20px;
      padding: 12px 0;
      border-bottom: 1px solid #ddd;
      margin-bottom: 18px;
    }

    .emp-row {
      display: flex;
      gap: 6px;
      font-size: 12px;
    }

    .emp-row .lbl {
      min-width: 110px;
      color: #666;
    }

    .emp-row .val {
      font-weight: 700;
      color: #1a1a2e;
    }

    /* ── Gaji Table ─────────────────────────── */
    .gaji-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0 24px;
      margin-bottom: 18px;
    }

    .gaji-section h4 {
      font-size: 11px;
      font-weight: 800;
      letter-spacing: .5px;
      text-transform: uppercase;
      color: #1a1a2e;
      border-bottom: 2px solid #1a1a2e;
      padding-bottom: 5px;
      margin-bottom: 8px;
    }

    .gaji-row {
      display: flex;
      justify-content: space-between;
      padding: 4px 0;
      border-bottom: 1px dashed #ddd;
      font-size: 12px;
    }

    .gaji-row .item {
      color: #444;
    }

    .gaji-row .item::before {
      content: '- ';
      color: #888;
    }

    .gaji-row .amt {
      font-weight: 600;
      color: #1a1a2e;
      font-family: monospace;
    }

    .gaji-row .amt.dash {
      color: #bbb;
      font-weight: 400;
    }

    .gaji-empty {
      height: 25px;
      border-bottom: 1px dashed #ddd;
    }

    /* ── Totals Row ─────────────────────────── */
    .total-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0 24px;
      border-top: 2px solid #1a1a2e;
      padding: 10px 0;
      font-size: 12px;
      font-weight: 800;
    }

    .total-row div {
      display: flex;
      justify-content: space-between;
    }

    /* ── Gaji Bersih ────────────────────────── */
    .gaji-bersih-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-top: 2px solid #1a1a2e;
      border-bottom: 2px solid #1a1a2e;
      padding: 10px 0;
      margin-bottom: 28px;
      font-size: 14px;
      font-weight: 800;
      color: #1a1a2e;
    }

    .gaji-bersih-bar .amount-box {
      border: 2px solid #1a1a2e;
      padding: 7px 20px;
      font-size: 16px;
      font-weight: 900;
      letter-spacing: .5px;
    }

    /* ── Footer Signature ───────────────────── */
    .slip-footer {
      display: flex;
      justify-content: flex-end;
      gap: 60px;
      font-size: 12px;
      margin-top: 10px;
    }

    .sig-block {
      text-align: center;
    }

    .sig-block .role {
      color: #555;
      margin-bottom: 50px;
    }

    .sig-block .name {
      font-weight: 800;
      text-decoration: underline;
    }

    .sig-block .position {
      color: #777;
      font-size: 11px;
    }

    /* ── Catatan ─────────────────────────────── */
    .catatan-box {
      background: #fffbeb;
      border: 1px solid #fde68a;
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 11px;
      color: #78350f;
      margin-bottom: 16px;
    }
  </style>
</head>

<body>

  <?php if (!$print_mode) : ?>
    <!-- Screen Navigation Bar -->
    <div class="screen-bar no-print">
      <a href="<?php echo base_url('Back_Penggajian_Bulanan'); ?>">&larr; Kembali</a>
      <span class="title-bar">Slip Gaji &mdash; <?php echo htmlspecialchars($item['nama'] ?? ''); ?> &mdash; <?php echo $label_full; ?></span>
      <span class="spacer"></span>
      <a href="<?php echo base_url('Back_Penggajian_Bulanan/edit/' . $item['id']); ?>">&#9998; Edit</a>
      &nbsp;
      <button onclick="window.print()">&#128438; Print</button>
    </div>
  <?php endif; ?>

  <!-- ─── SLIP GAJI ─────────────────────────────────────────────── -->
  <div class="slip-page">

    <!-- Header -->
    <div class="slip-header">
      <div class="company-info">
        <?php
        $logo = base_url('file/logo/logo-sm-black.png');
        $logoPath = FCPATH . 'file/logo/logo-sm-black.png';
        if (file_exists($logoPath)) :
        ?>
          <img src="<?php echo $logo; ?>" alt="Logo" class="company-logo">
        <?php else : ?>
          <div class="company-logo-placeholder">RYAN<br>CATERING</div>
        <?php endif; ?>
        <div class="company-text">
          <h2>PT. Ryan Catering</h2>
          <p>
            Jl. Puri Telukjambe No.12 Blok A18 Telukjambe Timur<br>
            <a href="mailto:ryancatering@yahoo.com">ryancatering@yahoo.com</a><br>
            Karawang
          </p>
        </div>
      </div>
      <div class="slip-title">
        <h1>SLIP GAJI</h1>
      </div>
    </div>

    <!-- Employee Info -->
    <div class="emp-info">
      <div class="emp-row">
        <span class="lbl">NIK</span>
        <span>:</span>
        <span class="val"><?php echo htmlspecialchars($item['nip'] ?? '-'); ?></span>
      </div>
      <div class="emp-row">
        <span class="lbl">Jabatan</span>
        <span>:</span>
        <span class="val"><?php echo htmlspecialchars($item['jabatan'] ?? '-'); ?></span>
      </div>
      <div class="emp-row">
        <span class="lbl">Nama Karyawan</span>
        <span>:</span>
        <span class="val"><?php echo htmlspecialchars($item['nama'] ?? '-'); ?></span>
      </div>
      <div class="emp-row">
        <span class="lbl">Periode</span>
        <span>:</span>
        <span class="val"><?php echo $label_full; ?></span>
      </div>
    </div>

    <!-- Gaji Grid -->
    <div class="gaji-grid">
      <!-- Pendapatan -->
      <div class="gaji-section">
        <h4>Pendapatan</h4>
        <div class="gaji-row">
          <span class="item">GAJI POKOK</span>
          <span class="amt"><?php echo rpDash($item['gaji_pokok']); ?></span>
        </div>
        <div class="gaji-row">
          <span class="item">LEMBUR</span>
          <span class="amt <?php echo (float)$item['lembur'] > 0 ? '' : 'dash'; ?>">
            <?php echo rpDash($item['lembur']); ?>
          </span>
        </div>
        <div class="gaji-row">
          <span class="item">THR</span>
          <span class="amt <?php echo (float)$item['thr'] > 0 ? '' : 'dash'; ?>">
            <?php echo rpDash($item['thr']); ?>
          </span>
        </div>
        <?php if ((float)($item['pendapatan_lain'] ?? 0) > 0) : ?>
          <div class="gaji-row">
            <span class="item">LAIN-LAIN</span>
            <span class="amt"><?php echo rp($item['pendapatan_lain']); ?></span>
          </div>
        <?php else : ?>
          <div class="gaji-row"><span class="item" style="color:#ccc">-</span><span class="amt dash">Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-</span></div>
          <div class="gaji-row"><span class="item" style="color:#ccc">-</span><span class="amt dash">Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-</span></div>
        <?php endif; ?>
      </div>

      <!-- Potongan -->
      <div class="gaji-section">
        <h4>Potongan</h4>
        <div class="gaji-row">
          <span class="item">BPJS KETENAGAKERJAAN</span>
          <span class="amt <?php echo (float)$item['potongan_bpjs'] > 0 ? '' : 'dash'; ?>">
            <?php echo rpDash($item['potongan_bpjs']); ?>
          </span>
        </div>
        <div class="gaji-row">
          <span class="item">IJIN/SAKIT/TELAT</span>
          <span class="amt <?php echo (float)$item['potongan_ijin_sakit'] > 0 ? '' : 'dash'; ?>">
            <?php echo rpDash($item['potongan_ijin_sakit']); ?>
          </span>
        </div>
        <div class="gaji-row">
          <span class="item">KASBON</span>
          <span class="amt <?php echo (float)$item['potongan_kasbon'] > 0 ? '' : 'dash'; ?>">
            <?php echo rpDash($item['potongan_kasbon']); ?>
          </span>
        </div>
        <div class="gaji-row">
          <span class="item">POIN</span>
          <span class="amt <?php echo (float)$item['potongan_poin'] > 0 ? '' : 'dash'; ?>">
            <?php echo rpDash($item['potongan_poin']); ?>
          </span>
        </div>
        <?php if ((float)($item['potongan_lain'] ?? 0) > 0) : ?>
          <div class="gaji-row">
            <span class="item">LAIN-LAIN</span>
            <span class="amt"><?php echo rp($item['potongan_lain']); ?></span>
          </div>
        <?php else : ?>
          <div class="gaji-row"><span class="item" style="color:#ccc">-</span><span class="amt dash">Rp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-</span></div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Totals -->
    <div class="total-row">
      <div>
        <span>JUMLAH PENDAPATAN</span>
        <span>Rp &nbsp;&nbsp;&nbsp;<?php echo number_format((float)$item['total_pendapatan'], 0, ',', '.'); ?></span>
      </div>
      <div>
        <span>JUMLAH POTONGAN</span>
        <span>Rp &nbsp;&nbsp;&nbsp;<?php echo number_format((float)$item['total_potongan'], 0, ',', '.'); ?></span>
      </div>
    </div>

    <!-- Gaji Bersih -->
    <div class="gaji-bersih-bar">
      <span>GAJI BERSIH</span>
      <div>
        <div class="amount-box">
          Rp &nbsp;&nbsp;&nbsp;<?php echo number_format((float)$item['gaji_bersih'], 0, ',', '.'); ?>
        </div>
        <div style="font-style:italic; font-size:10px; color:#555; margin-top:4px; text-align:center;">
          <?php echo terbilangRupiahDetail($item['gaji_bersih']); ?>
        </div>
      </div>
    </div>

    <?php if (!empty($item['catatan'])) : ?>
      <div class="catatan-box">
        <strong>Catatan:</strong> <?php echo htmlspecialchars($item['catatan']); ?>
      </div>
    <?php endif; ?>

    <!-- Signature -->
    <div class="slip-footer">
      <div class="sig-block">
        <div class="role">Staff Admin,</div>
        <div class="name">Dwi Nur Khasanah</div>
      </div>
    </div>

  </div><!-- /slip-page -->

  <?php if ($print_mode) : ?>
    <script>
      window.onload = function() {
        window.print();
      };
    </script>
  <?php endif; ?>

</body>

</html>