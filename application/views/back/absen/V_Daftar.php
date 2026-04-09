<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="page-heading">
  <h3>Daftar Absensi</h3>
</div>

<div class="page-content">
  <section class="section">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="tblAbsensi" class="table table-striped table-hover" style="width:100%">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  const BASE_URL = '<?php echo base_url(); ?>';

  $(document).ready(function() {
    const today = new Date().toISOString().slice(0,10);

    $('#tblAbsensi').DataTable({
      ajax: {
        url: BASE_URL + 'Back_Absen/laporan_harian',
        data: { tanggal: today },
        dataSrc: function(json) {
          if (json && json.status === 'success') return json.data;
          return [];
        }
      },
      columns: [
        { data: null, render: function(data,type,row,meta){return meta.row+1;} },
        { data: 'nama_karyawan', defaultContent: '' },
        { data: 'nik', defaultContent: '' },
        { data: 'tanggal', defaultContent: '' },
        { data: 'jam_scan_masuk', defaultContent: '' },
        { data: 'jam_scan_pulang', defaultContent: '' },
        { data: 'status_kehadiran', defaultContent: '' },
        { data: 'keterangan_lengkap', defaultContent: '' }
      ],
      order: [[3, 'desc']],
      pageLength: 25
    });
  });
</script>
