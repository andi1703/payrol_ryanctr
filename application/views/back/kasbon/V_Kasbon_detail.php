<!DOCTYPE html>
<html lang="id">

<head>
  <?php $this->load->view('back_partial/title-meta');
  $this->load->view('back_partial/head-css'); ?>
  <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  <style>
    .info-label {
      color: #6c757d;
      font-size: 12px;
      font-weight: 600;
    }

    .info-value {
      font-size: 14px;
      font-weight: 700;
    }

    .badge-aktif {
      background: #22c55e;
    }

    .badge-lunas {
      background: #64748b;
    }

    .tbl-log th {
      background: #f1f5f9;
      font-size: 12px;
    }

    .tbl-log td {
      font-size: 13px;
      vertical-align: middle;
    }

    .progress {
      height: 10px;
      border-radius: 6px;
    }
  </style>
</head>

<body data-sidebar="dark" data-layout="vertical">
  <div id="layout-wrapper">
    <?php $this->load->view('back_partial/topbar');
    $this->load->view('back_partial/sidebar'); ?>

    <div class="main-content">
      <div class="page-content">
        <div class="container-fluid">

          <!-- Breadcrumb -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="mb-0 font-size-18">Detail Kasbon</h4>
                  <p class="mb-0 text-muted"><?php echo htmlspecialchars($kasbon['nama_karyawan']); ?></p>
                </div>
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="<?php echo base_url('Back_Kasbon'); ?>">Kasbon</a></li>
                  <li class="breadcrumb-item active">Detail</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Info Kasbon -->
            <div class="col-md-5">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0"><i class="bx bx-money me-1"></i>Info Kasbon</h5>
                  <span class="badge badge-<?php echo $kasbon['status']; ?>">
                    <?php echo strtoupper($kasbon['status']); ?>
                  </span>
                </div>
                <div class="card-body">
                  <?php
                  $bayar = $kasbon['tenor'] - $kasbon['sisa_termin'];
                  $pct   = $kasbon['tenor'] > 0 ? round($bayar / $kasbon['tenor'] * 100) : 0;
                  ?>
                  <div class="row g-3">
                    <div class="col-6">
                      <div class="info-label">Karyawan</div>
                      <div class="info-value"><?php echo htmlspecialchars($kasbon['nama_karyawan']); ?></div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">NIP</div>
                      <div class="info-value"><?php echo htmlspecialchars($kasbon['nip'] ?: '-'); ?></div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">Tanggal Pinjam</div>
                      <div class="info-value"><?php echo date('d M Y', strtotime($kasbon['tanggal'])); ?></div>
                    </div>
                    <?php $satuan = (isset($kasbon['jenis_cicilan']) && $kasbon['jenis_cicilan'] === 'mingguan') ? 'Minggu' : 'Bulan'; ?>
                    <div class="col-6">
                      <div class="info-label">Tenor</div>
                      <div class="info-value"><?php echo $kasbon['tenor']; ?> <?php echo $satuan; ?></div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">Jenis Cicilan</div>
                      <div class="info-value">
                        <?php if (isset($kasbon['jenis_cicilan']) && $kasbon['jenis_cicilan'] === 'mingguan') : ?>
                          <span class="badge bg-info">Mingguan</span>
                        <?php else : ?>
                          <span class="badge bg-secondary">Bulanan</span>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">Total Pinjaman</div>
                      <div class="info-value text-primary">Rp <?php echo number_format($kasbon['jumlah'], 0, ',', '.'); ?></div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">Cicilan/<?php echo $satuan; ?></div>
                      <div class="info-value text-warning">Rp <?php echo number_format($kasbon['cicilan'], 0, ',', '.'); ?></div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">Sisa Saldo</div>
                      <div class="info-value text-danger">Rp <?php echo number_format($kasbon['sisa'], 0, ',', '.'); ?></div>
                    </div>
                    <div class="col-6">
                      <div class="info-label">Sisa Cicilan</div>
                      <div class="info-value"><?php echo $kasbon['sisa_termin']; ?> <?php echo $satuan; ?></div>
                    </div>
                    <div class="col-12">
                      <div class="info-label mb-1">Progress Cicilan (<?php echo $bayar; ?>/<?php echo $kasbon['tenor']; ?> <?php echo strtolower($satuan); ?>)</div>
                      <div class="progress">
                        <div class="progress-bar bg-success" style="width:<?php echo $pct; ?>%"></div>
                      </div>
                      <small class="text-muted"><?php echo $pct; ?>% selesai</small>
                    </div>
                    <?php if ($kasbon['keterangan']) : ?>
                      <div class="col-12">
                        <div class="info-label">Keterangan</div>
                        <div class="info-value"><?php echo htmlspecialchars($kasbon['keterangan']); ?></div>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="mt-3 d-flex gap-2 flex-wrap">
                    <a href="<?php echo base_url('Back_Kasbon'); ?>" class="btn btn-secondary btn-sm">
                      <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                    <?php if ($kasbon['status'] === 'aktif') : ?>
                      <a href="<?php echo base_url('Back_Kasbon/form?id=' . $kasbon['id']); ?>" class="btn btn-warning btn-sm">
                        <i class="bx bx-edit me-1"></i>Edit
                      </a>
                      <button type="button" class="btn btn-success btn-sm" onclick="buka_modal_bayar()">
                        <i class="bx bx-credit-card me-1"></i>Bayar Cicilan
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Riwayat Cicilan -->
            <div class="col-md-7">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0"><i class="bx bx-list-ul me-1"></i>Riwayat Potongan Gaji</h5>
                </div>
                <div class="card-body p-2">
                  <?php if (empty($log)) : ?>
                    <div class="text-center text-muted py-4">Belum ada cicilan yang diproses</div>
                  <?php else : ?>
                    <div class="table-responsive">
                      <table class="table table-sm table-bordered tbl-log mb-0">
                        <thead>
                          <tr>
                            <th>Cicilan Ke-</th>
                            <th>Periode</th>
                            <th>Nominal Potong</th>
                            <th>Sisa Setelah</th>
                            <th>Tanggal Proses</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($log as $l) : ?>
                            <tr>
                              <td class="text-center fw-bold"><?php echo $l['cicilan_ke']; ?></td>
                              <td><?php echo $l['periode']; ?></td>
                              <td class="text-danger fw-bold">Rp <?php echo number_format($l['nominal'], 0, ',', '.'); ?></td>
                              <td>Rp <?php echo number_format($l['sisa_setelah'], 0, ',', '.'); ?></td>
                              <td><?php echo date('d M Y', strtotime($l['created_at'])); ?></td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                          <tr class="table-secondary fw-bold">
                            <td colspan="2" class="text-end">Total Terpotong:</td>
                            <td class="text-danger">
                              Rp <?php echo number_format(array_sum(array_column($log, 'nominal')), 0, ',', '.'); ?>
                            </td>
                            <td colspan="2"></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <?php $this->load->view('back_partial/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('back_partial/vendor-scripts'); ?>

  <!-- Modal Bayar Cicilan -->
  <div class="modal fade" id="modalBayar" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bx bx-credit-card me-1"></i>Bayar Cicilan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php
          $satuan_js = (isset($kasbon['jenis_cicilan']) && $kasbon['jenis_cicilan'] === 'mingguan') ? 'Minggu' : 'Bulan';
          $cicilan_ke_berikut = ($kasbon['tenor'] - $kasbon['sisa_termin']) + 1;
          ?>
          <div class="alert alert-info mb-3">
            <div class="fw-bold">Cicilan ke-<?php echo $cicilan_ke_berikut; ?> dari <?php echo $kasbon['tenor']; ?></div>
            <div>Nominal: <strong>Rp <?php echo number_format($kasbon['cicilan'], 0, ',', '.'); ?></strong>/<?php echo strtolower($satuan_js); ?></div>
            <div>Sisa setelah bayar: <strong>Rp <?php echo number_format(max($kasbon['sisa'] - $kasbon['cicilan'], 0), 0, ',', '.'); ?></strong></div>
          </div>

          <div class="mb-3">
            <?php if (isset($kasbon['jenis_cicilan']) && $kasbon['jenis_cicilan'] === 'mingguan') : ?>
              <label class="form-label fw-bold">Tanggal Bayar (Senin minggu ini) <span class="text-danger">*</span></label>
              <input type="date" id="inp-periode-bayar" class="form-control">
              <small class="text-muted">Gunakan tanggal Senin sebagai penanda minggu pembayaran</small>
            <?php else : ?>
              <label class="form-label fw-bold">Periode Bayar (Bulan) <span class="text-danger">*</span></label>
              <input type="month" id="inp-periode-bayar" class="form-control">
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Catatan</label>
            <input type="text" id="inp-catatan-bayar" class="form-control" placeholder="Opsional...">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-success" onclick="proses_bayar()">
            <i class="bx bx-check me-1"></i>Proses Bayar
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>
  <script>
    const BASE_DETAIL = '<?php echo base_url(); ?>';
    const KASBON_ID = <?php echo (int)$kasbon['id']; ?>;
    const ID_KARYAWAN = <?php echo (int)$kasbon['id_karyawan']; ?>;
    const JENIS_CICILAN = '<?php echo isset($kasbon['jenis_cicilan']) ? $kasbon['jenis_cicilan'] : 'bulanan'; ?>';

    function buka_modal_bayar() {
      // Default: hari ini
      var today = new Date().toISOString().slice(0, 10);
      var bulanIni = today.slice(0, 7);
      if (JENIS_CICILAN === 'mingguan') {
        // Cari Senin minggu ini
        var d = new Date();
        var day = d.getDay();
        var diff = day === 0 ? -6 : 1 - day;
        d.setDate(d.getDate() + diff);
        $('#inp-periode-bayar').val(d.toISOString().slice(0, 10));
      } else {
        $('#inp-periode-bayar').val(bulanIni);
      }
      $('#inp-catatan-bayar').val('');
      $('#modalBayar').modal('show');
    }

    function proses_bayar() {
      var periode = $('#inp-periode-bayar').val();
      var catatan = $('#inp-catatan-bayar').val();

      if (!periode) {
        Swal.fire('Peringatan', 'Periode bayar harus diisi', 'warning');
        return;
      }

      Swal.fire({
        title: 'Proses Pembayaran?',
        html: 'Cicilan akan dicatat dan saldo kasbon dikurangi.<br>Pastikan sudah sesuai.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Proses',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#22c55e',
        cancelButtonColor: '#6c757d'
      }).then(function(result) {
        if (!result.isConfirmed) return;

        $.ajax({
          url: BASE_DETAIL + 'Back_Kasbon/bayar_cicilan',
          type: 'POST',
          data: {
            id_kasbon: KASBON_ID,
            id_karyawan: ID_KARYAWAN,
            periode: periode,
            catatan: catatan
          },
          dataType: 'json',
          success: function(res) {
            if (res.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: res.message,
                timer: 1800,
                showConfirmButton: false
              }).then(function() {
                location.reload();
              });
            } else {
              Swal.fire('Gagal!', res.message, 'error');
            }
          },
          error: function() {
            Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
          }
        });
      });
    }
  </script>
</body>

</html>