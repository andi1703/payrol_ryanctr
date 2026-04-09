<script>
  const BASE_URL = '<?php echo base_url(); ?>';
  var adminKaryawanList = [];

  // Pagination state
  var allCutiData = [];
  var currentPage = 1;
  var perPage = 10;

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

    loadCutiData();
    loadAdminKaryawanList(); // Load daftar admin untuk dropdown Approved By

    // Per-page change
    $(document).on('change', '#perPageSelect', function() {
      perPage = parseInt($(this).val()) || 10;
      currentPage = 1;
      renderPage();
    });

    // Filter button
    $('#btnFilter').click(function() {
      loadCutiData();
    });

    // Reset filter button
    $('#btnResetFilter').click(function() {
      $('#filterStatus').val('');
      $('#filterTahun').val('<?php echo date('Y'); ?>');
      $('#filterBulan').val('');
      loadCutiData();
    });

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
          currentPage = 1;
          renderPage();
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
   * Render current page slice
   */
  function renderPage() {
    const total = allCutiData.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = Math.min(start + perPage, total);
    const slice = allCutiData.slice(start, end);

    renderTable(slice, start);
    renderPagination(total, totalPages);

    // Sync per-page selector
    $('#perPageSelect').val(perPage);
  }

  /**
   * Render pagination buttons
   */
  function renderPagination(total, totalPages) {
    const start = total === 0 ? 0 : (currentPage - 1) * perPage + 1;
    const end = Math.min(currentPage * perPage, total);

    const info = total === 0 ?
      'Tidak ada data' :
      'Menampilkan <strong>' + start + '</strong> – <strong>' + end + '</strong> dari <strong>' + total + '</strong> data';
    $('#tableInfoText').html(info);
    $('#paginationInfoBottom').html(info);

    const $ul = $('#paginationControls').empty();
    if (totalPages <= 1) return;

    // Prev
    $ul.append(
      '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '">' +
      '<a class="page-link" href="#" data-page="' + (currentPage - 1) + '" style="border-radius:8px;"><i class="bx bx-chevron-left"></i></a>' +
      '</li>'
    );

    // Page numbers (show max 5 around current)
    const range = 2;
    let pageStart = Math.max(1, currentPage - range);
    let pageEnd = Math.min(totalPages, currentPage + range);
    if (pageStart > 1) {
      $ul.append('<li class="page-item"><a class="page-link" href="#" data-page="1" style="border-radius:8px;">1</a></li>');
      if (pageStart > 2) $ul.append('<li class="page-item disabled"><span class="page-link" style="border-radius:8px;">…</span></li>');
    }
    for (let p = pageStart; p <= pageEnd; p++) {
      $ul.append(
        '<li class="page-item ' + (p === currentPage ? 'active' : '') + '">' +
        '<a class="page-link" href="#" data-page="' + p + '" style="border-radius:8px;' + (p === currentPage ? 'background:linear-gradient(135deg,#667eea,#764ba2);border-color:#667eea;' : '') + '">' + p + '</a>' +
        '</li>'
      );
    }
    if (pageEnd < totalPages) {
      if (pageEnd < totalPages - 1) $ul.append('<li class="page-item disabled"><span class="page-link" style="border-radius:8px;">…</span></li>');
      $ul.append('<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '" style="border-radius:8px;">' + totalPages + '</a></li>');
    }

    // Next
    $ul.append(
      '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '">' +
      '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '" style="border-radius:8px;"><i class="bx bx-chevron-right"></i></a>' +
      '</li>'
    );

    // Click handler
    $ul.find('a[data-page]').on('click', function(e) {
      e.preventDefault();
      const p = parseInt($(this).data('page'));
      if (p >= 1 && p <= totalPages && p !== currentPage) {
        currentPage = p;
        renderPage();
        $('html, body').animate({
          scrollTop: $('#tableCuti').offset().top - 80
        }, 200);
      }
    });
  }

  /**
   * Render table rows
   */
  function renderTable(data, offset) {
    offset = offset || 0;
    const tbody = $('#cutiTableBody');
    tbody.empty();

    if (data.length === 0) {
      tbody.html(`
                <tr>
                    <td colspan="10" class="text-center">
                        <i class="bx bx-info-circle font-size-24 text-muted"></i>
                        <p class="text-muted mt-2">Tidak ada data pengajuan cuti</p>
                    </td>
                </tr>
            `);
      return;
    }

    data.forEach(function(item, index) {
      const statusBadge = getStatusBadge(item.status_approval);
      const jenisBadge = getJenisBadge(item.jenis_cuti);
      const actionButtons = getActionButtons(item);
      const rowNo = offset + index + 1;

      // Format karyawan pengganti
      let karyawanPengganti = '-';
      if (item.nama_karyawan_pengganti) {
        karyawanPengganti = `<strong>${item.nama_karyawan_pengganti}</strong><br>
                            <small class="text-muted">${item.jabatan_karyawan_pengganti || '-'}</small>`;
      } else {
        karyawanPengganti = '<span class="text-muted"><i>Tidak ada pengganti</i></span>';
      }

      const row = `
                <tr>
                    <td class="text-center">${rowNo}</td>
                    <td>
                        <strong>${item.nama_karyawan || '-'}</strong><br>
                        <small class="text-muted">${item.nama_jabatan || '-'} &bull; ${item.nip || '-'}</small>
                    </td>
                    <td class="text-center">${statusBadge}</td>
                    <td class="text-center">${formatDate(item.tanggal_mulai)}</td>
                    <td class="text-center">${formatDate(item.tanggal_selesai)}</td>
                    <td class="text-center">
                        <span class="badge bg-primary"><i class="bx bx-calendar-week me-1"></i>${item.jumlah_hari} hari</span>
                    </td>
                    <td class="text-center">${jenisBadge}</td>
                    <td>
                        <small>${karyawanPengganti}</small>
                    </td>
                    <td>
                        <small class="text-muted">${item.keterangan ? truncate(item.keterangan, 60) : '-'}</small>
                    </td>
                    <td class="text-center">${actionButtons}</td>
                </tr>
            `;
      tbody.append(row);
    });
  }

  /**
   * Update summary cards
   */
  function updateSummary(data) {
    const total = data.length;
    const pending = data.filter(item => item.status_approval === 'pending').length;
    const approved = data.filter(item => item.status_approval === 'approved').length;
    const rejected = data.filter(item => item.status_approval === 'rejected').length;

    $('#totalPengajuan').text(total);
    $('#totalPending').text(pending);
    $('#totalApproved').text(approved);
    $('#totalRejected').text(rejected);
  }

  /**
   * Get status badge HTML with larger, more readable fonts
   */
  function getStatusBadge(status) {
    const badges = {
      'pending': '<span class="badge bg-warning"><i class="bx bx-time-five me-1"></i>Pending</span>',
      'approved': '<span class="badge bg-success"><i class="bx bx-check-circle me-1"></i>Approved</span>',
      'rejected': '<span class="badge bg-danger"><i class="bx bx-x-circle me-1"></i>Rejected</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
  }

  /**
   * Get jenis cuti badge HTML with icons and larger fonts
   */
  function getJenisBadge(jenis) {
    const badges = {
      'tahunan': '<span class="badge bg-info"><i class="bx bx-calendar me-1"></i>Tahunan</span>',
      'sakit': '<span class="badge bg-warning"><i class="bx bx-plus-medical me-1"></i>Sakit</span>',
      'izin': '<span class="badge bg-secondary"><i class="bx bx-message-square-detail me-1"></i>Izin</span>',
      'lainnya': '<span class="badge bg-dark"><i class="bx bx-dots-horizontal-rounded me-1"></i>Lainnya</span>',
      'cuti_bersama': '<span class="badge" style="background:linear-gradient(135deg,#f59e0b,#d97706);"><i class="bx bx-group me-1"></i>Bersama</span>'
    };
    return badges[jenis] || '<span class="badge bg-secondary">' + jenis + '</span>';
  }

  /**
   * Get action buttons based on status
   */
  function getActionButtons(item) {
    if (item.status_approval === 'pending') {
      return `
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-success" onclick="approveCuti(${item.cuti_id})" title="Approve">
                        <i class="bx bx-check"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="showRejectModal(${item.cuti_id})" title="Reject">
                        <i class="bx bx-x"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-warning" onclick="showEditForm(${item.cuti_id})" title="Edit">
                        <i class="bx bx-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-info" onclick="showDetail(${item.cuti_id})" title="Detail">
                        <i class="bx bx-info-circle"></i>
                    </button>
                </div>
            `;
    } else {
      return `
                <button type="button" class="btn btn-sm btn-info" onclick="showDetail(${item.cuti_id})" title="Detail">
                    <i class="bx bx-info-circle"></i> Detail
                </button>
            `;
    }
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
   * Show detail modal
   */
  function showDetail(cutiId) {
    // Find the cuti data
    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_all',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          const item = response.data.find(c => c.cuti_id == cutiId);
          if (item) {
            // Load sisa cuti if jenis_cuti is tahunan
            if (item.jenis_cuti === 'tahunan') {
              loadSisaCutiForDetail(item);
            } else {
              renderDetailModal(item, null);
            }
          }
        }
      }
    });
  }

  /**
   * Load sisa cuti for detail modal
   */
  function loadSisaCutiForDetail(item) {
    $.ajax({
      url: BASE_URL + 'Back_Cuti/api_get_sisa_cuti',
      type: 'GET',
      data: {
        karyawan_id: item.karyawan_id
      },
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          renderDetailModal(item, response.data);
        } else {
          renderDetailModal(item, null);
        }
      },
      error: function() {
        renderDetailModal(item, null);
      }
    });
  }

  /**
   * Render detail modal content
   */
  function renderDetailModal(item, sisaCutiData) {
    const statusBadge = getStatusBadge(item.status_approval);
    const jenisBadge = getJenisBadge(item.jenis_cuti);

    let approvalInfo = '';
    if (item.status_approval === 'approved') {
      const approverInfo = item.nama_approver ?
        `<div class="mt-2" style="background:rgba(16,185,129,.10); padding:8px 12px; border-radius:6px;">
            <small class="text-muted" style="font-size:11px;">Disetujui Oleh:</small><br>
            <strong style="color:#047857; font-size:13px;">${item.nama_approver}</strong>
            <span class="text-muted" style="font-size:11px;"> &bull; ${item.jabatan_approver || ''}</span>
           </div>` : '';
      approvalInfo = `
                <!-- Status Approved Card -->
                <div class="card border-0" style="background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%); border-left: 4px solid #10b981; border-radius: 12px;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start">
                            <i class="bx bx-check-circle" style="font-size: 28px; color: #059669; margin-right: 12px; flex-shrink:0;"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1" style="color: #047857; font-weight: 700; font-size: 14px;">Status: Disetujui</h6>
                                ${item.approved_at ? '<small class="text-muted" style="font-size: 12px;">Tanggal: ' + formatDateTime(item.approved_at) + '</small>' : ''}
                                ${approverInfo}
                            </div>
                        </div>
                    </div>
                </div>
            `;
    } else if (item.status_approval === 'rejected') {
      const rejectorInfo = item.nama_approver ?
        `<div class="mt-2" style="background:rgba(239,68,68,.08); padding:8px 12px; border-radius:6px;">
            <small class="text-muted" style="font-size:11px;">Diproses Oleh:</small><br>
            <strong style="color:#991b1b; font-size:13px;">${item.nama_approver}</strong>
            <span class="text-muted" style="font-size:11px;"> &bull; ${item.jabatan_approver || ''}</span>
           </div>` : '';
      approvalInfo = `
                <!-- Status Rejected Card -->
                <div class="card border-0" style="background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%); border-left: 4px solid #ef4444; border-radius: 12px;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start">
                            <i class="bx bx-x-circle" style="font-size: 28px; color: #dc2626; margin-right: 12px; margin-top: 2px; flex-shrink:0;"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1" style="color: #991b1b; font-weight: 700; font-size: 14px;">Status: Ditolak</h6>
                                ${item.approved_at ? '<small class="text-muted d-block mb-2" style="font-size: 12px;">Tanggal: ' + formatDateTime(item.approved_at) + '</small>' : ''}
                                ${item.rejection_reason ? '<div class="mt-2" style="background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 6px;"><small class="text-muted d-block mb-1" style="font-size: 11px;">Alasan Penolakan:</small><p class="mb-0" style="color: #991b1b; font-size: 13px;">' + item.rejection_reason + '</p></div>' : ''}
                                ${rejectorInfo}
                            </div>
                        </div>
                    </div>
                </div>
            `;
    }

    // Sisa Cuti Info (only for jenis_cuti = tahunan)
    let sisaCutiInfo = '';
    if (item.jenis_cuti === 'tahunan' && sisaCutiData) {
      sisaCutiInfo = `
            <!-- Sisa Cuti Card -->
            <div class="card border-0 mb-3" style="background: linear-gradient(135deg, #fff3cd 0%, #fff9e6 100%); border-left: 4px solid #ffc107; border-radius: 12px;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start">
                        <i class="bx bx-calendar-event" style="font-size: 28px; color: #f59e0b; margin-right: 12px; margin-top: 4px;"></i>
                        <div class="flex-grow-1">
                            <h6 class="mb-3" style="color: #92400e; font-weight: 700; font-size: 14px;">Informasi Sisa Cuti Tahunan</h6>
                            <div class="row g-2">
                                <div class="col-3 text-center">
                                    <small class="text-muted d-block mb-1" style="font-size: 10px;">Hak Cuti</small>
                                    <strong style="color: #059669; font-size: 15px;">${sisaCutiData.hak_cuti_tahunan} hari</strong>
                                </div>
                                <div class="col-3 text-center">
                                    <small class="text-muted d-block mb-1" style="font-size: 10px;">Cuti Bersama</small>
                                    <strong style="color: #f59e0b; font-size: 15px;">${sisaCutiData.total_cuti_bersama || 0} hari</strong>
                                </div>
                                <div class="col-3 text-center">
                                    <small class="text-muted d-block mb-1" style="font-size: 10px;">Cuti Terpakai</small>
                                    <strong style="color: #dc2626; font-size: 15px;">${sisaCutiData.cuti_terpakai} hari</strong>
                                </div>
                                <div class="col-3 text-center">
                                    <small class="text-muted d-block mb-1" style="font-size: 10px;">Sisa Cuti</small>
                                    <strong style="color: #2563eb; font-size: 15px;">${sisaCutiData.sisa_cuti} hari</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
      `;
    }

    const content = `
            <!-- Karyawan Info Card -->
            <div class="card border-0 mb-3" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px;">
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    ${getAvatarHTML(item.avatar)}
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-0" style="font-weight: 700; color: #1e293b;">${item.nama_karyawan}</h5>
                                    <p class="text-muted mb-0" style="font-size: 13px;">NIP: ${item.nip || '-'}</p>
                                </div>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Jabatan</small>
                                <span style="font-size: 14px; color: #475569;">${item.nama_jabatan || '-'}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Periode Cuti</small>
                                <div class="d-flex align-items-center">
                                    <i class="bx bx-calendar text-primary me-2" style="font-size: 18px;"></i>
                                    <div>
                                        <div style="font-size: 14px; font-weight: 600; color: #1e293b;">${formatDate(item.tanggal_mulai)}</div>
                                        <small class="text-muted">s/d</small>
                                        <div style="font-size: 14px; font-weight: 600; color: #1e293b;">${formatDate(item.tanggal_selesai)}</div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah Hari</small>
                                <span class="badge bg-primary" style="font-size: 13px; padding: 6px 12px;">${item.jumlah_hari} hari</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            ${sisaCutiInfo}
            
            ${item.nama_karyawan_pengganti ? `
            <!-- Karyawan Pengganti Card -->
            <div class="card border-0 mb-3" style="background: linear-gradient(135deg, #e0f7fa 0%, #f0fdfa 100%); border-left: 4px solid #06b6d4; border-radius: 12px;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bx bx-user-check" style="font-size: 24px; color: #0891b2; margin-right: 10px;"></i>
                        <h6 class="mb-0" style="color: #0e7490; font-weight: 700; font-size: 14px;">Karyawan Pengganti</h6>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <small class="text-muted d-block" style="font-size: 11px;">Nama</small>
                            <strong style="color: #164e63; font-size: 14px;">${item.nama_karyawan_pengganti}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block" style="font-size: 11px;">NIP</small>
                            <span style="color: #475569; font-size: 13px;">${item.nip_karyawan_pengganti || '-'}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block" style="font-size: 11px;">Jabatan</small>
                            <span style="color: #475569; font-size: 13px;">${item.jabatan_karyawan_pengganti || '-'}</span>
                        </div>
                    </div>
                </div>
            </div>
            ` : ''}
            
            <!-- Keterangan Card -->
            <div class="card border-0 mb-3" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bx bx-message-square-detail" style="font-size: 20px; color: #6366f1; margin-right: 8px;"></i>
                        <h6 class="mb-0" style="color: #374151; font-weight: 700; font-size: 13px;">Keterangan</h6>
                    </div>
                    <p class="mb-0" style="color: #4b5563; font-size: 14px; line-height: 1.6;">${item.keterangan || '-'}</p>
                </div>
            </div>
            ${approvalInfo}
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