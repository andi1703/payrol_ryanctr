<script>
  const BASE_URL = '<?php echo base_url(); ?>';
  var adminKaryawanList = [];

  var allCutiData = [];
  var allSisaCutiMap = {}; // keyed by karyawan_id
  var selectedKaryawanId = null;
  var selectedCutiId = null;
  var activeJabatanFilter = null;

  // Load data on page load
  $(document).ready(function() {
    console.log('Kelola Cuti Karyawan - Page Ready');

    // Initialize circle loader with custom styling
    $('#circleLoader').shCircleLoader({
      color: "#3b82f6",
      dots: 12,
      duration: 1.5,
      clockwise: false,
      radius: 30,
      dotsRadius: 5
    });

    loadSisaCutiAll();
    loadCutiData();
    loadAdminKaryawanList();

    // Confirm reject
    $('#btnConfirmReject').click(function() {
      confirmReject();
    });

    // Edit form: Calculate days when dates change
    $(document).on('change', '#editTanggalMulai, #editTanggalSelesai', function() {
      calculateEditCutiDays();
    });
  });

  /**
   * Load sisa cuti for ALL employees at once (pre-load quota display)
   */
  function loadSisaCutiAll() {
    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_sisa_all',
      type: 'GET',
      dataType: 'json',
      success: function(res) {
        if (res.status === 'success' && res.data) {
          allSisaCutiMap = {};
          res.data.forEach(function(d) {
            if (d.karyawan_id) allSisaCutiMap[d.karyawan_id] = d;
          });
          // Re-render list with quota data if already loaded
          if (allCutiData.length > 0) renderEmployeeList();
        }
      }
    });
  }

  /**
   * Load cuti data with filters
   */
  function loadCutiData() {
    const status = $('#filterStatus').val();
    const tahun = $('#filterTahun').val();
    const bulan = $('#filterBulan').val();

    let apiUrl = BASE_URL + 'Back_Cuti/api_get_all';
    let params = [];

    if (status) params.push('status_approval=' + status);
    if (tahun) params.push('tahun=' + tahun);
    if (bulan) params.push('bulan=' + bulan);

    if (params.length > 0) {
      apiUrl += '?' + params.join('&');
    }

    console.log('Loading cuti data from:', apiUrl);

    // Show loading
    $('#loadingRow').show();

    $.ajax({
      url: apiUrl,
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        console.log('✅ Cuti data loaded:', response);
        // Hide loading
        $('#loadingRow').hide();

        if (response.status === 'success') {
          allCutiData = response.data || [];
          renderEmployeeList();
          updateSummary(allCutiData);
        } else {
          showError('Gagal memuat data: ' + response.message);
        }
      },
      error: function(xhr, status, error) {
        console.error('❌ Error loading cuti data:', error);
        // Hide loading
        $('#loadingRow').hide();
        showError('Terjadi kesalahan saat memuat data cuti');
      }
    });
  }

  /**
   * Render employee list (left panel) - grouped per karyawan
   */
  function renderEmployeeList() {
    const searchVal = ($('#searchKaryawan').val() || '').toLowerCase().trim();

    // Group by karyawan_id
    const grouped = {};
    allCutiData.forEach(function(item) {
      const kid = item.karyawan_id;
      if (!grouped[kid]) {
        grouped[kid] = {
          karyawan_id: kid,
          nama_karyawan: item.nama_karyawan || '-',
          nip: item.nip || '-',
          nama_jabatan: item.nama_jabatan || '-',
          avatar: item.avatar,
          entries: []
        };
      }
      grouped[kid].entries.push(item);
    });

    // Sort entries newest first, pick lastEntry
    Object.values(grouped).forEach(function(g) {
      g.entries.sort(function(a, b) {
        return new Date(b.tanggal_mulai) - new Date(a.tanggal_mulai);
      });
      g.lastEntry = g.entries[0];
    });

    // Build jabatan chips
    const jabatans = [...new Set(Object.values(grouped).map(g => g.nama_jabatan).filter(Boolean))].sort();
    renderJabatanChips(jabatans);

    // Apply filters
    let list = Object.values(grouped);
    if (searchVal) {
      list = list.filter(function(g) {
        return g.nama_karyawan.toLowerCase().includes(searchVal) || g.nip.toLowerCase().includes(searchVal);
      });
    }
    if (activeJabatanFilter) {
      list = list.filter(function(g) {
        return g.nama_jabatan === activeJabatanFilter;
      });
    }

    // Sort alphabetically
    list.sort(function(a, b) {
      return a.nama_karyawan.localeCompare(b.nama_karyawan);
    });

    $('#loadingEmp').hide();
    const $list = $('#employeeList');
    $list.empty();

    if (list.length === 0) {
      $list.html('<div class="text-center text-muted py-5" style="font-size:13px;"><i class="bx bx-search-alt" style="font-size:28px;display:block;margin-bottom:8px;"></i>Tidak ada data karyawan</div>');
      return;
    }

    // Auto-select first employee on initial load (no active selection)
    if (!selectedKaryawanId && list.length > 0) {
      // defer so DOM is ready after forEach renders rows
      setTimeout(function() {
        selectKaryawan(list[0].karyawan_id);
      }, 0);
    }

    list.forEach(function(g) {
      const initials = g.nama_karyawan.split(' ').slice(0, 2).map(function(w) {
        return w[0];
      }).join('').toUpperCase();
      let avatarHtml;
      if (g.avatar && g.avatar !== '' && g.avatar !== '-' && g.avatar !== null) {
        avatarHtml = `<img src="${BASE_URL}uploads/avatar/${g.avatar}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;" onerror="this.outerHTML='<div style=\'width:38px;height:38px;border-radius:50%;background:#1e293b;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;\'>${initials}</div>'">`;
      } else {
        avatarHtml = `<div style="width:38px;height:38px;border-radius:50%;background:#1e293b;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">${initials}</div>`;
      }

      const last = g.lastEntry;
      const lastDate = last ? formatDate(last.tanggal_mulai) : '-';
      const lastHari = last ? (last.jumlah_hari || 0) : 0;
      const isActive = g.karyawan_id == selectedKaryawanId;

      // Build quota HTML from pre-loaded data if available
      const sc = allSisaCutiMap[g.karyawan_id];
      let quotaHtml;
      if (sc) {
        const hak = parseInt(sc.hak_cuti_tahunan) || 12;
        const terpakai = parseInt(sc.cuti_terpakai) || 0;
        const pct = Math.min(100, Math.round(terpakai / hak * 100));
        quotaHtml = `<div style="font-size:11px;color:#374151;font-weight:600;">${terpakai} / ${hak} Hari</div>` +
          `<div style="background:#e5e7eb;border-radius:4px;height:4px;margin-top:4px;">` +
          `<div style="background:#6366f1;width:${pct}%;height:4px;border-radius:4px;"></div></div>`;
      } else {
        quotaHtml = `<div style="font-size:11px;color:#94a3b8;">—</div>`;
      }

      $list.append(`
        <div class="emp-row" data-kid="${g.karyawan_id}"
          style="display:flex;align-items:center;padding:12px 16px;cursor:pointer;border-bottom:1px solid #f8fafc;${isActive ? 'background:#eff6ff;' : ''}transition:background .15s;"
          onclick="selectKaryawan(${g.karyawan_id})"
          onmouseenter="if(${g.karyawan_id}!=selectedKaryawanId)this.style.background='#f8fafc';"
          onmouseleave="if(${g.karyawan_id}!=selectedKaryawanId)this.style.background='';">
          <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
            ${avatarHtml}
            <div style="min-width:0;">
              <div style="font-weight:600;font-size:13px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${g.nama_karyawan}</div>
              <div style="font-size:11px;color:#64748b;">NIP: ${g.nip}</div>
            </div>
          </div>
          <div id="quota-${g.karyawan_id}" style="width:120px;text-align:center;padding:0 6px;">
            ${quotaHtml}
          </div>
          <div style="width:96px;">
            <div style="font-size:12px;font-weight:600;color:#1e293b;">${lastDate}</div>
            <div style="font-size:11px;color:#059669;">&#9679; ${lastHari} Hari</div>
          </div>
          <div style="width:24px;text-align:right;">
            <i class="bx bx-chevron-right" style="font-size:18px;color:#cbd5e1;"></i>
          </div>
        </div>
      `);
    });
  }

  function renderJabatanChips(jabatans) {
    const $chips = $('#jabatanChips');
    $chips.empty();
    jabatans.forEach(function(j) {
      const isActive = j === activeJabatanFilter;
      $chips.append(`
        <button type="button" onclick="toggleJabatanFilter('${j}')"
          style="border:1.5px solid ${isActive ? '#0891b2' : '#e5e7eb'};background:${isActive ? '#0891b2' : '#fff'};color:${isActive ? '#fff' : '#475569'};
          padding:3px 12px;border-radius:20px;font-size:11px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">
          <i class="bx bx-filter-alt" style="font-size:10px;"></i>${j}
        </button>
      `);
    });
  }

  function toggleJabatanFilter(jabatan) {
    activeJabatanFilter = (activeJabatanFilter === jabatan) ? null : jabatan;
    renderEmployeeList();
  }

  function filterEmployeeList() {
    renderEmployeeList();
  }

  function selectKaryawan(karyawanId) {
    selectedKaryawanId = karyawanId;
    selectedCutiId = null;
    // Highlight active row
    $('.emp-row').css('background', '');
    $(`.emp-row[data-kid="${karyawanId}"]`).css('background', '#eff6ff');

    // Show spinner in right panel
    $('#rightPanelContent').css({
      display: 'block',
      padding: '24px'
    }).html(
      '<div class="d-flex align-items-center justify-content-center" style="min-height:200px;">' +
      '<div class="spinner-border spinner-border-sm text-primary me-2"></div>' +
      '<span class="text-muted" style="font-size:13px;">Memuat...</span></div>'
    );

    const entries = allCutiData.filter(function(c) {
      return c.karyawan_id == karyawanId;
    });
    const info = entries[0] || {};

    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_sisa_cuti',
      type: 'GET',
      data: {
        karyawan_id: karyawanId
      },
      dataType: 'json',
      success: function(res) {
        const sc = (res.status === 'success') ? res.data : null;
        renderRightPanel(info, entries, sc);
        if (sc) {
          const hak = parseInt(sc.hak_cuti_tahunan) || 12;
          const terpakai = parseInt(sc.cuti_terpakai) || 0;
          const pct = Math.min(100, Math.round(terpakai / hak * 100));
          $(`#quota-${karyawanId}`).html(
            `<div style="font-size:11px;color:#374151;font-weight:600;">${terpakai} / ${hak} Hari</div>` +
            `<div style="background:#e5e7eb;border-radius:4px;height:4px;margin-top:4px;">` +
            `<div style="background:#6366f1;width:${pct}%;height:4px;border-radius:4px;"></div></div>`
          );
        }
      },
      error: function() {
        renderRightPanel(info, entries, null);
      }
    });
  }

  function renderRightPanel(info, entries, sc) {
    const sorted = entries.slice().sort(function(a, b) {
      return new Date(b.tanggal_mulai) - new Date(a.tanggal_mulai);
    });
    const initials = (info.nama_karyawan || '?').split(' ').slice(0, 2).map(function(w) {
      return w[0];
    }).join('').toUpperCase();
    let avatarHtml;
    if (info.avatar && info.avatar !== '' && info.avatar !== '-' && info.avatar !== null) {
      avatarHtml = `<img src="${BASE_URL}uploads/avatar/${info.avatar}" style="width:42px;height:42px;border-radius:50%;object-fit:cover;flex-shrink:0;" onerror="this.outerHTML='<div style=\'width:42px;height:42px;border-radius:50%;background:#1e293b;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;\'>${initials}</div>'">`;
    } else {
      avatarHtml = `<div style="width:42px;height:42px;border-radius:50%;background:#1e293b;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;flex-shrink:0;">${initials}</div>`;
    }

    const hak = sc ? (sc.hak_cuti_tahunan || 0) : '—';
    const bersama = sc ? (sc.total_cuti_bersama || 0) : '—';
    const terpakai = sc ? (sc.cuti_terpakai || 0) : '—';
    const sisa = sc ? (sc.sisa_cuti || 0) : '—';

    // Histori list
    let historiHtml = '';
    if (sorted.length === 0) {
      historiHtml = '<div class="text-center text-muted py-3" style="font-size:13px;">Belum ada riwayat cuti</div>';
    } else {
      sorted.forEach(function(e) {
        let badge;
        if (e.status_approval === 'approved') {
          badge = `<span style="background:#dcfce7;color:#166534;font-size:10px;font-weight:600;padding:2px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;white-space:nowrap;"><i class="bx bx-check-circle"></i> Approved</span>`;
        } else if (e.status_approval === 'rejected') {
          badge = `<span style="background:#fee2e2;color:#991b1b;font-size:10px;font-weight:600;padding:2px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;white-space:nowrap;"><i class="bx bx-x-circle"></i> Rejected</span>`;
        } else {
          badge = `<span style="background:#fef3c7;color:#92400e;font-size:10px;font-weight:600;padding:2px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;white-space:nowrap;"><i class="bx bx-time-five"></i> Pending</span>`;
        }
        const isSelected = e.cuti_id == selectedCutiId;
        historiHtml += `
          <div class="histori-item" data-cuti-id="${e.cuti_id}"
            style="display:flex;align-items:center;padding:6px 10px;border:1.5px solid ${isSelected ? '#93c5fd' : '#f1f5f9'};border-radius:8px;margin-bottom:4px;cursor:pointer;background:${isSelected ? '#eff6ff' : '#fff'};transition:all .15s;"
            onclick="selectCutiDetail(${e.cuti_id})"
            onmouseenter="if(${e.cuti_id}!=selectedCutiId){this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';}"
            onmouseleave="if(${e.cuti_id}!=selectedCutiId){this.style.borderColor='#f1f5f9';this.style.background='#fff';}">
            <div style="width:28px;height:28px;border-radius:6px;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:#6366f1;margin-right:8px;flex-shrink:0;">
              <i class="bx bx-calendar" style="font-size:14px;"></i>
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:600;font-size:12px;color:#1e293b;">${formatDate(e.tanggal_mulai)}</div>
              <div style="font-size:10px;color:#64748b;margin-top:1px;">${e.jumlah_hari} Hari &bull; ${getJenisLabel(e.jenis_cuti)}</div>
            </div>
            <div style="margin-right:6px;">${badge}</div>
            <i class="bx bx-chevron-right" style="color:#cbd5e1;font-size:14px;flex-shrink:0;"></i>
          </div>`;
      });
    }

    const html = `
      <!-- Identity -->
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        ${avatarHtml}
        <div>
          <div style="font-weight:700;font-size:14px;color:#1e293b;margin-bottom:2px;">${info.nama_karyawan || '-'}</div>
          <div style="font-size:11px;color:#64748b;margin-bottom:4px;display:flex;align-items:center;gap:4px;"><i class="bx bx-id-card"></i> NIP: ${info.nip || '-'}</div>
          <span style="background:#f1f5f9;color:#475569;font-size:10px;padding:1px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;"><i class="bx bx-building-house"></i>${info.nama_jabatan || '-'}</span>
        </div>
      </div>

      <!-- Stats -->
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:12px;">
        <div style="border:1px solid #e5e7eb;border-radius:8px;padding:6px 4px;text-align:center;">
          <div style="font-size:8px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">HAK CUTI</div>
          <div style="font-size:18px;font-weight:700;color:#1e293b;line-height:1;">${hak}</div>
        </div>
        <div style="border:1px solid #e5e7eb;border-radius:8px;padding:6px 4px;text-align:center;">
          <div style="font-size:8px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">BERSAMA</div>
          <div style="font-size:18px;font-weight:700;color:#1e293b;line-height:1;">${bersama}</div>
        </div>
        <div style="border:1px solid #e5e7eb;border-radius:8px;padding:6px 4px;text-align:center;">
          <div style="font-size:8px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">TERPAKAI</div>
          <div style="font-size:18px;font-weight:700;color:#ef4444;line-height:1;">${terpakai}</div>
        </div>
        <div style="border:1px solid #e5e7eb;border-radius:8px;padding:6px 4px;text-align:center;">
          <div style="font-size:8px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">SISA</div>
          <div style="font-size:18px;font-weight:700;color:#1e293b;line-height:1;">${sisa}</div>
        </div>
      </div>

      <!-- Histori -->
      <div style="font-size:9px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">HISTORI PENGAJUAN</div>
      <div id="historiList">${historiHtml}</div>

      <!-- Detail section -->
      <div id="detailSection" style="display:none;margin-top:4px;"></div>
    `;

    $('#rightPanelContent').css({
      display: 'block',
      padding: '16px'
    }).html(html);
  }

  function getJenisLabel(jenis) {
    const map = {
      'tahunan': 'Tahunan',
      'sakit': 'Sakit',
      'izin': 'Izin Khusus',
      'cuti_bersama': 'Cuti Bersama',
      'lainnya': 'Lainnya'
    };
    return map[jenis] || jenis;
  }

  function getStatusBadge(status) {
    const badges = {
      'pending': '<span class="badge bg-warning"><i class="bx bx-time-five me-1"></i>Pending</span>',
      'approved': '<span class="badge bg-success"><i class="bx bx-check-circle me-1"></i>Approved</span>',
      'rejected': '<span class="badge bg-danger"><i class="bx bx-x-circle me-1"></i>Rejected</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
  }

  function getJenisBadge(jenis) {
    const badges = {
      'tahunan': '<span class="badge bg-info"><i class="bx bx-calendar me-1"></i>Tahunan</span>',
      'sakit': '<span class="badge bg-warning"><i class="bx bx-plus-medical me-1"></i>Sakit</span>',
      'izin': '<span class="badge bg-secondary"><i class="bx bx-message-square-detail me-1"></i>Izin</span>',
      'lainnya': '<span class="badge bg-dark"><i class="bx bx-dots-horizontal-rounded me-1"></i>Lainnya</span>',
      'cuti_bersama': '<span class="badge" style="background:#d97706;"><i class="bx bx-group me-1"></i>Bersama</span>'
    };
    return badges[jenis] || '<span class="badge bg-secondary">' + jenis + '</span>';
  }

  function selectCutiDetail(cutiId) {
    selectedCutiId = cutiId;
    // Highlight history item
    $('.histori-item').css({
      background: '#fff',
      'border-color': '#f1f5f9'
    });
    $(`.histori-item[data-cuti-id="${cutiId}"]`).css({
      background: '#eff6ff',
      'border-color': '#93c5fd'
    });

    const item = allCutiData.find(function(c) {
      return c.cuti_id == cutiId;
    });
    if (!item) return;

    const dateRange = `${formatDate(item.tanggal_mulai)} &ndash; ${formatDate(item.tanggal_selesai)}`;

    // Pengganti
    let penggantiHtml = '';
    if (item.nama_karyawan_pengganti) {
      const initsP = item.nama_karyawan_pengganti.split(' ').slice(0, 1).map(function(w) {
        return w[0];
      }).join('').toUpperCase();
      penggantiHtml = `
        <div style="margin-bottom:14px;">
          <div style="font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;">KARYAWAN PENGGANTI</div>
          <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:34px;height:34px;border-radius:50%;background:#94a3b8;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px;flex-shrink:0;">${initsP}</div>
            <div>
              <div style="font-weight:600;font-size:13px;color:#1e293b;">${item.nama_karyawan_pengganti}</div>
              <div style="font-size:11px;color:#64748b;">NIP: ${item.nip_karyawan_pengganti || '-'}</div>
            </div>
          </div>
        </div>`;
    }

    // Status footer
    let statusHtml = '';
    if (item.status_approval === 'approved') {
      statusHtml = `
        <div style="background:#f0fdf4;border-radius:10px;padding:12px 14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
          <div style="display:flex;align-items:center;gap:8px;">
            <i class="bx bx-check-circle" style="font-size:20px;color:#059669;flex-shrink:0;"></i>
            <div>
              <span style="font-weight:600;color:#065f46;font-size:13px;">Approved</span>
              ${item.approved_at ? `<span style="font-size:11px;color:#64748b;margin-left:6px;"><i class="bx bx-time me-1"></i>${formatDateTime(item.approved_at)}</span>` : ''}
              ${item.nama_approver ? `<div style="font-size:12px;color:#047857;margin-top:2px;">Disetujui oleh <strong>${item.nama_approver}</strong>${item.jabatan_approver ? ' (' + item.jabatan_approver + ')' : ''}</div>` : ''}
            </div>
          </div>
        </div>`;
    } else if (item.status_approval === 'rejected') {
      statusHtml = `
        <div style="background:#fff5f5;border-radius:10px;padding:12px 14px;">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:${item.rejection_reason ? '8px' : '0'};">
            <i class="bx bx-x-circle" style="font-size:20px;color:#dc2626;flex-shrink:0;"></i>
            <div>
              <span style="font-weight:600;color:#991b1b;font-size:13px;">Rejected</span>
              ${item.approved_at ? `<span style="font-size:11px;color:#64748b;margin-left:6px;"><i class="bx bx-time me-1"></i>${formatDateTime(item.approved_at)}</span>` : ''}
              ${item.nama_approver ? `<div style="font-size:12px;color:#991b1b;margin-top:2px;">Diproses oleh <strong>${item.nama_approver}</strong></div>` : ''}
            </div>
          </div>
          ${item.rejection_reason ? `<div style="font-size:12px;color:#991b1b;font-style:italic;padding-left:28px;">"${item.rejection_reason}"</div>` : ''}
        </div>`;
    } else {
      statusHtml = `
        <div style="background:#fffbeb;border-radius:10px;padding:12px 14px;">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
            <i class="bx bx-time-five" style="font-size:20px;color:#d97706;flex-shrink:0;"></i>
            <span style="font-weight:600;color:#92400e;font-size:13px;">Menunggu Persetujuan</span>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button class="btn btn-sm btn-success" onclick="approveCuti(${item.cuti_id})" style="font-size:12px;"><i class="bx bx-check me-1"></i>Approve</button>
            <button class="btn btn-sm btn-danger" onclick="showRejectModal(${item.cuti_id})" style="font-size:12px;"><i class="bx bx-x me-1"></i>Tolak</button>
            <button class="btn btn-sm btn-warning" onclick="showEditForm(${item.cuti_id})" style="font-size:12px;"><i class="bx bx-edit me-1"></i>Edit</button>
          </div>
        </div>`;
    }

    $('#detailSection').html(`
      <hr style="border-color:#f1f5f9;margin:0 0 14px;">
      <div style="font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">RINCIAN CUTI TERPILIH</div>

      <div style="display:flex;align-items:center;justify-content:space-between;background:#f8fafc;border-radius:10px;padding:12px 14px;margin-bottom:14px;">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:32px;height:32px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:#6366f1;flex-shrink:0;">
            <i class="bx bx-calendar"></i>
          </div>
          <div>
            <div style="font-weight:600;font-size:13px;color:#1e293b;">${dateRange}</div>
            <div style="font-size:11px;color:#64748b;">Tanggal Cuti</div>
          </div>
        </div>
        <span style="background:#6366f1;color:#fff;font-size:12px;font-weight:600;padding:4px 14px;border-radius:20px;flex-shrink:0;">${item.jumlah_hari} Hari</span>
      </div>

      ${item.keterangan ? `
      <div style="margin-bottom:14px;">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">ALASAN / KETERANGAN</div>
        <div style="font-size:13px;color:#d97706;font-style:italic;">"${item.keterangan}"</div>
      </div>` : ''}

      ${penggantiHtml}
      ${statusHtml}
    `).show();

    // Scroll into view
    const $panel = $('#panelKanan');
    const $detail = $('#detailSection');
    if ($detail.length && $panel.length) {
      $panel.animate({
        scrollTop: $panel.scrollTop() + $detail.offset().top - $panel.offset().top - 16
      }, 250);
    }
  }

  /**
   * Update summary cards
   */
  function updateSummary(data) {
    const total = data.length;
    const pending = data.filter(function(item) {
      return item.status_approval === 'pending';
    }).length;
    const approved = data.filter(function(item) {
      return item.status_approval === 'approved';
    }).length;
    const rejected = data.filter(function(item) {
      return item.status_approval === 'rejected';
    }).length;
    $('#totalPengajuan').text(total);
    $('#totalPending').text(pending);
    $('#totalApproved').text(approved);
    $('#totalRejected').text(rejected);
  }

  /**
   * Get action buttons based on status
   */
  function getActionButtons(item) {
    const styleBase = 'display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:none;cursor:pointer;margin:1px;font-size:14px;';
    const btnApprove = `<button type="button" style="${styleBase}background:#059669;color:#fff;" onclick="approveCuti(${item.cuti_id})" title="Approve"><i class="bx bx-check"></i></button>`;
    const btnReject = `<button type="button" style="${styleBase}background:#dc2626;color:#fff;" onclick="showRejectModal(${item.cuti_id})" title="Tolak"><i class="bx bx-x"></i></button>`;
    const btnEdit = `<button type="button" style="${styleBase}background:#d97706;color:#fff;" onclick="showEditForm(${item.cuti_id})" title="Edit"><i class="bx bx-edit"></i></button>`;
    if (item.status_approval === 'pending') {
      return `<div style="display:flex;justify-content:center;gap:2px;">${btnApprove}${btnReject}${btnEdit}</div>`;
    }
    return '';
  }

  /**
   * Approve cuti
   */
  function approveCuti(cutiId) {
    // Build admin/manager dropdown options HTML
    let adminOptions = '<option value="">-- Pilih yang Menyetujui --</option>';
    adminKaryawanList.forEach(function(a) {
      const jabatan = a.jabatan ? ' · ' + a.jabatan : '';
      adminOptions += `<option value="${a.id}">${a.nama}${a.nip ? ' (' + a.nip + ')' : ''}${jabatan}</option>`;
    });

    Swal.fire({
      title: 'Approve Cuti',
      html: `
        <p style="color:#374151; margin-bottom:12px;">Pilih karyawan Admin / Manager yang menyetujui cuti ini</p>
        <select id="swal_approved_by" class="swal2-input" style="width:100%; height:42px; padding:6px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
          ${adminOptions}
        </select>
      `,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Approve',
      cancelButtonText: 'Batal',
      preConfirm: function() {
        const approvedBy = document.getElementById('swal_approved_by').value;
        if (!approvedBy) {
          Swal.showValidationMessage('Pilih karyawan Admin / Manager yang menyetujui terlebih dahulu');
          return false;
        }
        return approvedBy;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: BASE_URL + 'Back_Cuti/api_approve',
          type: 'POST',
          data: {
            cuti_id: cutiId,
            approved_by: result.value
          },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pengajuan cuti telah disetujui',
                timer: 2000,
                showConfirmButton: false
              });
              loadCutiData();
              if (selectedKaryawanId) {
                setTimeout(function() {
                  selectKaryawan(selectedKaryawanId);
                }, 600);
              }
            } else {
              showError(response.message);
            }
          },
          error: function(xhr, status, error) {
            console.error('Error approving cuti:', error);
            showError('Terjadi kesalahan saat approve cuti');
          }
        });
      }
    });
  }

  /**
   * Show reject modal
   */
  function showRejectModal(cutiId) {
    $('#rejectCutiId').val(cutiId);
    $('#rejectionReason').val('');
    $('#modalReject').modal('show');
  }

  /**
   * Confirm reject
   */
  function confirmReject() {
    const cutiId = $('#rejectCutiId').val();
    const reason = $('#rejectionReason').val().trim();

    if (!reason) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: 'Alasan penolakan harus diisi'
      });
      return;
    }

    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_reject',
      type: 'POST',
      data: {
        cuti_id: cutiId,
        rejection_reason: reason
      },
      dataType: 'json',
      success: function(response) {
        $('#modalReject').modal('hide');
        if (response.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Pengajuan cuti telah ditolak',
            timer: 2000,
            showConfirmButton: false
          });
          loadCutiData();
          if (selectedKaryawanId) {
            setTimeout(function() {
              selectKaryawan(selectedKaryawanId);
            }, 600);
          }
        } else {
          showError(response.message);
        }
      },
      error: function(xhr, status, error) {
        $('#modalReject').modal('hide');
        console.error('Error rejecting cuti:', error);
        showError('Terjadi kesalahan saat reject cuti');
      }
    });
  }

  /**
   * Render detail modal content (kept for edit modal reuse)
   */
  function renderDetailModal(item, sisaCutiData) {
    // Build avatar
    const initials = item.nama_karyawan ?
      item.nama_karyawan.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase() :
      '?';
    const avatarColors = ['#6366f1', '#0891b2', '#059669', '#d97706', '#7c3aed', '#e11d48'];
    const avatarBg = avatarColors[initials.charCodeAt(0) % avatarColors.length];
    let avatarHtml;
    if (item.avatar && item.avatar !== '' && item.avatar !== '-' && item.avatar !== null) {
      avatarHtml = `<img src="${BASE_URL}uploads/avatar/${item.avatar}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;" alt="" onerror="this.src='${BASE_URL}assets_back/images/users/avatar-1.jpg'">`;
    } else {
      avatarHtml = `<div style="width:52px;height:52px;border-radius:50%;background:${avatarBg};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;flex-shrink:0;">${initials}</div>`;
    }

    // Sisa cuti section
    let sisaCutiSection = '';
    if (item.jenis_cuti === 'tahunan' && sisaCutiData) {
      sisaCutiSection = `
        <div class="mb-3">
          <div style="font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;">SISA CUTI TAHUNAN</div>
          <div class="row g-2">
            <div class="col-3">
              <div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px 6px;text-align:center;">
                <div style="font-size:10px;color:#94a3b8;margin-bottom:2px;">Hak Cuti</div>
                <div style="font-size:20px;font-weight:700;color:#1e293b;line-height:1.2;">${sisaCutiData.hak_cuti_tahunan}</div>
                <div style="font-size:11px;color:#64748b;">hari</div>
              </div>
            </div>
            <div class="col-3">
              <div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px 6px;text-align:center;">
                <div style="font-size:10px;color:#94a3b8;margin-bottom:2px;">Cuti Bersama</div>
                <div style="font-size:20px;font-weight:700;color:#1e293b;line-height:1.2;">${sisaCutiData.total_cuti_bersama || 0}</div>
                <div style="font-size:11px;color:#64748b;">hari</div>
              </div>
            </div>
            <div class="col-3">
              <div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px 6px;text-align:center;">
                <div style="font-size:10px;color:#94a3b8;margin-bottom:2px;">Cuti Terpakai</div>
                <div style="font-size:20px;font-weight:700;color:#ef4444;line-height:1.2;">${sisaCutiData.cuti_terpakai}</div>
                <div style="font-size:11px;color:#64748b;">hari</div>
              </div>
            </div>
            <div class="col-3">
              <div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px 6px;text-align:center;">
                <div style="font-size:10px;color:#94a3b8;margin-bottom:2px;">Sisa Cuti</div>
                <div style="font-size:20px;font-weight:700;color:#1e293b;line-height:1.2;">${sisaCutiData.sisa_cuti}</div>
                <div style="font-size:11px;color:#64748b;">hari</div>
              </div>
            </div>
          </div>
        </div>`;
    }

    // Karyawan pengganti section
    let penggantiSection = '';
    if (item.nama_karyawan_pengganti) {
      const initsP = item.nama_karyawan_pengganti.split(' ').slice(0, 1).map(w => w[0]).join('').toUpperCase();
      penggantiSection = `
        <div class="mb-3">
          <div style="font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;">KARYAWAN PENGGANTI</div>
          <div class="d-flex align-items-center justify-content-between" style="background:#f8fafc;padding:12px 14px;border-radius:10px;border:1px solid #f1f5f9;">
            <div class="d-flex align-items-center gap-3">
              <div style="width:38px;height:38px;border-radius:50%;background:#94a3b8;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;flex-shrink:0;">${initsP}</div>
              <div>
                <div style="font-weight:600;font-size:14px;color:#1e293b;">${item.nama_karyawan_pengganti}</div>
                <div style="font-size:12px;color:#64748b;">NIP: ${item.nip_karyawan_pengganti || '-'}</div>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <i class="bx bx-chevron-right" style="color:#cbd5e1;font-size:18px;"></i>
              <div class="text-end">
                <div style="font-size:11px;color:#94a3b8;">Jabatan</div>
                <div style="font-size:13px;font-weight:600;color:#374151;">${item.jabatan_karyawan_pengganti || '-'}</div>
              </div>
            </div>
          </div>
        </div>`;
    }

    // Status footer
    let statusFooter = '';
    if (item.status_approval === 'approved') {
      statusFooter = `
        <div style="background:#f0fdf4;border-radius:10px;padding:14px 16px;" class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2">
            <i class="bx bx-check-circle" style="font-size:24px;color:#059669;flex-shrink:0;"></i>
            <div>
              <div>
                <span style="font-weight:600;color:#065f46;font-size:14px;">Status: Disetujui</span>
                <span class="badge ms-1" style="background:#bbf7d0;color:#065f46;font-size:10px;">Admin</span>
              </div>
              ${item.approved_at ? `<div style="font-size:11px;color:#64748b;margin-top:2px;"><i class="bx bx-time me-1"></i>${formatDateTime(item.approved_at)}</div>` : ''}
            </div>
          </div>
          ${item.nama_approver ? `
          <div class="text-end">
            <div style="font-size:11px;color:#94a3b8;">Disetujui Oleh</div>
            <div style="font-weight:700;font-size:13px;color:#065f46;">${item.nama_approver}</div>
          </div>` : ''}
        </div>`;
    } else if (item.status_approval === 'rejected') {
      statusFooter = `
        <div style="background:#fff5f5;border-radius:10px;padding:14px 16px;" class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2">
            <i class="bx bx-x-circle" style="font-size:24px;color:#dc2626;flex-shrink:0;"></i>
            <div>
              <div>
                <span style="font-weight:600;color:#991b1b;font-size:14px;">Status: Ditolak</span>
                <span class="badge ms-1" style="background:#fecaca;color:#991b1b;font-size:10px;">Admin</span>
              </div>
              ${item.approved_at ? `<div style="font-size:11px;color:#64748b;margin-top:2px;"><i class="bx bx-time me-1"></i>${formatDateTime(item.approved_at)}</div>` : ''}
              ${item.rejection_reason ? `<div style="font-size:12px;color:#991b1b;margin-top:4px;font-style:italic;">&ldquo;${item.rejection_reason}&rdquo;</div>` : ''}
            </div>
          </div>
          ${item.nama_approver ? `
          <div class="text-end">
            <div style="font-size:11px;color:#94a3b8;">Diproses Oleh</div>
            <div style="font-weight:700;font-size:13px;color:#991b1b;">${item.nama_approver}</div>
          </div>` : ''}
        </div>`;
    } else {
      statusFooter = `
        <div style="background:#fffbeb;border-radius:10px;padding:14px 16px;" class="d-flex align-items-center gap-2">
          <i class="bx bx-time-five" style="font-size:24px;color:#d97706;flex-shrink:0;"></i>
          <span style="font-weight:600;color:#92400e;font-size:14px;">Status: Menunggu Persetujuan</span>
        </div>`;
    }

    const content = `
      <!-- Employee header -->
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
          ${avatarHtml}
          <div>
            <h5 style="font-weight:700;color:#1e293b;margin-bottom:2px;font-size:16px;">${item.nama_karyawan}</h5>
            <div style="font-size:12px;color:#64748b;margin-bottom:6px;">NIP: ${item.nip || '-'}</div>
            <span style="background:#f1f5f9;color:#475569;font-size:11px;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;"><i class="bx bx-building-house"></i>${item.nama_jabatan || '-'}</span>
          </div>
        </div>
        <div class="text-end" style="flex-shrink:0;margin-left:12px;">
          <div style="background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;display:inline-block;">
            <div style="font-size:12px;color:#374151;margin-bottom:3px;"><i class="bx bx-calendar me-1" style="color:#6366f1;"></i>${formatDate(item.tanggal_mulai)} &ndash; ${formatDate(item.tanggal_selesai)}</div>
            <div style="font-size:10px;color:#94a3b8;margin-bottom:8px;">Periode Cuti</div>
            <span style="background:#6366f1;color:#fff;font-size:12px;font-weight:600;padding:4px 14px;border-radius:20px;">${item.jumlah_hari} Hari</span>
          </div>
        </div>
      </div>

      ${sisaCutiSection}

      ${penggantiSection}

      <!-- Keterangan -->
      <div class="mb-3">
        <div style="font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;"><i class="bx bx-file-blank me-1"></i>KETERANGAN</div>
        <div style="background:#f8fafc;border-radius:10px;padding:12px 14px;font-size:13px;color:#4b5563;font-style:italic;">
          &ldquo;${item.keterangan || '-'}&rdquo;
        </div>
      </div>

      ${statusFooter}
    `;

    $('#modalDetailBody').html(content);
    $('#modalDetailCuti').modal('show');
  }

  /**
   * Format date
   */
  function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear();
  }

  /**
   * Format datetime
   */
  function formatDateTime(dateTimeString) {
    if (!dateTimeString) return '-';
    const date = new Date(dateTimeString);
    return formatDate(dateTimeString) + ' ' + date.getHours().toString().padStart(2, '0') + ':' + date.getMinutes().toString().padStart(2, '0');
  }

  /**
   * Truncate text
   */
  function truncate(text, maxLength) {
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
  }

  /**
   * Get Avatar HTML
   */
  function getAvatarHTML(avatar) {
    let avatarUrl;

    // Check if avatar exists and is not empty
    if (avatar && avatar !== '' && avatar !== '-' && avatar !== null) {
      avatarUrl = BASE_URL + 'uploads/avatar/' + avatar;
    } else {
      avatarUrl = BASE_URL + 'assets_back/images/users/avatar-1.jpg';
    }

    return `
      <img src="${avatarUrl}" 
           class="rounded-circle" 
           style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.15);" 
           alt="Avatar"
           onerror="this.src='${BASE_URL}assets_back/images/users/avatar-1.jpg'">
    `;
  }

  /**
   * Show error message
   */
  function showError(message) {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: message
    });
  }

  /**
   * Show Edit Form Modal
   */
  function showEditForm(cutiId) {
    console.log('Opening edit form for cuti ID:', cutiId);

    // Load cuti data
    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_all',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          const item = response.data.find(c => c.cuti_id == cutiId);
          if (item) {
            populateEditForm(item);
            loadKaryawanForEdit(item.karyawan_id, item.karyawan_pengganti_id);
            $('#modalEditCuti').modal('show');
          } else {
            showError('Data cuti tidak ditemukan');
          }
        } else {
          showError('Gagal memuat data cuti');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error loading cuti data:', error);
        showError('Terjadi kesalahan saat memuat data');
      }
    });
  }

  /**
   * Populate Edit Form with Data
   */
  function populateEditForm(item) {
    // Set hidden ID
    $('#editCutiId').val(item.cuti_id);

    // Set read-only info
    $('#editNamaKaryawan').text(item.nama_karyawan || '-');
    $('#editNipKaryawan').text(item.nip || '-');
    $('#editJabatanKaryawan').text(item.nama_jabatan || '-');
    $('#editStatusBadge').html(getStatusBadge(item.status_approval));

    // Populate Approved By dropdown then set current value
    populateApprovedByDropdown(item.approved_by);

    // Set form fields
    $('#editTanggalMulai').val(item.tanggal_mulai);
    $('#editTanggalSelesai').val(item.tanggal_selesai);
    $('#editKeterangan').val(item.keterangan || '');

    // Initialize Select2 for Jenis Cuti
    const $jenisSel = $('#editJenisCuti');
    if ($jenisSel.hasClass('select2-hidden-accessible')) {
      $jenisSel.select2('destroy');
    }
    $jenisSel.select2({
      theme: 'bootstrap-5',
      placeholder: '-- Pilih Jenis Cuti --',
      minimumResultsForSearch: Infinity,
      dropdownParent: $('#modalEditCuti'),
      width: '100%',
      templateResult: function(option) {
        if (!option.id) return $('<span class="text-muted">' + option.text + '</span>');
        const color = $(option.element).data('color') || '#6c757d';
        const icon = $(option.element).data('icon') || 'bx-tag';
        return $(
          '<span class="d-flex align-items-center gap-2">' +
          '<i class="bx ' + icon + '" style="color:' + color + ';font-size:18px;"></i>' +
          '<span style="color:#374151;font-size:14px;">' + option.text + '</span>' +
          '</span>'
        );
      },
      templateSelection: function(option) {
        if (!option.id) return option.text;
        const color = $(option.element).data('color') || '#6c757d';
        const icon = $(option.element).data('icon') || 'bx-tag';
        return $(
          '<span class="d-flex align-items-center gap-2">' +
          '<span style="width:24px;height:24px;border-radius:6px;background:' + color + '20;display:inline-flex;align-items:center;justify-content:center;">' +
          '<i class="bx ' + icon + '" style="color:' + color + ';font-size:14px;"></i>' +
          '</span>' +
          '<span class="fw-semibold" style="color:' + color + ';">' + option.text + '</span>' +
          '</span>'
        );
      }
    });
    $jenisSel.val(item.jenis_cuti || '').trigger('change');

    // Note: Karyawan pengganti will be set in loadKaryawanForEdit after Select2 is initialized

    // Calculate and show jumlah hari
    calculateEditCutiDays();

    // Load sisa cuti info (all cuti are considered tahunan)
    loadSisaCutiForEdit(item.karyawan_id, item.cuti_id);
  }

  /**
   * Load daftar Admin Karyawan untuk dropdown Approved By
   */
  function loadAdminKaryawanList() {
    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_admin_karyawan',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          adminKaryawanList = response.data || [];
        }
      }
    });
  }

  /**
   * Populate #editApprovedBy dropdown from adminKaryawanList
   */
  function populateApprovedByDropdown(selectedId) {
    const $sel = $('#editApprovedBy');

    // Destroy Select2 if already initialized
    if ($sel.hasClass('select2-hidden-accessible')) {
      $sel.select2('destroy');
    }

    $sel.empty().append('<option value="">-- Belum Ditentukan --</option>');
    adminKaryawanList.forEach(function(a) {
      const label = a.nama + (a.nip ? ' - ' + a.nip : '');
      $sel.append(`<option value="${a.id}" data-nip="${a.nip || ''}" data-jabatan="${a.jabatan || ''}">${label}</option>`);
    });

    // Initialize Select2 with search
    $sel.select2({
      theme: 'bootstrap-5',
      placeholder: '-- Belum Ditentukan --',
      allowClear: true,
      dropdownParent: $('#modalEditCuti'),
      width: '100%',
      templateResult: function(option) {
        if (!option.id) return $('<span class="text-muted">' + option.text + '</span>');
        const nip = $(option.element).data('nip');
        const jabatan = $(option.element).data('jabatan') || '';
        const isMgr = jabatan.toLowerCase() === 'manager';
        const badgeColor = isMgr ? '#6366f1' : '#0d6efd';
        const badgeBg = isMgr ? '#ede9fe' : '#dbeafe';
        return $(
          '<div class="d-flex align-items-center gap-2">' +
          '<span class="rounded-circle fw-semibold" style="width:32px;height:32px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:13px;background:' + badgeBg + ';color:' + badgeColor + ';">' +
          option.text.charAt(0).toUpperCase() +
          '</span>' +
          '<div>' +
          '<div class="fw-semibold lh-sm" style="font-size:14px;">' + option.text.split(' - ')[0] + '</div>' +
          '<div style="font-size:11px;margin-top:2px;">' +
          (nip ? '<span class="text-muted"><i class="bx bx-id-card me-1"></i>' + nip + '</span>' : '') +
          (jabatan ? '&nbsp;<span class="badge" style="font-size:10px;padding:2px 6px;background:' + badgeBg + ';color:' + badgeColor + ';">' + jabatan + '</span>' : '') +
          '</div>' +
          '</div></div>'
        );
      },
      templateSelection: function(option) {
        if (!option.id) return option.text;
        const nip = $(option.element).data('nip');
        const jabatan = $(option.element).data('jabatan') || '';
        return $(
          '<span class="d-flex align-items-center gap-2">' +
          '<i class="bx bx-user-check text-primary"></i>' +
          '<span>' + option.text.split(' - ')[0] +
          (nip ? ' <small class="text-muted">(' + nip + ')</small>' : '') +
          (jabatan ? ' <small class="text-muted">&middot; ' + jabatan + '</small>' : '') +
          '</span></span>'
        );
      }
    });

    if (selectedId) {
      $sel.val(selectedId).trigger('change');
    }
  }

  /**
   * Load Karyawan List for Edit Dropdown
   */
  function loadKaryawanForEdit(excludeKaryawanId, selectedId) {
    $.ajax({
      url: BASE_URL + 'Back_Karyawan/get_all',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        const select = $('#editKaryawanPengganti');

        // Destroy Select2 if already initialized
        if (select.hasClass('select2-hidden-accessible')) {
          select.select2('destroy');
        }

        select.empty();
        select.append('<option value="">-- Pilih Karyawan Pengganti --</option>');

        if (Array.isArray(response) && response.length > 0) {
          response.sort(function(a, b) {
            const namaA = (a.nama_karyawan || a.nama || '').toUpperCase();
            const namaB = (b.nama_karyawan || b.nama || '').toUpperCase();
            return namaA < namaB ? -1 : (namaA > namaB ? 1 : 0);
          });

          response.forEach(function(karyawan) {
            const id = karyawan.karyawan_id || karyawan.id;
            const nama = karyawan.nama_karyawan || karyawan.nama || 'Unknown';
            const nik = karyawan.nik || karyawan.nip || '';

            // Exclude current karyawan
            if (id != excludeKaryawanId) {
              select.append(`<option value="${id}">${nama} ${nik ? '- ' + nik : ''}</option>`);
            }
          });
        }

        // Initialize Select2 with custom settings
        select.select2({
          theme: 'bootstrap-5',
          placeholder: '-- Pilih Karyawan Pengganti --',
          allowClear: true,
          dropdownParent: $('#modalEditCuti'),
          width: '100%'
        });

        // Set selected value if exists
        if (selectedId) {
          select.val(selectedId).trigger('change');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error loading karyawan list:', error);
      }
    });
  }

  /**
   * Calculate Jumlah Hari for Edit Form
   */
  function calculateEditCutiDays() {
    const tanggalMulai = $('#editTanggalMulai').val();
    const tanggalSelesai = $('#editTanggalSelesai').val();

    if (tanggalMulai && tanggalSelesai) {
      const start = new Date(tanggalMulai);
      const end = new Date(tanggalSelesai);

      if (end >= start) {
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

        $('#editJumlahHariText').text(diffDays);
        $('#editJumlahHariInfo').slideDown();
      } else {
        $('#editJumlahHariInfo').slideUp();
        Swal.fire({
          icon: 'warning',
          title: 'Tanggal Tidak Valid',
          text: 'Tanggal selesai harus setelah atau sama dengan tanggal mulai',
          timer: 2000
        });
      }
    } else {
      $('#editJumlahHariInfo').slideUp();
    }
  }

  /**
   * Load Sisa Cuti Info for Edit
   */
  function loadSisaCutiForEdit(karyawanId, cutiId) {
    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_sisa_cuti',
      type: 'GET',
      data: {
        karyawan_id: karyawanId
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          $('#editSisaCutiText').text(response.data.sisa_cuti + ' hari');
          $('#editSisaCutiInfo').slideDown();
        }
      },
      error: function() {
        $('#editSisaCutiInfo').slideUp();
      }
    });
  }

  /**
   * Update Cuti (Save Edit)
   */
  function updateCuti() {
    const cutiId = $('#editCutiId').val();
    const tanggalMulai = $('#editTanggalMulai').val();
    const tanggalSelesai = $('#editTanggalSelesai').val();
    const jenisCuti = $('#editJenisCuti').val();
    const karyawanPenggantiId = $('#editKaryawanPengganti').val();
    const keterangan = $('#editKeterangan').val();

    // Validation
    if (!tanggalMulai || !tanggalSelesai) {
      Swal.fire({
        icon: 'warning',
        title: 'Validasi',
        text: 'Tanggal mulai dan selesai harus diisi'
      });
      return;
    }

    if (!jenisCuti) {
      Swal.fire({
        icon: 'warning',
        title: 'Validasi',
        text: 'Jenis cuti wajib dipilih'
      });
      $('#editJenisCuti').next('.select2-container').find('.select2-selection').addClass('is-invalid');
      $('#editJenisCuti').addClass('is-invalid').trigger('change');
      return;
    } else {
      $('#editJenisCuti').removeClass('is-invalid');
      $('#editJenisCuti').next('.select2-container').find('.select2-selection').removeClass('is-invalid');
    }

    if (!keterangan || keterangan.trim() === '') {
      Swal.fire({
        icon: 'warning',
        title: 'Validasi',
        text: 'Keterangan/alasan cuti harus diisi'
      });
      return;
    }

    // Confirm update
    Swal.fire({
      title: 'Update Data Cuti?',
      text: 'Apakah Anda yakin ingin menyimpan perubahan?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3b82f6',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Simpan',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        // Disable button
        const $btn = $('#btnSaveEdit');
        $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i> Menyimpan...');

        // Prepare data
        const data = {
          cuti_id: cutiId,
          tanggal_mulai: tanggalMulai,
          tanggal_selesai: tanggalSelesai,
          jenis_cuti: jenisCuti,
          keterangan: keterangan,
          approved_by: $('#editApprovedBy').val() || ''
        };

        // Add karyawan_pengganti_id if selected
        if (karyawanPenggantiId) {
          data.karyawan_pengganti_id = karyawanPenggantiId;
        }

        // Send AJAX request
        $.ajax({
          url: BASE_URL + 'Back_Cuti/api_update',
          type: 'POST',
          data: data,
          dataType: 'json',
          success: function(response) {
            $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Perubahan');

            if (response.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.message || 'Data cuti berhasil diupdate',
                timer: 2000,
                showConfirmButton: false
              });
              $('#modalEditCuti').modal('hide');
              loadCutiData(); // Reload table
              if (selectedKaryawanId) {
                setTimeout(function() {
                  selectKaryawan(selectedKaryawanId);
                }, 600);
              }
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: response.message || 'Gagal mengupdate data cuti'
              });
            }
          },
          error: function(xhr, status, error) {
            console.error('Error updating cuti:', error);
            $btn.prop('disabled', false).html('<i class="bx bx-save"></i> Simpan Perubahan');
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Terjadi kesalahan saat menyimpan data'
            });
          }
        });
      }
    });
  }

  /* ═══════════════════════════════════════════════════════════════
   *  CUTI BERSAMA
   * ═══════════════════════════════════════════════════════════════ */

  var cbAllKaryawan = []; // cache list karyawan

  function showModalCutiBersama() {
    // Reset form
    $('#cbNamaEvent').val('');
    $('#cbTanggalMulai').val('');
    $('#cbTanggalSelesai').val('');
    $('#cbJenisCuti').val('cuti_bersama');
    $('#cbInfoHari').hide();
    $('#cbAlertBelumPilih').hide();

    $('#modalCutiBersama').modal('show');

    // Load karyawan if not yet loaded
    if (cbAllKaryawan.length === 0) {
      cbLoadKaryawan();
    } else {
      cbRenderKaryawan(cbAllKaryawan);
    }
  }

  function cbLoadKaryawan() {
    $('#cbKaryawanList').html('<div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm text-warning me-2"></div> Memuat daftar karyawan...</div>');
    $.ajax({
      url: BASE_URL + 'Back_Karyawan/get_karyawan_with_hak_cuti',
      type: 'GET',
      dataType: 'json',
      success: function(res) {
        if (Array.isArray(res) && res.length > 0) {
          res.sort(function(a, b) {
            return (a.nama_karyawan || a.nama || '').localeCompare(b.nama_karyawan || b.nama || '');
          });
          cbAllKaryawan = res;
          cbRenderKaryawan(cbAllKaryawan);
        } else {
          $('#cbKaryawanList').html('<div class="text-center text-muted py-4"><i class="bx bx-user-x fs-3"></i><br>Tidak ada data karyawan</div>');
        }
      },
      error: function() {
        $('#cbKaryawanList').html('<div class="text-center text-danger py-4"><i class="bx bx-error"></i> Gagal memuat daftar karyawan</div>');
      }
    });
  }

  function cbRenderKaryawan(list) {
    if (list.length === 0) {
      $('#cbKaryawanList').html('<div class="text-center text-muted py-3">Tidak ada karyawan ditemukan</div>');
      cbUpdateCount();
      return;
    }
    let html = '';
    list.forEach(function(k) {
      const id = k.karyawan_id || k.id;
      const nama = k.nama_karyawan || k.nama || 'Unknown';
      const jabatan = k.jabatan || '-';
      const inisial = nama.charAt(0).toUpperCase();
      const checked = $('#cbChk_' + id).is(':checked') ? 'checked' : '';
      html += `
        <div class="col-md-4 col-sm-6 cb-card-wrapper" data-nama="${nama.toLowerCase()}">
          <label class="d-flex align-items-center gap-2 p-2 rounded-3 border cb-karyawan-card ${checked ? 'active' : ''}"
                 style="cursor:pointer;transition:all .15s;${checked ? 'border-color:#f59e0b !important;background:#fffbeb;' : 'border-color:#e2e8f0;background:#fff;'}">
            <input type="checkbox" id="cbChk_${id}" class="cb-chk form-check-input mt-0 flex-shrink-0"
                   value="${id}" ${checked} onchange="cbToggleCard(this)">
            <span class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle fw-bold"
                  style="width:34px;height:34px;background:#fef3c7;color:#92400e;font-size:14px;">${inisial}</span>
            <div class="min-w-0">
              <div class="fw-semibold text-dark lh-sm" style="font-size:13px;">${nama}</div>
              <small class="text-muted" style="font-size:11px;">${jabatan}</small>
            </div>
          </label>
        </div>`;
    });
    $('#cbKaryawanList').html(html);
    cbUpdateCount();
  }

  function cbToggleCard(chk) {
    const label = $(chk).closest('label');
    if (chk.checked) {
      label.css({
        'border-color': '#f59e0b',
        'background': '#fffbeb'
      });
    } else {
      label.css({
        'border-color': '#e2e8f0',
        'background': '#fff'
      });
    }
    cbUpdateCount();
    // live-refresh preview if that tab is visible
    if ($('#tab-preview').is(':visible')) cbRenderPreview($('#cbSearchPreview').val());
  }

  function cbSelectAll(checked) {
    $('.cb-chk').each(function() {
      if (this.checked !== checked) {
        this.checked = checked;
        cbToggleCard(this);
      }
    });
    cbUpdateCount();
  }

  function cbUpdateCount() {
    const n = $('.cb-chk:checked').length;
    const total = cbAllKaryawan.length;
    $('#cbCountBadge').text(n + ' dipilih');
    $('#cbTotalBadge').text(total + ' total');
    if (n > 0) $('#cbAlertBelumPilih').hide();
  }

  function cbSwitchTab(tabId) {
    // Update nav-link active
    $('#cbTabs .nav-link').each(function() {
      if ($(this).data('tab') === tabId) {
        $(this).addClass('active');
      } else {
        $(this).removeClass('active');
      }
    });
    // Show/hide tab panes
    $('.cb-tab-pane').hide();
    $('#' + tabId).show();
    // If switching to preview, re-render
    if (tabId === 'tab-preview') {
      cbRenderPreview('');
    }
  }

  function cbRenderPreview(q) {
    q = (q || '').trim().toLowerCase();
    const checkedIds = {};
    $('.cb-chk:checked').each(function() {
      checkedIds[this.value] = true;
    });

    const countCuti = Object.keys(checkedIds).length;
    const countTotal = cbAllKaryawan.length;
    const countMasuk = countTotal - countCuti;

    $('#cbPreviewCountCuti').text(countCuti);
    $('#cbPreviewCountMasuk').text(countMasuk);
    $('#cbPreviewCountTotal').text(countTotal);

    let html = '';
    let no = 1;
    cbAllKaryawan.forEach(function(k) {
      const id = k.karyawan_id || k.id;
      const nama = k.nama_karyawan || k.nama || '-';
      const jabatan = k.jabatan || '-';
      if (q && nama.toLowerCase().indexOf(q) === -1 && jabatan.toLowerCase().indexOf(q) === -1) return;
      const isCuti = !!checkedIds[id];
      const statusBadge = isCuti ?
        '<span style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap;"><i class="bx bx-calendar-check me-1"></i>Cuti Bersama</span>' :
        '<span style="background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap;"><i class="bx bx-briefcase-alt me-1"></i>Masuk Kerja</span>';
      const rowBg = isCuti ? '#fffbeb' : '';
      html += '<tr style="background:' + rowBg + ';"><td class="text-center" style="padding:8px;">' + (no++) + '</td>' +
        '<td style="padding:8px;"><strong>' + nama + '</strong><br><small style="color:#64748b;font-size:12px;">' + jabatan + ' &bull; ' + (k.nip || '-') + '</small></td>' +
        '<td class="text-center" style="padding:8px;">' + statusBadge + '</td></tr>';
    });
    $('#cbPreviewBody').html(html || '<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data</td></tr>');
  }

  function cbFilterPreview(q) {
    cbRenderPreview(q);
  }

  function cbFilterKaryawan(q) {
    q = q.trim().toLowerCase();
    $('.cb-card-wrapper').each(function() {
      const nama = $(this).data('nama') || '';
      $(this).toggle(nama.includes(q));
    });
  }

  function hitungHariCutiBersama() {
    const s = $('#cbTanggalMulai').val();
    const e = $('#cbTanggalSelesai').val();
    if (s && e) {
      const diff = Math.ceil((new Date(e) - new Date(s)) / 86400000) + 1;
      if (diff >= 1) {
        $('#cbJumlahHari').text(diff);
        $('#cbInfoHari').slideDown();
      } else {
        $('#cbInfoHari').slideUp();
      }
    } else {
      $('#cbInfoHari').slideUp();
    }
  }

  function simpanCutiBersama() {
    const namaEvent = $('#cbNamaEvent').val().trim();
    const tglMulai = $('#cbTanggalMulai').val();
    const tglSelesai = $('#cbTanggalSelesai').val();
    const jenisCuti = $('#cbJenisCuti').val();
    const checkedIds = $('.cb-chk:checked').map(function() {
      return parseInt(this.value);
    }).get();

    // Validasi
    if (!namaEvent) {
      $('#cbNamaEvent').focus();
      Swal.fire('Perhatian', 'Nama event wajib diisi', 'warning');
      return;
    }
    if (!tglMulai || !tglSelesai) {
      Swal.fire('Perhatian', 'Tanggal mulai dan selesai wajib diisi', 'warning');
      return;
    }
    if (new Date(tglSelesai) < new Date(tglMulai)) {
      Swal.fire('Perhatian', 'Tanggal selesai harus setelah tanggal mulai', 'warning');
      return;
    }
    if (checkedIds.length === 0) {
      $('#cbAlertBelumPilih').show();
      return;
    }
    $('#cbAlertBelumPilih').hide();

    Swal.fire({
      icon: 'question',
      title: 'Simpan Cuti Bersama?',
      html: `<strong>${namaEvent}</strong><br>${checkedIds.length} karyawan · ${$('#cbJumlahHari').text()} hari`,
      showCancelButton: true,
      confirmButtonText: 'Ya, Simpan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#f59e0b'
    }).then(function(res) {
      if (!res.isConfirmed) return;

      const $btn = $('#btnSimpanCutiBersama');
      $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin me-1"></i> Menyimpan...');

      $.ajax({
        url: BASE_URL + 'Back_Cuti/api_cuti_bersama',
        type: 'POST',
        data: {
          nama_event: namaEvent,
          tanggal_mulai: tglMulai,
          tanggal_selesai: tglSelesai,
          jenis_cuti: jenisCuti,
          karyawan_ids: JSON.stringify(checkedIds)
        },
        dataType: 'json',
        success: function(response) {
          $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Cuti Bersama');
          if (response.status === 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: response.message,
              timer: 3000,
              showConfirmButton: false
            });
            $('#modalCutiBersama').modal('hide');
            loadCutiData();
          } else {
            Swal.fire('Gagal', response.message || 'Terjadi kesalahan', 'error');
          }
        },
        error: function() {
          $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Cuti Bersama');
          Swal.fire('Error', 'Gagal terhubung ke server', 'error');
        }
      });
    });
  }
</script>