<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Back_HariLibur extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_HariLibur');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->database();
    }

    public function index()
    {
        $data = ['title' => 'Hari Libur Nasional'];
        $this->load->view('back/hari_libur/V_HariLibur', $data);
    }

    public function get_data_hari_libur()
    {
        $data = $this->M_HariLibur->get_all();
        header('Content-Type: application/json');
        echo json_encode(['show_data' => $data]);
    }

    public function get_hari_libur_by_id()
    {
        $id = $this->input->post('id');
        $data = $this->M_HariLibur->get_by_id($id);
        header('Content-Type: application/json');
        if ($data) {
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }

    public function save_data()
    {
        $this->db->db_debug = FALSE;

        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        log_message('debug', 'POST Data Hari Libur: ' . print_r($this->input->post(), true));

        $this->form_validation->set_rules('tanggal_libur', 'Tanggal Libur', 'required|trim');
        $this->form_validation->set_rules('nama_libur', 'Nama Libur', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }

        $data = [
            'tanggal_libur' => $this->input->post('tanggal_libur'),
            'nama_libur' => $this->input->post('nama_libur'),
            'keterangan' => $this->input->post('keterangan')
        ];

        $stat = $this->input->post('stat');
        $success = false;
        $action = '';

        if ($stat == 'edit') {
            $action = 'update';
            $id = $this->input->post('id');

            if (!empty($id)) {
                $success = $this->M_HariLibur->update($id, $data);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'ID tidak valid untuk update']);
                return;
            }
        } else {
            $action = 'simpan';
            $success = $this->M_HariLibur->insert($data);
        }

        if ($success) {
            echo json_encode(['status' => 'success', 'message' => "Data berhasil di-$action"]);
        } else {
            $dberr = $this->db->error();
            $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Terjadi kesalahan database yang tidak diketahui.';

            log_message('error', "DB Error saat $action hari libur: " . $msg);

            echo json_encode([
                'status' => 'error',
                'message' => "Gagal $action data. Pesan Error DB: " . $msg,
                'db_error_code' => $dberr['code']
            ]);
        }
    }

    public function delete_data()
    {
        $this->db->db_debug = FALSE;

        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        $id = $this->input->post('id');

        log_message('debug', 'Delete Hari Libur - POST data: ' . print_r($_POST, true));
        log_message('debug', 'Delete Hari Libur - ID received: ' . $id);

        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan', 'received_id' => $id]);
            return;
        }

        $ok = $this->M_HariLibur->delete($id);
        if ($ok) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
        } else {
            $dberr = $this->db->error();
            $msg = isset($dberr['message']) && !empty($dberr['message']) ? $dberr['message'] : 'Gagal menghapus data';
            echo json_encode(['status' => 'error', 'message' => $msg]);
        }
    }

    /**
     * Get All Hari Libur (untuk dropdown/filter)
     * Returns plain JSON array
     */
    public function get_all()
    {
        header('Content-Type: application/json');
        $data = $this->M_HariLibur->get_all();
        echo json_encode($data);
    }

    /**
     * Get Hari Libur Nasional by Year (untuk laporan absensi)
     * Format response kompatibel dengan format API lama
     */
    public function get_by_year()
    {
        header('Content-Type: application/json');

        $year = $this->input->get('year') ?: date('Y');

        $data = $this->M_HariLibur->get_by_year($year);

        // Format response sesuai format yang diharapkan di frontend
        $holidays = [];
        foreach ($data as $row) {
            $holidays[] = [
                'holiday_date' => $row['tanggal_libur'],
                'holiday_name' => $row['nama_libur'],
                'is_national_holiday' => true,
                'keterangan' => $row['keterangan'],
                'day_name' => date('l', strtotime($row['tanggal_libur']))
            ];
        }

        echo json_encode([
            'status' => 'success',
            'source' => 'database',
            'year' => $year,
            'data' => $holidays
        ]);
    }
}
