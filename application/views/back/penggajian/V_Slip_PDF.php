<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
// Template slip gaji khusus untuk PDF (dompdf) - table-based layout
$item = $item ?? [];
$bln_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
list($y, $m) = explode('-', $item['periode'] ?? date('Y-m'));
$label_bulan = $bln_id[(int)$m] . ' ' . $y;
$label_short = $bln_id[(int)$m] . '-' . substr($y, 2);

function rpVal($n)
{
  return 'Rp ' . number_format((float)($n ?? 0), 0, ',', '.');
}
function rpDashVal($n)
{
  return ((float)$n > 0) ? rpVal($n) : '-';
}

// Logo sebagai base64 agar dompdf bisa render
$logoPath = FCPATH . 'file/logo/logo-sm-black.png';
$logoSrc  = '';
if (file_exists($logoPath)) {
  $logoSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
}

// Terbilang
function terbilang($n)
{
  $n = abs(intval($n));
  $kata = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
  if ($n < 12)   return $kata[$n];
  if ($n < 20)   return $kata[$n - 10] . ' Belas';
  if ($n < 100)  return $kata[intval($n / 10)] . ' Puluh' . ($n % 10 ? ' ' . $kata[$n % 10] : '');
  if ($n < 200)  return 'Seratus' . ($n > 100 ? ' ' . terbilang($n - 100) : '');
  if ($n < 1000) return $kata[intval($n / 100)] . ' Ratus' . ($n % 100 ? ' ' . terbilang($n % 100) : '');
  if ($n < 2000) return 'Seribu' . ($n > 1000 ? ' ' . terbilang($n - 1000) : '');
  if ($n < 1000000)    return terbilang(intval($n / 1000)) . ' Ribu' . ($n % 1000 ? ' ' . terbilang($n % 1000) : '');
  if ($n < 1000000000) return terbilang(intval($n / 1000000)) . ' Juta' . ($n % 1000000 ? ' ' . terbilang($n % 1000000) : '');
  return terbilang(intval($n / 1000000000)) . ' Miliar' . ($n % 1000000000 ? ' ' . terbilang($n % 1000000000) : '');
}
function terbilangRupiah($n)
{
  $n = (float)($n ?? 0);
  if ($n == 0) return 'Nol Rupiah';
  return terbilang($n) . ' Rupiah';
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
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

    /* ── Header ── */
    .header-table {
      width: 100%;
      border-bottom: 3px solid #1a1a2e;
      padding-bottom: 12px;
      margin-bottom: 16px;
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
      line-height: 1.5;
    }

    .slip-title {
      font-size: 24px;
      font-weight: 900;
      letter-spacing: 1px;
      color: #1a1a2e;
      text-align: right;
    }

    .slip-period {
      font-size: 11px;
      color: #666;
      text-align: right;
      font-style: italic;
    }

    /* ── Employee Info ── */
    .emp-table {
      width: 100%;
      margin-bottom: 16px;
      border-bottom: 1px solid #e5e7eb;
      padding-bottom: 12px;
    }

    .emp-table td {
      padding: 2px 0;
      font-size: 11px;
    }

    .emp-lbl {
      color: #555;
      width: 120px;
    }

    .emp-sep {
      width: 12px;
    }

    .emp-val {
      font-weight: 600;
    }

    /* ── Gaji Grid ── */
    .gaji-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 0;
    }

    .gaji-table td {
      vertical-align: top;
      padding: 0;
    }

    .section-left {
      width: 50%;
      padding-right: 14px;
      border-right: 1px solid #e5e7eb;
    }

    .section-right {
      width: 50%;
      padding-left: 14px;
    }

    .section-title {
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .5px;
      text-transform: uppercase;
      color: #fff;
      background: #1a1a2e;
      padding: 5px 10px;
      margin-bottom: 6px;
    }

    .item-row {
      width: 100%;
      border-collapse: collapse;
    }

    .item-row td {
      padding: 4px 4px 4px 10px;
      font-size: 10px;
      border-bottom: 1px dashed #e5e7eb;
    }

    .item-name {
      color: #374151;
    }

    .item-amt {
      text-align: right;
      font-weight: 600;
      min-width: 90px;
    }

    .item-amt.dash {
      color: #d1d5db;
    }

    /* ── Total Row ── */
    .total-wrap {
      border-top: 2px solid #1a1a2e;
      margin-top: 12px;
    }

    .total-table {
      width: 100%;
      border-collapse: collapse;
    }

    .total-table td {
      padding: 8px 10px;
      font-size: 11px;
      font-weight: 700;
    }

    .total-left {
      width: 50%;
      border-right: 1px solid #e5e7eb;
    }

    .total-left-label {
      color: #374151;
    }

    .total-left-val {
      text-align: right;
    }

    .total-right {
      width: 50%;
      padding-left: 14px;
    }

    /* ── Gaji Bersih ── */
    .bersih-wrap {
      border-top: 2px solid #1a1a2e;
      border-bottom: 2px solid #1a1a2e;
      margin-top: 2px;
    }

    .bersih-table {
      width: 100%;
      border-collapse: collapse;
    }

    .bersih-table td {
      padding: 10px 10px;
    }

    .bersih-label {
      font-size: 13px;
      font-weight: 900;
      color: #1a1a2e;
      width: 160px;
    }

    .bersih-box {
      border: 2px solid #1a1a2e;
      padding: 8px 16px;
      text-align: center;
      font-size: 15px;
      font-weight: 900;
      color: #1a1a2e;
    }

    .bersih-sign {
      font-size: 10px;
      color: #666;
      text-align: right;
    }

    /* ── Footer ── */
    .footer-table {
      width: 100%;
      margin-top: 24px;
    }

    .footer-table td {
      vertical-align: bottom;
      font-size: 10px;
      color: #555;
    }

    .sign-area {
      text-align: right;
    }

    .sign-name {
      font-size: 12px;
      font-weight: 700;
      color: #1a1a2e;
      border-top: 1px solid #1a1a2e;
      padding-top: 4px;
      margin-top: 40px;
      display: inline-block;
    }

    .catatan-box {
      background: #f9fafb;
      border-left: 3px solid #4a6cf7;
      padding: 8px 10px;
      font-size: 10px;
      color: #555;
      margin-top: 12px;
    }
  </style>
</head>

<body>
  <div class="page">

    <!-- ── HEADER ── -->
    <table class="header-table" cellpadding="0" cellspacing="0">
      <tr>
        <td style="vertical-align:top; width:60%;">
          <table cellpadding="0" cellspacing="0">
            <tr>
              <?php if ($logoSrc) : ?>
                <td style="vertical-align:top; padding-right:12px;">
                  <img src="<?php echo $logoSrc; ?>" alt="Logo" style="height:52px; width:auto;">
                </td>
              <?php endif; ?>
              <td style="vertical-align:top;">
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
        <td style="vertical-align:top; text-align:right;">
          <div class="slip-title">SLIP GAJI</div>
          <div class="slip-period"><?php echo $label_bulan; ?></div>
        </td>
      </tr>
    </table>

    <!-- ── EMPLOYEE INFO ── -->
    <table class="emp-table" cellpadding="0" cellspacing="0">
      <tr>
        <td style="width:50%; vertical-align:top; padding-right:20px;">
          <table cellpadding="0" cellspacing="0" style="width:100%;">
            <tr>
              <td class="emp-lbl">NIK</td>
              <td class="emp-sep">:</td>
              <td class="emp-val"><?php echo htmlspecialchars($item['nip'] ?? '-'); ?></td>
            </tr>
            <tr>
              <td class="emp-lbl">Nama Karyawan</td>
              <td class="emp-sep">:</td>
              <td class="emp-val"><?php echo htmlspecialchars($item['nama'] ?? '-'); ?></td>
            </tr>
          </table>
        </td>
        <td style="width:50%; vertical-align:top;">
          <table cellpadding="0" cellspacing="0" style="width:100%;">
            <tr>
              <td class="emp-lbl">Jabatan</td>
              <td class="emp-sep">:</td>
              <td class="emp-val"><?php echo htmlspecialchars($item['jabatan'] ?? '-'); ?></td>
            </tr>
            <tr>
              <td class="emp-lbl">Periode</td>
              <td class="emp-sep">:</td>
              <td class="emp-val"><?php echo $label_bulan; ?></td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <!-- ── PENDAPATAN & POTONGAN ── -->
    <table class="gaji-table" cellpadding="0" cellspacing="0">
      <tr>
        <!-- PENDAPATAN -->
        <td class="section-left">
          <div class="section-title">PENDAPATAN</div>
          <table class="item-row" cellpadding="0" cellspacing="0">
            <tr>
              <td class="item-name">- GAJI POKOK</td>
              <td class="item-amt"><?php echo rpVal($item['gaji_pokok']); ?></td>
            </tr>
            <tr>
              <td class="item-name">- LEMBUR</td>
              <td class="item-amt <?php echo (float)$item['lembur'] > 0 ? '' : 'dash'; ?>"><?php echo rpDashVal($item['lembur']); ?></td>
            </tr>
            <tr>
              <td class="item-name">- THR</td>
              <td class="item-amt <?php echo (float)$item['thr'] > 0 ? '' : 'dash'; ?>"><?php echo rpDashVal($item['thr']); ?></td>
            </tr>
            <?php if ((float)($item['pendapatan_lain'] ?? 0) > 0) : ?>
              <tr>
                <td class="item-name">- LAIN-LAIN</td>
                <td class="item-amt"><?php echo rpVal($item['pendapatan_lain']); ?></td>
              </tr>
            <?php else : ?>
              <tr>
                <td class="item-name" style="color:#d1d5db;">- -</td>
                <td class="item-amt dash">Rp -</td>
              </tr>
              <tr>
                <td class="item-name" style="color:#d1d5db;">- -</td>
                <td class="item-amt dash">Rp -</td>
              </tr>
            <?php endif; ?>
          </table>
        </td>
        <!-- POTONGAN -->
        <td class="section-right">
          <div class="section-title">POTONGAN</div>
          <table class="item-row" cellpadding="0" cellspacing="0">
            <tr>
              <td class="item-name">- BPJS KETENAGAKERJAAN</td>
              <td class="item-amt <?php echo (float)$item['potongan_bpjs'] > 0 ? '' : 'dash'; ?>"><?php echo rpDashVal($item['potongan_bpjs']); ?></td>
            </tr>
            <tr>
              <td class="item-name">- IJIN/SAKIT/TELAT</td>
              <td class="item-amt <?php echo (float)$item['potongan_ijin_sakit'] > 0 ? '' : 'dash'; ?>"><?php echo rpDashVal($item['potongan_ijin_sakit']); ?></td>
            </tr>
            <tr>
              <td class="item-name">- KASBON</td>
              <td class="item-amt <?php echo (float)$item['potongan_kasbon'] > 0 ? '' : 'dash'; ?>"><?php echo rpDashVal($item['potongan_kasbon']); ?></td>
            </tr>
            <tr>
              <td class="item-name">- POIN</td>
              <td class="item-amt <?php echo (float)$item['potongan_poin'] > 0 ? '' : 'dash'; ?>"><?php echo rpDashVal($item['potongan_poin']); ?></td>
            </tr>
            <?php if ((float)($item['potongan_lain'] ?? 0) > 0) : ?>
              <tr>
                <td class="item-name">- LAIN-LAIN</td>
                <td class="item-amt"><?php echo rpVal($item['potongan_lain']); ?></td>
              </tr>
            <?php else : ?>
              <tr>
                <td class="item-name" style="color:#d1d5db;">- -</td>
                <td class="item-amt dash">Rp -</td>
              </tr>
            <?php endif; ?>
          </table>
        </td>
      </tr>
    </table>

    <!-- ── TOTAL ── -->
    <div class="total-wrap">
      <table class="total-table" cellpadding="0" cellspacing="0">
        <tr>
          <td class="total-left">
            <table cellpadding="0" cellspacing="0" style="width:100%;">
              <tr>
                <td class="total-left-label">JUMLAH PENDAPATAN</td>
                <td class="total-left-val">Rp &nbsp;&nbsp;<?php echo number_format((float)$item['total_pendapatan'], 0, ',', '.'); ?></td>
              </tr>
            </table>
          </td>
          <td class="total-right">
            <table cellpadding="0" cellspacing="0" style="width:100%;">
              <tr>
                <td style="font-weight:700; color:#374151;">JUMLAH POTONGAN</td>
                <td style="text-align:right; font-weight:700;">Rp &nbsp;&nbsp;<?php echo number_format((float)$item['total_potongan'], 0, ',', '.'); ?></td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </div>

    <!-- ── GAJI BERSIH ── -->
    <div class="bersih-wrap">
      <table class="bersih-table" cellpadding="0" cellspacing="0">
        <tr>
          <td class="bersih-label">GAJI BERSIH</td>
          <td>
            <div class="bersih-box">Rp &nbsp;&nbsp;<?php echo number_format((float)$item['gaji_bersih'], 0, ',', '.'); ?></div>
            <div style="font-style:italic; font-size:10px; color:#374151; margin-top:5px; padding-left:4px;">
              <?php echo terbilangRupiah($item['gaji_bersih']); ?>
            </div>
          </td>
        </tr>
      </table>
    </div>

    <?php if (!empty($item['catatan'])) : ?>
      <div class="catatan-box">
        <strong>Catatan:</strong> <?php echo htmlspecialchars($item['catatan']); ?>
      </div>
    <?php endif; ?>

    <!-- ── TANDA TANGAN ── -->
    <table class="footer-table" cellpadding="0" cellspacing="0">
      <tr>
        <td style="width:50%; color:#aaa; font-size:9px; vertical-align:bottom;">
          Dokumen ini digenerate otomatis oleh sistem penggajian PT. Ryan Catering
        </td>
        <td class="sign-area">
          Staff Admin,<br>
          <span class="sign-name"><?php echo htmlspecialchars($item['admin_name'] ?? 'Dwi Nur Khasanah'); ?></span>
        </td>
      </tr>
    </table>

  </div>
</body>

</html>