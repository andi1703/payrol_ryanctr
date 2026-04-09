<?php
// Simple ID Card view. Expects variables via GET or via the controller:
// nama, jabatan, nip, qr (qr data string)
$nama = isset($nama) ? $nama : (isset($_GET['nama']) ? $_GET['nama'] : '-');
$jabatan = isset($jabatan) ? $jabatan : (isset($_GET['jabatan']) ? $_GET['jabatan'] : '-');
$nip = isset($nip) ? $nip : (isset($_GET['nip']) ? $_GET['nip'] : '-');
$qr = isset($qr) ? $qr : (isset($_GET['qr']) ? $_GET['qr'] : $nip);
$template = base_url('uploads/idcard/IdCardRyanCateringblank.jpg');
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ID Card - <?php echo htmlspecialchars($nama); ?></title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: #f4f6f9
    }

    .wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-bottom: 70px;
      /* space for fixed controls */
    }

    /* outer box sized to the SCALED preview so no dead white space */
    #previewBox {
      overflow: hidden;
      line-height: 0;
    }

    /* card will be sized by JS to match template image aspect ratio */
    .id-card {
      position: relative;
      background-image: url('<?php echo $template; ?>');
      background-size: 100% 100%;
      background-repeat: no-repeat;
      background-position: center top;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
      overflow: visible
    }

    .id-content {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      color: #fff;
      text-align: center;
      pointer-events: none
    }

    /* Position elements using percentages so they scale with the template */
    .nip {
      position: absolute;
      top: 18%;
      left: 50%;
      transform: translateX(-50%);
      font-size: 2rem;
      letter-spacing: 0.04em;
      opacity: 1;
      pointer-events: none;
      width: 86%;
      text-shadow: 0 1px 3px rgba(0, 0, 0, .4);
    }

    .nama {
      position: absolute;
      top: 27%;
      left: 50%;
      transform: translateX(-50%);
      font-size: 3rem;
      font-weight: 700;
      line-height: 1.1;
      width: 86%;
      word-wrap: break-word;
      pointer-events: none;
      text-shadow: 0 1px 4px rgba(0, 0, 0, .35);
    }

    .jabatan {
      position: absolute;
      top: 39%;
      left: 50%;
      transform: translateX(-50%);
      font-size: 1.5rem;
      font-style: italic;
      pointer-events: none;
      width: 86%;
      text-shadow: 0 1px 3px rgba(0, 0, 0, .3);
    }

    /* Large centred QR – matching reference image */
    .qr-wrap {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      top: 47%;
      width: 56%;
      height: auto
    }

    .qr-wrap img {
      width: 100%;
      height: auto;
      border-radius: 10px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, .45);
      background: #fff;
      padding: 8px
    }

    .controls {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: center;
      gap: 12px;
      padding: 12px 0;
      background: rgba(244, 246, 249, 0.95);
      box-shadow: 0 -2px 8px rgba(0, 0, 0, .1);
      z-index: 999;
    }

    .btn {
      display: inline-block;
      padding: 8px 12px;
      background: #0d6efd;
      color: #fff;
      border-radius: 4px;
      text-decoration: none
    }

    .btn.secondary {
      background: #6c757d
    }

    /* ensure text wraps cleanly */
    .nama,
    .nip,
    .jabatan {
      overflow-wrap: break-word
    }
  </style>
</head>

<body>
  <div class="wrap">
    <div id="previewBox">
      <div id="cardPreview" style="transform-origin:top left;display:inline-block;">
        <div id="card" class="id-card" style="width:300px;height:420px;">
          <div class="id-content">
            <div class="nip" id="nipText"><?php echo htmlspecialchars($nip); ?></div>
            <div class="nama" id="namaText"><?php echo htmlspecialchars($nama); ?></div>
            <div class="jabatan" id="jabatanText"><?php echo htmlspecialchars($jabatan); ?></div>
            <div class="qr-wrap"><img id="qrImg" src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?php echo urlencode($qr); ?>" alt="QR"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="controls">
      <a class="btn" id="downloadBtn" href="#" onclick="downloadCard();return false;">&#11123; Download PNG</a>
      <a class="btn secondary" href="javascript:window.print()">&#128438; Print</a>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script>
    // adjust card to match template image natural size (but limit max width for screen)
    (function() {
      var tpl = '<?php echo $template; ?>';
      var img = new Image();
      img.onload = function() {
        var w = img.naturalWidth,
          h = img.naturalHeight;
        // set card to natural template size (so downloaded canvas matches template)
        var card = document.getElementById('card');
        card.style.width = w + 'px';
        card.style.height = h + 'px';
        card.style.backgroundImage = 'url("' + tpl + '")';

        // compute preview scale so it fits on screen
        var maxW = 420,
          maxH = 660;
        var previewScale = Math.min(1, maxW / w, maxH / h);
        var preview = document.getElementById('cardPreview');
        preview.style.width = w + 'px';
        preview.style.height = h + 'px';
        preview.style.transform = "scale(" + previewScale + ")";
        // shrink the outer box to the visually scaled size so buttons are not pushed off screen
        var box = document.getElementById('previewBox');
        box.style.width = Math.round(w * previewScale) + 'px';
        box.style.height = Math.round(h * previewScale) + 'px';
      };
      img.onerror = function() {
        // fallback: leave default size
      };
      img.src = tpl + '?_=' + Date.now();
    })();

    function downloadCard() {
      var preview = document.getElementById('cardPreview');
      var wasTransform = preview.style.transform || '';
      preview.style.transform = "none";
      var el = document.getElementById('card');
      html2canvas(el, {
        backgroundColor: null,
        scale: 2,
        useCORS: true,
        allowTaint: false
      }).then(function(canvas) {
        var a = document.createElement('a');
        a.href = canvas.toDataURL('image/png');
        a.download = 'idcard_<?php echo preg_replace('/[^A-Za-z0-9]/', '_', $nip); ?>.png';
        a.click();
      }).catch(function(err) {
        console.error(err);
        alert("Gagal mengenerate gambar. Cek console untuk detail.");
      }).finally(function() {
        preview.style.transform = wasTransform;
      });
    }
  </script>
</body>

</html>