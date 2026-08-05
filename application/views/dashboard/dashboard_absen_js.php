<script>
  $(function() {
    let chartInstance = null;
    let pieChartInstance = null;
    var showAllRows = false;
    var showLimit = 10;
    var _totalKaryawan = 0;

    // ── Helpers ─────────────────────────────────────────────
    function formatTime(raw) {
      if (!raw || raw === '-') return '-';
      var parts = String(raw).split(' ');
      var t = parts[1] || parts[0] || '';
      return t ? t.substring(0, 5) : '-';
    }

    function kategoriLabel(row) {
      var k = row.kategori_absen || '';
      if (k === 'backup') return '<span class="badge bg-warning  text-dark" style="font-size:10px;">Backup</span>';
      if (k === 'lembur') return '<span class="badge bg-info     text-white" style="font-size:10px;">Overtime</span>';
      return '<span class="badge bg-success text-white" style="font-size:10px;">Regular</span>';
    }

    function statusLabel(row) {
      var k = row.kategori_absen || '';
      var sk = row.status_kehadiran || '';
      if (k === 'ijin' || sk === 'ijin') return '<span class="badge bg-warning text-dark"  style="font-size:10px;">Ijin</span>';
      if (k === 'sakit' || sk === 'sakit') return '<span class="badge bg-danger text-white"  style="font-size:10px;">Sakit</span>';
      if (k === 'cuti' || sk === 'cuti') return '<span class="badge bg-secondary text-white" style="font-size:10px;">Cuti</span>';
      var t = parseInt(row.durasi_keterlambatan || row.durasi_menit || 0);
      if (t > 0) {
        var jam = Math.floor(t / 60),
          mnt = t % 60;
        var dur = jam > 0 ? (jam + 'j' + (mnt > 0 ? ' ' + mnt + 'mnt' : '')) : (mnt + ' Menit');
        var cls = t >= 30 ? 'bg-danger text-white' : 'bg-warning text-dark';
        return '<span class="badge ' + cls + '" style="font-size:10px;line-height:1.5;">TELAT<br><small style="font-weight:400;">' + dur + '</small></span>';
      }
      return '<span class="badge bg-success text-white" style="font-size:10px;">HADIR</span>';
    }

    // ── Absen renderer (sorted by arrival, jabatan under name) ──
    function renderAbsenGrouped(rows, showAll) {
      if (!rows || !rows.length) {
        $('#absen_table').html('<div class="text-center text-muted py-3">Tidak ada data</div>');
        return;
      }

      var displayRows = showAll ? rows : rows.slice(0, showLimit);

      var html = '<div class="table-responsive"><table class="table table-sm table-hover mb-0" style="font-size:12px;">' +
        '<thead class="table-light" style="position:sticky;top:0;z-index:2;"><tr>' +
        '<th>NAMA</th><th style="white-space:nowrap;">MASUK</th><th style="white-space:nowrap;">PULANG</th>' +
        '<th>KATEGORI</th><th>STATUS</th>' +
        '</tr></thead><tbody>';

      $.each(displayRows, function(i, row) {
        var nama = row.nama_karyawan || row.nama || '-';
        var jabatan = row.nama_jabatan || row.jabatan || '';
        var isNonScan = ['ijin', 'sakit', 'cuti'].indexOf(row.kategori_absen || '') !== -1 || ['ijin', 'sakit', 'cuti'].indexOf(row.status_kehadiran || '') !== -1;
        var jamMasuk = isNonScan ? '<span class="text-muted">-</span>' : formatTime(row.jam_scan_masuk);
        var jamPulang = isNonScan ? '<span class="text-muted">-</span>' :
          (row.jam_scan_pulang ? formatTime(row.jam_scan_pulang) : '<span class="text-muted">-</span>');

        var namaCell = jabatan ?
          nama + '<br><span style="font-size:10.5px;color:#888;font-weight:400;">' + jabatan + '</span>' :
          nama;

        html += '<tr data-nama="' + nama.toLowerCase() + '">' +
          '<td class="fw-semibold" style="line-height:1.3;">' + namaCell + '</td>' +
          '<td class="fw-semibold text-dark">' + jamMasuk + '</td>' +
          '<td class="text-secondary">' + jamPulang + '</td>' +
          '<td>' + kategoriLabel(row) + '</td>' +
          '<td>' + statusLabel(row) + '</td>' +
          '</tr>';
      });

      html += '</tbody></table></div>';
      $('#absen_table').html(html);
      $('#absen_loader').hide();
    }

    // ── Late employees renderer ────────────────────────────
    function renderLateEmployees(rows) {
      if (!Array.isArray(rows)) {
        rows = [];
      }

      var lateRows = rows.filter(function(r) {
        var t = parseInt(r.durasi_keterlambatan || r.durasi_menit || 0);
        return t > 0;
      });

      var ontime = rows.filter(function(r) {
        return parseInt(r.durasi_keterlambatan || r.durasi_menit || 0) === 0;
      }).length;
      var lateLow = lateRows.filter(function(r) {
        var t = parseInt(r.durasi_keterlambatan || r.durasi_menit || 0);
        return t > 0 && t < 30;
      }).length;
      var lateHigh = lateRows.filter(function(r) {
        var t = parseInt(r.durasi_keterlambatan || r.durasi_menit || 0);
        return t >= 30;
      }).length;

      $('#total_terlambat').text(lateRows.length);
      $('#stat_ontime').text(ontime);
      $('#stat_late_low').text(lateLow);
      $('#stat_late_high').text(lateHigh);
      $('#late_count_info').text(lateRows.length + ' karyawan terlambat dari ' + rows.length + ' absen');
      $('#late_updated').text(new Date().toLocaleTimeString());

      if (lateRows.length === 0) {
        $('#late_table').html('<div class="text-center text-success py-3"><i class="bx bx-check-circle fs-3"></i><div class="mt-1">Semua karyawan tepat waktu hari ini</div></div>');
        return;
      }

      // Sort by most late first
      lateRows.sort(function(a, b) {
        return parseInt(b.durasi_keterlambatan || b.durasi_menit || 0) - parseInt(a.durasi_keterlambatan || a.durasi_menit || 0);
      });

      var maxTelat = parseInt(lateRows[0].durasi_keterlambatan || lateRows[0].durasi_menit || 0);

      var html = '<div class="table-responsive"><table class="table table-sm table-hover mb-0"><thead class="table-light"><tr>' +
        '<th>#</th><th>Nama Karyawan</th><th>Jam Masuk</th><th>Terlambat</th><th>Tingkat</th>' +
        '</tr></thead><tbody>';

      $.each(lateRows, function(i, r) {
        var nama = r.nama_karyawan || r.nama || '-';
        var jabatan = r.jabatan || r.nama_jabatan || '';
        var jam = r.jam_scan_masuk || '-';
        var t = parseInt(r.durasi_keterlambatan || r.durasi_menit || 0);
        var badgeClass, label;
        if (t >= 30) {
          badgeClass = 'badge-late-high';
          label = 'Berat';
        } else {
          badgeClass = 'badge-late-low';
          label = 'Ringan';
        }

        var barW = maxTelat > 0 ? Math.round((t / maxTelat) * 80) : 0;
        var barColor = t >= 30 ? '#dc3545' : '#ffc107';

        var durText = t >= 60 ?
          (Math.floor(t / 60) + ' jam ' + (t % 60) + ' menit') :
          (t + ' menit');

        var namaCell = jabatan ?
          nama + '<br><span style="font-size:11px;color:#888;font-weight:400;">' + jabatan + '</span>' :
          nama;
        html += '<tr>' +
          '<td class="text-muted">' + (i + 1) + '</td>' +
          '<td class="fw-semibold">' + namaCell + '</td>' +
          '<td>' + jam + '</td>' +
          '<td><span class="badge ' + badgeClass + '">' + durText + '</span> ' +
          '<span class="late-bar" style="width:' + barW + 'px;background:' + barColor + ';"></span>' +
          '</td>' +
          '<td><span class="badge ' + badgeClass + '">' + label + '</span></td>' +
          '</tr>';
      });

      html += '</tbody></table></div>';
      $('#late_table').html(html);
    }

    // Load summary counters
    function loadSummary() {
      $.getJSON('<?php echo site_url("Back_Absen/ajax_summary"); ?>', function(res) {
        $('#total_absen').text(res.total || 0);
        $('#masuk_absen').text(res.masuk || 0);
        $('#pulang_absen').text(res.pulang || 0);
        var persen = res.hadir_persen !== undefined ? res.hadir_persen : (res.avg_kehadiran || 0);
        var totalKaryawan = res.total_karyawan || 0;
        _totalKaryawan = totalKaryawan;
        $('#avg_kehadiran').text(persen + '%');
        $('#hadir_sub').html('<i class="bx bx-group me-1"></i>' + (res.masuk || 0) + ' dari ' + totalKaryawan + ' karyawan');
        $('#kehadiran_sub').html('<i class="bx bx-group me-1"></i>' + (res.masuk || 0) + ' dari ' + totalKaryawan + ' karyawan');

        // Load today's attendance details for the right card
        const today = new Date().toISOString().slice(0, 10);
        $.ajax({
          url: '<?php echo site_url("Back_Laporan_Absen/laporan_harian"); ?>',
          method: 'GET',
          data: {
            tanggal: today
          },
          dataType: 'text', // accept text and try to parse JSON if needed
          timeout: 10000,
          success: function(raw) {
            $('#absen_loader').show();
            var parsed = null;
            // Try direct parse first
            try {
              parsed = (typeof raw === 'string') ? JSON.parse(raw) : raw;
            } catch (e) {
              // Try to extract JSON substring (array or object) from noisy HTML/strings
              try {
                var s = raw;
                var start = s.indexOf('[');
                var end = s.lastIndexOf(']');
                if (start !== -1 && end !== -1 && end > start) {
                  parsed = JSON.parse(s.substring(start, end + 1));
                } else {
                  start = s.indexOf('{');
                  end = s.lastIndexOf('}');
                  if (start !== -1 && end !== -1 && end > start) {
                    parsed = JSON.parse(s.substring(start, end + 1));
                  }
                }
              } catch (e2) {
                console.error('Failed to parse laporan_harian response', e, e2);
                $('#absen_table').html('Gagal memuat data');
                return;
              }
            }

            // Normalize to an array of rows
            var rows = [];
            if (Array.isArray(parsed)) {
              rows = parsed;
            } else if (parsed && Array.isArray(parsed.data)) {
              rows = parsed.data;
            } else if (parsed && Array.isArray(parsed.rows)) {
              rows = parsed.rows;
            } else if (parsed && parsed.status === 'success' && parsed.data && !Array.isArray(parsed.data)) {
              // data present but not array
              rows = [];
            } else if (parsed && typeof parsed === 'object') {
              // Try to detect numeric-keyed object (e.g., {0: {...}, 1: {...}})
              var numericKeys = Object.keys(parsed).filter(function(k) {
                return String(parseInt(k)) === k;
              });
              if (numericKeys.length > 0) {
                rows = numericKeys.map(function(k) {
                  return parsed[k];
                });
              }
            }

            if (rows && rows.length) {
              // Update timestamp
              $('#last_updated').text(new Date().toLocaleString('id-ID'));

              // Sort by scan time descending (latest arrival first)
              rows.sort(function(a, b) {
                var ta = a.jam_scan_masuk || '';
                var tb = b.jam_scan_masuk || '';
                return tb.localeCompare(ta);
              });

              // Store rows globally for search re-filter
              window._absenAllRows = rows;
              renderAbsenGrouped(rows, showAllRows);
              renderLateEmployees(rows);
              renderPieChart(rows, _totalKaryawan);

              if (rows.length > showLimit) {
                $('#btn_toggle_rows').show().text(showAllRows ? 'Tampilkan Sebagian' : 'Tampilkan Semua');
              } else {
                $('#btn_toggle_rows').hide();
              }
            } else {
              $('#absen_table').html('Tidak ada data');
              $('#pill_total').text('Total: 0');
              $('#pill_hadir').text('HADIR: 0');
              $('#pill_telat').text('Telat: 0');
              $('#last_updated').text(new Date().toLocaleString('id-ID'));
              $('#absen_loader').hide();
              renderLateEmployees([]);
            }
          },
          error: function() {
            $('#absen_table').html('Gagal memuat data');
            $('#absen_loader').hide();
            $('#last_updated').text(new Date().toLocaleString());
            renderLateEmployees([]);
          }
        });

      }).fail(function() {
        console.error('Failed to load summary');
      });
    }

    var currentChartHari = 7;

    // Load chart data
    function loadChartData(hari) {
      hari = hari || currentChartHari;
      currentChartHari = hari;
      $.getJSON('<?php echo site_url("Back_Absen/ajax_chart_data"); ?>', {
        hari: hari
      }, function(res) {
        if (res && res.labels && res.data) {
          const ctx = document.getElementById('absenTrend');
          if (ctx) {
            if (chartInstance) {
              chartInstance.destroy();
            }

            chartInstance = new Chart(ctx.getContext('2d'), {
              type: 'line',
              data: {
                labels: res.labels,
                datasets: [{
                    label: 'Total Hadir',
                    data: res.data,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102,126,234,0.10)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                  },
                  {
                    label: 'Alfa (Tidak Masuk)',
                    data: res.alfa || [],
                    borderColor: '#ff4d4f',
                    backgroundColor: 'rgba(255,77,79,0.08)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#ff4d4f',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                  },
                  {
                    label: 'Backup',
                    data: res.backup || [],
                    borderColor: '#f6c23e',
                    backgroundColor: 'rgba(246,194,62,0.10)',
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2,
                    borderDash: [5, 3],
                    pointRadius: 4,
                    pointBackgroundColor: '#f6c23e',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                  },
                  {
                    label: 'Overtime',
                    data: res.lembur || [],
                    borderColor: '#e74a3b',
                    backgroundColor: 'rgba(231,74,59,0.10)',
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2,
                    borderDash: [3, 3],
                    pointRadius: 4,
                    pointBackgroundColor: '#e74a3b',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                  }
                ]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 200,
                plugins: {
                  legend: {
                    display: true,
                    position: 'top',
                    labels: {
                      usePointStyle: true,
                      padding: 16
                    }
                  },
                  tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                      label: function(context) {
                        var map = {
                          'Total Hadir': 'Hadir',
                          'Alfa (Tidak Masuk)': 'Alfa',
                          'Backup': 'Backup',
                          'Overtime': 'Overtime'
                        };
                        var lbl = map[context.dataset.label] || context.dataset.label;
                        return lbl + ': ' + context.parsed.y + ' orang';
                      }
                    }
                  }
                },
                scales: {
                  y: {
                    beginAtZero: true,
                    ticks: {
                      precision: 0
                    }
                  }
                }
              }
            });
          }
        }
      }).fail(function() {
        console.error('Failed to load chart data');
      });
    }

    // ── Pie Chart Kehadiran ────────────────────────────
    function renderPieChart(rows, totalKaryawan) {
      var regular = 0,
        lembur = 0,
        backup = 0;
      if (rows && rows.length) {
        $.each(rows, function(i, r) {
          var k = (r.kategori_absen || '').toLowerCase();
          if (k === 'lembur') lembur++;
          else if (k === 'backup') backup++;
          else if (['ijin', 'sakit', 'cuti'].indexOf(k) === -1) regular++;
        });
      }
      var totalHadir = (rows ? rows.length : 0);
      var tidakMasuk = Math.max(0, (totalKaryawan || 0) - totalHadir);
      var total = regular + lembur + backup + tidakMasuk;

      var ctx = document.getElementById('kehadiranPie');
      if (!ctx) return;
      if (pieChartInstance) {
        pieChartInstance.destroy();
        pieChartInstance = null;
      }

      var colors = ['#1cc88a', '#e74a3b', '#36b9cc', '#f6c23e'];
      var labels = ['Masuk (Regular)', 'Tidak Masuk', 'Lembur', 'Backup'];
      var values = [regular, tidakMasuk, lembur, backup];

      pieChartInstance = new Chart(ctx.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: labels,
          datasets: [{
            data: values,
            backgroundColor: colors,
            borderWidth: 3,
            borderColor: '#fff',
            hoverOffset: 8
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '62%',
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  var pct = total > 0 ? (context.parsed / total * 100).toFixed(1) : 0;
                  return context.label + ': ' + context.parsed + ' orang (' + pct + '%)';
                }
              }
            }
          }
        }
      });

      // Custom legend
      var legendHtml = '';
      $.each(labels, function(i, lbl) {
        var pct = total > 0 ? (values[i] / total * 100).toFixed(1) : 0;
        legendHtml += '<span style="display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;">' +
          '<span style="width:10px;height:10px;border-radius:3px;background:' + colors[i] + ';flex-shrink:0;"></span>' +
          lbl + '</span>';
      });
      $('#pie_legend').html(legendHtml);

      // Breakdown bars
      var breakdownHtml = '';
      $.each(labels, function(i, lbl) {
        var pct = total > 0 ? (values[i] / total * 100).toFixed(1) : 0;
        breakdownHtml += '<div class="mb-3">' +
          '<div class="d-flex justify-content-between mb-1">' +
          '<span style="font-size:13px;font-weight:600;">' +
          '<span style="display:inline-block;width:11px;height:11px;border-radius:3px;background:' + colors[i] + ';margin-right:6px;vertical-align:middle;"></span>' +
          lbl + '</span>' +
          '<span style="font-size:13px;font-weight:700;color:' + colors[i] + ';">' + values[i] + ' orang &nbsp;<small style="color:#6b7280;font-weight:500;">(' + pct + '%)</small></span>' +
          '</div>' +
          '<div style="height:8px;border-radius:4px;background:#f3f4f6;overflow:hidden;">' +
          '<div style="height:100%;width:' + pct + '%;background:' + colors[i] + ';border-radius:4px;transition:width .6s ease;"></div>' +
          '</div>' +
          '</div>';
      });
      $('#pie_stats_breakdown').html(breakdownHtml);
      $('#pie_updated').text(new Date().toLocaleTimeString('id-ID'));
    }

    // ── Belum Absen ─────────────────────────────────────
    function loadBelumAbsen() {
      $('#belum_absen_loader').show();
      $('#belum_absen_table').html('');
      $.getJSON('<?php echo site_url("Back_Absen/api_belum_absen"); ?>', function(res) {
        $('#belum_absen_loader').hide();
        if (!res || res.status !== 'success') {
          $('#belum_absen_table').html('<span class="text-danger">Gagal memuat data</span>');
          return;
        }
        var rows = res.data || [];
        $('#belum_absen_count').text(rows.length + ' orang');
        if (rows.length === 0) {
          $('#belum_absen_table').html(
            '<div class="text-center text-success py-3"><i class="bx bx-check-circle fs-3"></i>' +
            '<div class="mt-1 fw-semibold">Semua karyawan sudah absen hari ini 🎉</div></div>'
          );
          return;
        }
        // Group by jabatan
        var grouped = {};
        $.each(rows, function(i, r) {
          var jab = r.jabatan || 'Tanpa Jabatan';
          if (!grouped[jab]) grouped[jab] = [];
          grouped[jab].push(r);
        });
        var html = '<div style="columns:2 280px;column-gap:16px;">';
        $.each(grouped, function(jabatan, members) {
          html += '<div style="break-inside:avoid;margin-bottom:12px;">' +
            '<div class="belum-absen-group-header">' +
            '<i class="bx bx-buildings" style="font-size:13px;"></i>' +
            jabatan +
            '<span class="badge" style="background:#e9ecef;color:#374151;font-size:10px;border-radius:20px;padding:2px 7px;">' + members.length + '</span>' +
            '</div>';
          $.each(members, function(j, m) {
            var initial = (m.nama || '?').charAt(0).toUpperCase();
            html += '<div class="belum-absen-item">' +
              '<div class="belum-absen-avatar">' + initial + '</div>' +
              '<div><div class="fw-semibold" style="font-size:12.5px;line-height:1.3;">' + (m.nama || '-') + '</div>' +
              (m.nip ? '<div style="font-size:10.5px;color:#9ca3af;">' + m.nip + '</div>' : '') +
              '</div></div>';
          });
          html += '</div>';
        });
        html += '</div>';
        $('#belum_absen_table').html(html);
      }).fail(function() {
        $('#belum_absen_loader').hide();
        $('#belum_absen_table').html('<span class="text-danger">Gagal memuat data</span>');
      });
    }

    // Chart period toggle
    $(document).on('click', '.btn-chart-period', function() {
      var hari = parseInt($(this).data('hari'));
      $('.btn-chart-period').each(function() {
        var active = parseInt($(this).data('hari')) === hari;
        $(this).css({
          'background': active ? 'rgba(255,255,255,.30)' : 'rgba(255,255,255,.12)',
          'color': active ? '#fff' : 'rgba(255,255,255,.8)',
          'font-weight': active ? '700' : '600'
        });
        if (active) $(this).addClass('active');
        else $(this).removeClass('active');
      });
      $('#chart_period_label').text(hari + ' Hari');
      loadChartData(hari);
    });

    // Initial load
    loadSummary();
    loadChartData(7);
    loadCutiSummary();
    loadBelumAbsen();

    // Auto refresh every 30 seconds
    setInterval(loadSummary, 30000);
    setInterval(function() {
      loadChartData(currentChartHari);
    }, 60000); // Refresh chart every minute
    // Refresh button
    $(document).on('click', '#btn_refresh', function() {
      loadSummary();
    });

    // Refresh late employees card (re-triggers loadSummary which recomputes everything)
    $(document).on('click', '#btn_late_refresh', function() {
      $('#late_loader').show();
      loadSummary();
    });

    // Toggle show all / partial
    $(document).on('click', '#btn_toggle_rows', function() {
      showAllRows = !showAllRows;
      if (window._absenAllRows) {
        renderAbsenGrouped(window._absenAllRows, showAllRows);
        $(this).text(showAllRows ? 'Tampilkan Sebagian' : 'Tampilkan Semua');
      } else {
        loadSummary();
      }
    });

    // Live search in absen table
    $(document).on('input', '#absen_search', function() {
      var q = $(this).val().toLowerCase().trim();
      if (!window._absenAllRows) return;
      var filtered = q ? window._absenAllRows.filter(function(r) {
        var nama = (r.nama_karyawan || r.nama || '').toLowerCase();
        return nama.indexOf(q) !== -1;
      }) : window._absenAllRows;
      renderAbsenGrouped(filtered, true);
    });

    // Cuti summary: fetch + render logic
    var cutiRowsCache = null;

    function renderCutiTable(rows) {
      if (!Array.isArray(rows) || rows.length === 0) {
        $('#cuti_summary_table').html('Tidak ada data');
        $('#cuti_rows_count').text('0 entri');
        return;
      }

      // showAll: if checked, display all employees/categories; else only those with usage
      var showAll = $('#filter_show_all').is(':checked');

      // Badge helper
      function katBadge(label, cls) {
        return '<span class="badge ' + cls + '" style="font-size:11px;">' + label + '</span>';
      }

      var html = '<div class="cuti-scroll-wrap"><table class="table table-sm table-hover mb-0">' +
        '<thead><tr>' +
        '<th>#</th><th>Nama Karyawan</th><th>Kategori</th>' +
        '<th class="text-center">Hak</th><th class="text-center">Terpakai</th><th class="text-center">Pending</th><th class="text-center">Sisa</th>' +
        '</tr></thead><tbody>';

      var rowNum = 0;

      $.each(rows, function(i, r) {
        var nama = r.nama_karyawan || r.nama || '-';
        var jabatan = r.jabatan || r.nama_jabatan || '-';

        // Build category rows for this employee
        // sisa calculated client-side to avoid double-counting cuti_bersama
        var _hakT = parseInt(r.hak_cuti_tahunan) || 12;
        var _pakT = parseInt(r.cuti_terpakai) || 0;
        var _penT = parseInt(r.cuti_pending) || 0;
        var _hakS = parseInt(r.hak_cuti_sakit) || 5;
        var _pakS = parseInt(r.cuti_sakit_terpakai) || 0;
        var _penS = parseInt(r.cuti_pending_sakit) || 0;
        var cats = [{
            label: 'Tahunan',
            cls: 'bg-primary text-white',
            hak: _hakT,
            terpakai: _pakT,
            pending: _penT,
            sisa: _hakT - _pakT - _penT
          },
          {
            label: 'Sakit',
            cls: 'bg-danger text-white',
            hak: _hakS,
            terpakai: _pakS,
            pending: _penS,
            sisa: _hakS - _pakS - _penS
          },
        ];

        // Always only show categories that have been used (terpakai or pending > 0)
        // Unless showAll is on, then show all categories for employees who have any usage
        var anyUsage = cats.some(function(c) {
          return (c.terpakai + c.pending) > 0;
        });

        // Skip employee entirely if no usage at all and not showing all
        if (!showAll && !anyUsage) return;

        var visibleCats = showAll ?
          cats :
          cats.filter(function(c) {
            return (c.terpakai + c.pending) > 0;
          });

        if (visibleCats.length === 0) return;

        rowNum++;
        var rowspan = visibleCats.length;
        var first = true;

        $.each(visibleCats, function(ci, cat) {
          var hakCell = (cat.hak !== null && cat.hak !== undefined) ?
            '<span class="cuti-stat-pill cuti-stat-hak">' + cat.hak + '</span>' :
            '<span class="text-muted">—</span>';
          var sisaCell = (cat.sisa !== null && cat.sisa !== undefined) ?
            '<span class="cuti-stat-pill ' + (cat.sisa < 2 ? 'cuti-stat-sisa-warn' : 'cuti-stat-sisa-ok') + '">' + cat.sisa + '</span>' :
            '<span class="text-muted">—</span>';
          var pendingCell = cat.pending > 0 ?
            '<span class="cuti-stat-pill cuti-stat-pending">' + cat.pending + '</span>' :
            '<span class="text-muted" style="font-size:12px;">0</span>';
          var terCell = cat.terpakai > 0 ?
            '<span class="cuti-stat-pill cuti-stat-pakai">' + cat.terpakai + '</span>' :
            '<span class="text-muted" style="font-size:12px;">0</span>';

          var namaCutiCell = jabatan && jabatan !== '-' ?
            nama + '<br><span style="font-size:11px;color:#888;font-weight:400;">' + jabatan + '</span>' :
            nama;
          if (first) {
            html += '<tr>' +
              '<td rowspan="' + rowspan + '" class="align-middle text-muted">' + rowNum + '</td>' +
              '<td rowspan="' + rowspan + '" class="align-middle fw-semibold">' + namaCutiCell + '</td>';
            first = false;
          } else {
            html += '<tr>';
          }

          html += '<td>' + katBadge(cat.label, cat.cls) + '</td>' +
            '<td class="text-center">' + hakCell + '</td>' +
            '<td class="text-center">' + terCell + '</td>' +
            '<td class="text-center">' + pendingCell + '</td>' +
            '<td class="text-center">' + sisaCell + '</td>' +
            '</tr>';
        });
      });

      html += '</tbody></table></div>';
      $('#cuti_summary_table').html(html);
      var totalLabel = showAll ? rows.length : rowNum;
      $('#cuti_rows_count').text(rowNum + ' karyawan ada pemakaian' + (showAll ? ' (tampil semua ' + rows.length + ')' : ' dari ' + rows.length));

      // wire up raw response button
      $(document).off('click', '#show_raw_cuti').on('click', '#show_raw_cuti', function() {
        var pre = '<pre style="max-height:400px;overflow:auto;background:#f8f9fa;padding:10px;border:1px solid #eee;">' +
          JSON.stringify(rows, null, 2) + '</pre>';
        $('#cuti_summary_table').append(pre);
        $(this).remove();
      });
    }

    function loadCutiSummary() {
      $('#cuti_summary_table').html('');
      $('#cuti_summary_loader').show();
      // cuti card is always visible (no longer need to show/hide)
      $.ajax({
        url: '<?php echo site_url("Back_Cuti/api_get_sisa_all"); ?>',
        method: 'GET',
        dataType: 'json',
        timeout: 15000,
        success: function(res) {
          $('#cuti_summary_loader').hide();
          if (res && res.status === 'success' && Array.isArray(res.data)) {
            cutiRowsCache = res.data;
            renderCutiTable(cutiRowsCache);
          } else if (res && res.status === 'success' && !Array.isArray(res.data)) {
            $('#cuti_summary_table').html('Format data tidak dikenali');
          } else {
            $('#cuti_summary_table').html('Gagal memuat data');
          }
        },
        error: function(xhr, status, err) {
          $('#cuti_summary_loader').hide();
          var msg = 'Gagal menghubungi server';
          if (xhr && xhr.responseText) {
            msg += ': ' + xhr.responseText.substring(0, 200);
          }
          $('#cuti_summary_table').html(msg);
        }
      });
    }

    // Refresh belum absen
    $(document).on('click', '#btn_belum_absen_refresh', function() {
      loadBelumAbsen();
    });

    // Refresh button for cuti summary
    $(document).on('click', '#btn_cuti_refresh', function() {
      loadCutiSummary();
    });

    // re-render on filter change
    $(document).on('change', '#filter_show_all', function() {
      if (cutiRowsCache) {
        renderCutiTable(cutiRowsCache);
      } else {
        loadCutiSummary();
      }
    });
  });
</script>