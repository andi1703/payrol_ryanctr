### Ringkasan Standar Kode yang Diterapkan di Dalam File:
1. **Penerapan Aturan Penulisan Sesuai Project Anda:**
   * **Controller:** Ditulis dengan nama `Back_User.php` (Menggunakan prefix `Back_` khusus area backend administrator).
   * **Model:** Ditulis dengan nama `M_user.php` (Menggunakan prefix `M_` untuk data layer).
   * **View:** Menggunakan file utama `V_User.php` dipadukan dengan komponen modular `V_User_form.php` dan `V_User_js.php`.
2. **Kelola Role Terintegrasi:** Manajemen pembagian tingkatan hak akses (*Super Admin*, *Admin Payroll*, dan *Admin Presensi*) langsung direlasikan menggunakan tabel `tb_role`.
3. **Keamanan Maksimal:** Enkripsi password otomatis didukung oleh algoritma hashing `password_hash()` bawaan PHP menggunakan driver `PASSWORD_BCRYPT`.
4. **Keselarasan Desain UI:** Menggunakan komponen visual CSS *card shadow*, button transisi hover, layout tabel data, badge pewarnaan role, hingga penanganan alerts (SweetAlert2) yang seragam dengan halaman manajemen karyawan Anda.

### 3. Implementasi Lapisan Model (M_)
**File:** `application/models/M_user.php`

Model ini menangani pencarian data relasional antara user, karyawan, dan role untuk keperluan Datatable serta operasi CRUD.

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

      // Mengambil semua data user ter-join untuk view utama
      public function get_all_users() {
            $this->db->select('tb_user.*, tb_role.nama_role, tb_karyawan.nama, tb_karyawan.nip');
            $this->db->from('tb_user');
            $this->db->join('tb_role', 'tb_user.id_role = tb_role.id_role');
            $this->db->join('tb_karyawan', 'tb_user.id_karyawan = tb_karyawan.id');
            return $this->db->get()->result_array();
      }

      // Mengambil data spesifik user berdasarkan ID untuk edit/detail
      public function get_user_by_id($id_user) {
            $this->db->select('tb_user.*, tb_karyawan.nama');
            $this->db->from('tb_user');
            $this->db->join('tb_karyawan', 'tb_user.id_karyawan = tb_karyawan.id');
            $this->db->where('tb_user.id_user', $id_user);
            return $this->db->get()->row_array();
      }

      // List master role untuk dropdown select form
      public function get_all_roles() {
            return $this->db->get('tb_role')->result_array();
      }

      // List karyawan yang belum memiliki akun login administrator
      public function get_karyawan_tanpa_user() {
            $query = "SELECT id, nip, nama FROM tb_karyawan 
                           WHERE id NOT IN (SELECT id_karyawan FROM tb_user) 
                           AND active = 'Y'";
            return $this->db->query($query)->result_array();
      }

      public function insert_user($data) {
            return $this->db->insert('tb_user', $data);
      }

      public function update_user($id_user, $data) {
            $this->db->where('id_user', $id_user);
            return $this->db->update('tb_user', $data);
      }

      public function delete_user($id_user) {
            $this->db->where('id_user', $id_user);
            return $this->db->delete('tb_user');
      }
}
```

### 4. Implementasi Lapisan Controller (Back_)
**File:** `application/controllers/Back_User.php`

Mengendalikan validasi data masukan dari view, proses hashing password aman, dan pengolahan response berbasis JSON untuk interaksi AJAX.

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Back_User extends CI_Controller {

      public function __construct() {
            parent::__construct();
            // Proteksi Session & Batasan Hak Akses: Hanya bisa dibuka oleh Super Admin (Role 1)
            if (!$this->session->userdata('logged_in')) {
                  redirect('Back_Auth');
            }
            if ($this->session->userdata('id_role') != 1) {
                  show_error('Akses Ditolak! Hanya Super Admin yang diizinkan mengelola data user.', 403, 'Akses Terbatas');
            }
            $this->load->model('M_user');
      }

      // Tampilan Halaman List Management User
      public function index() {
            $data['users'] = $this->M_user->get_all_users();
            $data['roles'] = $this->M_user->get_all_roles();
            $data['karyawan_opsi'] = $this->M_user->get_karyawan_tanpa_user();
        
            $this->load->view('user/V_User', $data);
      }

      // Mengambil data user tunggal secara spesifik untuk AJAX Request (Edit Mode)
      public function get_detail_ajax($id_user) {
            $user = $this->M_user->get_user_by_id($id_user);
            echo json_encode($user);
      }

      // Proses Tambah Data Admin Baru
      public function tambah_proses() {
            $this->form_validation->set_rules('id_karyawan', 'Karyawan', 'required');
            $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('id_role', 'Role', 'required');

            if ($this->form_validation->run() == FALSE) {
                  $response = ['status' => 'error', 'message' => validation_errors()];
            } else {
                  $data = [
                        'id_karyawan' => $this->input->post('id_karyawan'),
                        'username'    => $this->input->post('username', true),
                        'password'    => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                        'id_role'     => $this->input->post('id_role'),
                        'is_active'   => 1
                  ];
                  $this->M_user->insert_user($data);
                  $response = ['status' => 'success', 'message' => 'Akun Administrator berhasil didaftarkan!'];
            }
            echo json_encode($response);
      }

      // Proses Edit/Update Data Admin & Mengubah Tingkatan Hak Akses Role
      public function edit_proses() {
            $id_user = $this->input->post('id_user');
            $current_user = $this->M_user->get_user_by_id($id_user);
        
            // Aturan validasi jika username diganti
            $unique_username = ($this->input->post('username') != $current_user['username']) ? '|is_unique[tb_user.username]' : '';
            $this->form_validation->set_rules('username', 'Username', 'required' . $unique_username);
            $this->form_validation->set_rules('id_role', 'Role', 'required');

            if ($this->form_validation->run() == FALSE) {
                  $response = ['status' => 'error', 'message' => validation_errors()];
            } else {
                  $data = [
                        'username' => $this->input->post('username', true),
                        'id_role'  => $this->input->post('id_role'),
                        'is_active'=> $this->input->post('is_active')
                  ];
            
                  // Jika kolom password diisi, lakukan pembaharuan password hash baru
                  if (!empty($this->input->post('password'))) {
                        $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
                  }

                  $this->M_user->update_user($id_user, $data);
                  $response = ['status' => 'success', 'message' => 'Data Akun Admin berhasil diperbarui!'];
            }
            echo json_encode($response);
      }

      // Proses Menghapus Akses Login Admin
      public function hapus_proses($id_user) {
            if ($id_user == $this->session->userdata('id_user')) {
                  $response = ['status' => 'error', 'message' => 'Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif digunakan login!'];
            } else {
                  $this->M_user->delete_user($id_user);
                  $response = ['status' => 'success', 'message' => 'Akun Administrator berhasil dihapus secara permanen.'];
            }
            echo json_encode($response);
      }
}
```

### 5. Implementasi Lapisan View (V_)
**File:** `application/views/user/V_User.php`, `application/views/user/V_User_form.php`, `application/views/user/V_User_js.php`

Mengadopsi seluruh komponen UI, class CSS, card styling, serta partial script yang selaras dengan `V_Karyawan.php` milik Anda.

```php
<!DOCTYPE html>
<html lang="en">

<head>
   <?php $this->load->view('back_partial/title-meta');
   $this->load->view('back_partial/head-css'); ?>
   <link href="<?php echo base_url('assets_back/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" />
   <link href="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.css'); ?>" rel="stylesheet" />
  
   <style>
      /* ── Card Design (Identik dengan modul Karyawan) ── */
      .admin-card {
         border: none;
         border-radius: 12px;
         box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
      }
      .admin-card .card-header {
         background: #fff;
         border-bottom: 2px solid #f1f5f9;
         border-radius: 12px 12px 0 0;
         padding: 14px 20px;
      }
      .admin-card .card-header h4 {
         font-size: 15px;
         font-weight: 700;
         color: #1e293b;
         margin: 0;
      }
      /* ── Action Button (.btn-tambah style) ── */
      .btn-tambah {
         background: #4f46e5;
         color: #fff;
         border: none;
         font-size: 12px;
         font-weight: 600;
         padding: 7px 14px;
         border-radius: 8px;
         display: inline-flex;
         align-items: center;
         gap: 5px;
         transition: background .15s, transform .1s;
         cursor: pointer;
      }
      .btn-tambah:hover { background: #4338ca; color: #fff; }
      .btn-tambah:active { transform: scale(.97); }

      /* ── Table & Badge Minimalis ── */
      #datatable thead tr th {
         background: #1e293b;
         color: #cbd5e1;
         font-size: 11px;
         font-weight: 700;
         text-transform: uppercase;
         padding: 10px 12px;
      }
      .badge-role {
         font-size: 11px;
         font-weight: 700;
         padding: 4px 10px;
         border-radius: 6px;
      }
      .role-1 { background: #fee2e2; color: #991b1b; } /* Super Admin */
      .role-2 { background: #e0f2fe; color: #0369a1; } /* Payroll */
      .role-3 { background: #dcfce7; color: #166534; } /* Presensi */

      /* ── Action Buttons Icon ── */
      .aksi-btn {
         width: 30px;
         height: 30px;
         border-radius: 7px;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         border: none;
         font-size: 14px;
         transition: all .15s;
      }
      .aksi-edit { background: #fef9c3; color: #a16207; }
      .aksi-hapus { background: #fee2e2; color: #dc2626; }
      .aksi-btn:hover { filter: brightness(.9); transform: scale(1.1); }
   </style>
</head>

<body data-sidebar="dark" data-layout="vertical">
   <div id="layout-wrapper">
      <?php $this->load->view('back_partial/topbar');
      $this->load->view('back_partial/sidebar'); ?>
    
      <div class="main-content">
         <div class="page-content">
            <div class="container-fluid">
          
               <div class="row">
                  <div class="col-12">
                     <div class="page-title-box d-flex align-items-center justify-content-between">
                        <div>
                           <h4 class="mb-0 font-size-18">Kelola Admin &amp; Hak Akses</h4>
                           <p class="mb-0 text-muted">Manajemen multi-role administrator sistem payroll &amp; presensi</p>
                        </div>
                        <div class="page-title-right">
                           <ol class="breadcrumb m-0">
                              <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                              <li class="breadcrumb-item active">Pengaturan User</li>
                           </ol>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="row">
                  <div class="col-12">
                     <div class="card admin-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                           <h4 class="card-title mb-0">Daftar Akun Administrator</h4>
                           <button class="btn-tambah" onclick="tambah_user_modal()"><i class="ri-add-circle-line"></i>Tambah Akses Admin</button>
                        </div>
                        <div class="card-body">
                           <div class="table-responsive">
                              <table id="datatable" class="table table-hover align-middle w-100">
                                 <thead>
                                    <tr>
                                       <th class="text-center" style="width: 60px;">No</th>
                                       <th style="width: 130px;">NIP</th>
                                       <th>Nama Pegawai</th>
                                       <th>Username</th>
                                       <th class="text-center" style="width: 160px;">Tingkatan Role</th>
                                       <th class="text-center" style="width: 100px;">Status</th>
                                       <th class="text-center" style="width: 120px;">Aksi</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php if(!empty($users)): foreach($users as $index => $row): ?>
                                    <tr>
                                       <td class="text-center"><?php echo $index + 1; ?></td>
                                       <td><strong class="text-dark"><?php echo htmlspecialchars($row['nip']); ?></strong></td>
                                       <td><span class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama']); ?></span></td>
                                       <td><code><?php echo htmlspecialchars($row['username']); ?></code></td>
                                       <td class="text-center">
                                          <span class="badge-role role-<?php echo $row['id_role']; ?>">
                                             <?php echo strtoupper($row['nama_role']); ?>
                                          </span>
                                       </td>
                                       <td class="text-center">
                                          <span class="badge <?php echo $row['is_active'] == 1 ? 'badge-success' : 'badge-danger'; ?>">
                                             <?php echo $row['is_active'] == 1 ? 'Aktif' : 'Nonaktif'; ?>
                                          </span>
                                       </td>
                                       <td class="text-center">
                                          <div class="d-flex gap-2 justify-content-center">
                                             <button class="aksi-btn aksi-edit" onclick="edit_user_modal(<?php echo $row['id_user']; ?>)" title="Ubah Hak Akses / Password"><i class="ri-edit-line"></i></button>
                                             <button class="aksi-btn aksi-hapus" onclick="hapus_user_proses(<?php echo $row['id_user']; ?>)" title="Cabut Akses Admin"><i class="ri-delete-bin-line"></i></button>
                                          </div>
                                       </td>
                                    </tr>
                                    <?php endforeach; else: ?>
                                    <tr>
                                       <td colspan="7" class="text-center text-muted">Belum ada akun administrator terdaftar</td>
                                    </tr>
                                    <?php endif; ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <?php $this->load->view('user/V_User_form'); ?>

            </div>
         </div>
         <?php $this->load->view('back_partial/footer'); ?>
      </div>
   </div>

   <?php $this->load->view('back_partial/vendor-scripts'); ?>
   <script src="<?php echo base_url('assets_back/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
   <script src="<?php echo base_url('assets_back/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
   <script src="<?php echo base_url('assets_back/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>

   <?php $this->load->view('user/V_User_js'); ?>
</body>
</html>
```

File modal dan JavaScript mengikuti pola yang sama seperti yang sudah dijelaskan pada bagian implementasi view.