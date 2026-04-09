<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Print ID Card - Ryan Catering</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      background-color: #e8eaf0;
      padding: 20px;
      margin: 0;
    }

    .page-header {
      text-align: center;
      margin-bottom: 24px;
      padding-bottom: 14px;
      border-bottom: 2px solid #333;
    }

    .page-header h1 {
      margin: 0;
      font-size: 22px;
      font-weight: bold;
    }

    .page-header p {
      margin: 4px 0 0;
      color: #666;
      font-size: 13px;
    }

    .no-print {
      text-align: right;
      margin-bottom: 16px;
    }

    .no-print button {
      padding: 8px 18px;
      margin-left: 8px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .btn-print {
      background: #0d6efd;
      color: #fff;
    }

    .btn-close2 {
      background: #6c757d;
      color: #fff;
    }

    .btn-pdf {
      background: #dc3545;
      color: #fff;
    }

    .btn-pdf:disabled {
      opacity: 0.65;
      cursor: not-allowed;
    }

    /* ── GRID ── */
    .cards-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 18px;
      justify-content: flex-start;
    }

    /* ── SINGLE ID CARD ── */
    .id-card {
      /* Portrait ATM proportions: 54mm × 85.6mm  ≈ 1 : 1.585 */
      width: 210px;
      height: 333px;
      position: relative;
      background-image: url('<?php echo base_url("uploads/idcard/IdCardRyanCateringblank.jpg"); ?>');
      background-size: 100% 100%;
      background-repeat: no-repeat;
      border-radius: 8px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, .35);
      overflow: hidden;
      break-inside: avoid;
    }

    /* ── DATA OVERLAY ── positioned with % to mirror V_IdCard.php ── */
    .ic-nip {
      position: absolute;
      top: 18%;
      left: 50%;
      transform: translateX(-50%);
      width: 86%;
      text-align: center;
      color: #fff;
      font-size: 0.72rem;
      letter-spacing: 0.03em;
      text-shadow: 0 1px 3px rgba(0, 0, 0, .5);
    }

    .ic-nama {
      position: absolute;
      top: 27%;
      left: 50%;
      transform: translateX(-50%);
      width: 86%;
      text-align: center;
      color: #fff;
      font-size: 0.82rem;
      font-weight: 700;
      line-height: 1.15;
      word-wrap: break-word;
      text-shadow: 0 1px 4px rgba(0, 0, 0, .45);
    }

    .ic-jabatan {
      position: absolute;
      top: 39%;
      left: 50%;
      transform: translateX(-50%);
      width: 86%;
      text-align: center;
      color: #fff;
      font-size: 0.68rem;
      font-style: italic;
      text-shadow: 0 1px 3px rgba(0, 0, 0, .4);
    }

    .ic-qr {
      position: absolute;
      top: 47%;
      left: 50%;
      transform: translateX(-50%);
      width: 56%;
    }

    .ic-qr img {
      width: 100%;
      height: auto;
      border-radius: 6px;
      background: #fff;
      padding: 4px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .4);
      display: block;
    }

    /* ── FOOTER INFO ── */
    .no-print-footer {
      text-align: center;
      margin-top: 28px;
      padding-top: 14px;
      border-top: 1px solid #ccc;
      color: #777;
      font-size: 13px;
    }

    /* ── PRINT OVERRIDES ── */
    @media print {
      body {
        background: #fff;
        padding: 6mm;
      }

      .no-print,
      .no-print-footer {
        display: none;
      }

      .page-header {
        border-bottom: 1pt solid #000;
        margin-bottom: 5mm;
      }

      .cards-grid {
        gap: 5mm;
      }

      .id-card {
        width: 54mm;
        height: 85.6mm;
        box-shadow: none;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .ic-nip {
        font-size: 6.5pt;
      }

      .ic-nama {
        font-size: 7.5pt;
      }

      .ic-jabatan {
        font-size: 6pt;
      }
    }
  </style>
</head>

<body>
  <div class="page-header">
    <h1>RYAN CATERING</h1>
    <p>ID Card Karyawan</p>
  </div>

  <div class="no-print">
    <button class="btn-print" onclick="window.print()">&#128438; Print ID Card</button>
    <button class="btn-pdf" id="btnDownloadPdf" onclick="downloadPDF()">&#128196; Download PDF</button>
    <button class="btn-close2" onclick="window.close()">Tutup</button>
  </div>

  <div class="cards-grid">
    <?php if (!empty($karyawans)) : ?>
      <?php foreach ($karyawans as $karyawan) : ?>
        <?php if (!empty($karyawan['qr_code'])) : ?>
          <div class="id-card">
            <div class="ic-nip"><?php echo htmlspecialchars($karyawan['nip'] ?? '-'); ?></div>
            <div class="ic-nama"><?php echo strtoupper(htmlspecialchars($karyawan['nama'])); ?></div>
            <?php if (!empty($karyawan['jabatan'])) : ?>
              <div class="ic-jabatan"><?php echo htmlspecialchars($karyawan['jabatan']); ?></div>
            <?php endif; ?>
            <div class="ic-qr">
              <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?php echo urlencode($karyawan['qr_code']); ?>" alt="QR <?php echo htmlspecialchars($karyawan['nama']); ?>" crossorigin="anonymous">
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php else : ?>
      <p style="color:#888;">Tidak ada data karyawan untuk dicetak.</p>
    <?php endif; ?>
  </div>

  <div class="no-print-footer">
    Total: <?php echo count($karyawans); ?> karyawan &nbsp;|&nbsp;
    Dicetak: <?php echo date('d F Y, H:i'); ?>
  </div>
  <!-- Libraries for PDF generation -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

  <script>
    async function downloadPDF() {
      const btn = document.getElementById('btnDownloadPdf');
      const originalText = btn.innerHTML;
      btn.disabled = true;

      try {
        const {
          jsPDF
        } = window.jspdf;
        const cards = Array.from(document.querySelectorAll('.id-card'));
        if (!cards.length) {
          alert('Tidak ada ID card untuk diunduh.');
          return;
        }

        // A4 di 96dpi = 794 × 1123px (skala 1:1 dengan mm di PDF)
        const A4_W = 794,
          A4_H = 1123;
        const MARGIN = 38; // ~10mm
        const GAP = 15; // ~4mm antar kartu
        const NATIVE_W = 210,
          NATIVE_H = 333; // ukuran CSS kartu di layar

        // Hitung kolom & baris yang muat dalam A4
        const COLS = Math.floor((A4_W - 2 * MARGIN + GAP) / (NATIVE_W + GAP)); // 3
        const ROWS = Math.floor((A4_H - 2 * MARGIN + GAP) / (NATIVE_H + GAP)); // 3
        const PER_PAGE = COLS * ROWS; // 9 kartu per halaman

        const totalPages = Math.ceil(cards.length / PER_PAGE);
        const pdf = new jsPDF({
          orientation: 'portrait',
          unit: 'mm',
          format: 'a4'
        });

        // Buat container berukuran persis A4 (tersembunyi di luar viewport)
        const pageDiv = document.createElement('div');
        pageDiv.style.cssText = [
          'position:fixed', 'left:-9999px', 'top:0', 'z-index:9999',
          'width:' + A4_W + 'px', 'height:' + A4_H + 'px',
          'background:#e8eaf0', 'overflow:hidden', 'box-sizing:border-box',
          'display:flex', 'align-items:flex-start', 'justify-content:center',
          'padding:' + MARGIN + 'px'
        ].join(';');

        const gridDiv = document.createElement('div');
        gridDiv.style.cssText = [
          'display:grid',
          'grid-template-columns:repeat(' + COLS + ',' + NATIVE_W + 'px)',
          'gap:' + GAP + 'px',
          'align-content:start'
        ].join(';');

        pageDiv.appendChild(gridDiv);
        document.body.appendChild(pageDiv);

        for (let p = 0; p < totalPages; p++) {
          btn.innerHTML = '&#9203; Halaman ' + (p + 1) + '/' + totalPages + '...';
          gridDiv.innerHTML = '';

          const start = p * PER_PAGE;
          const end = Math.min(start + PER_PAGE, cards.length);

          for (let i = start; i < end; i++) {
            const clone = cards[i].cloneNode(true);
            clone.style.width = NATIVE_W + 'px';
            clone.style.height = NATIVE_H + 'px';
            clone.style.flexShrink = '0';
            gridDiv.appendChild(clone);
          }

          // Tunggu gambar QR selesai dimuat
          await Promise.all(
            Array.from(gridDiv.querySelectorAll('img')).map(img => {
              if (img.complete && img.naturalWidth > 0) return Promise.resolve();
              return new Promise(r => {
                img.onload = r;
                img.onerror = r;
                setTimeout(r, 8000);
              });
            })
          );
          await new Promise(r => setTimeout(r, 150)); // beri waktu render

          const canvas = await html2canvas(pageDiv, {
            scale: 2, // 2× → ~192dpi output
            useCORS: true,
            allowTaint: false,
            logging: false,
            width: A4_W,
            height: A4_H
          });

          const imgData = canvas.toDataURL('image/jpeg', 0.92);
          if (p > 0) pdf.addPage();
          // Isi penuh halaman A4 (210×297mm) — rasio container sudah A4
          pdf.addImage(imgData, 'JPEG', 0, 0, 210, 297);
        }

        document.body.removeChild(pageDiv);
        const tanggal = new Date().toISOString().slice(0, 10);
        pdf.save('ID-Card-Karyawan-' + tanggal + '.pdf');
      } catch (err) {
        console.error('Gagal generate PDF:', err);
        alert('Gagal membuat PDF. Pastikan koneksi internet aktif dan coba lagi.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    }
  </script>
</body>

</html>