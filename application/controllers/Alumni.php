<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    private $alumni_user = 'alumni';
    private $alumni_pass = 'sij2026';

    private $admin_user  = 'admin';
    private $admin_pass  = 'sij2024';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Alumni_model');
        $this->load->library(['form_validation', 'session', 'pagination', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    private function _cek_akses_direktori()
    {
        if (!$this->session->userdata('is_alumni') && !$this->session->userdata('is_admin')) {
            redirect('alumni/login_alumni');
        }
    }

    private function _cek_admin()
    {
        if (!$this->session->userdata('is_admin')) {
            $this->session->set_flashdata('error', 'Akses ditolak! Silakan login sebagai Administrator.');
            redirect('alumni/admin');
        }
    }

    private function _upload_foto($old_foto = null)
    {
        if (empty($_FILES['foto']['name'])) {
            return $old_foto;
        }

        $upload_path = FCPATH . 'assets/uploads/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            if (!empty($old_foto) && file_exists($upload_path . $old_foto)) {
                @unlink($upload_path . $old_foto);
            }
            return $this->upload->data('file_name');
        }

        $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
        return $old_foto;
    }

    // Halaman Gerbang Masuk Alumni (/alumni/login_alumni)
    public function login_alumni()
    {
        if ($this->session->userdata('is_alumni') || $this->session->userdata('is_admin')) {
            redirect('alumni');
        }

        if ($this->input->method() === 'post') {
            $username = $this->input->post('username', true);
            $password = $this->input->post('password', true);

            if ($username === $this->alumni_user && $password === $this->alumni_pass) {
                $this->session->set_userdata('is_alumni', true);
                $this->session->set_flashdata('pesan', 'Selamat datang di Direktori Alumni SIJ.');
                redirect('alumni');
            } else {
                $this->session->set_flashdata('error', 'Username atau Kode Akses Alumni salah!');
                redirect('alumni/login_alumni');
            }
        }

        $data['judul'] = 'Masuk Direktori Alumni - Sekolah Indonesia Jeddah';
        $data['mode_login'] = 'alumni';
        $this->load->view('alumni/login', $data);
    }

    // Halaman Login Administrator (/alumni/admin)
    public function admin()
    {
        if ($this->session->userdata('is_admin')) {
            redirect('alumni');
        }

        $data['judul'] = 'Login Administrator - SIJ Alumni Connect';
        $data['mode_login'] = 'admin';
        $this->load->view('alumni/login', $data);
    }

    public function login()
    {
        if ($this->session->userdata('is_admin')) {
            redirect('alumni');
        }

        if ($this->input->method() !== 'post') {
            redirect('alumni/admin');
        }

        $username = $this->input->post('username', true);
        $password = $this->input->post('password', true);

        if ($username === $this->admin_user && $password === $this->admin_pass) {
            $this->session->set_userdata('is_admin', true);
            $this->session->set_flashdata('pesan', 'Berhasil masuk sebagai Administrator.');
            redirect('alumni');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password Admin salah!');
            redirect('alumni/admin');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata(['is_admin', 'is_alumni']);
        $this->session->set_flashdata('pesan', 'Anda telah keluar dari sistem.');
        redirect('alumni/login_alumni');
    }

    // Halaman Utama (Wajib Login Alumni atau Admin)
    public function index()
    {
        $this->_cek_akses_direktori();

        $keyword  = $this->input->get('keyword', true);
        $kategori = $this->input->get('kategori', true);
        $tahun    = $this->input->get('tahun', true);

        $config['base_url']             = base_url('alumni/index');
        $config['total_rows']           = $this->Alumni_model->count_alumni($keyword, $kategori, $tahun);
        $config['per_page']             = 10;
        $config['uri_segment']          = 3;
        $config['reuse_query_string']   = true;

        $config['full_tag_open']        = '<nav><ul class="pagination pagination-sm mb-0 justify-content-end">';
        $config['full_tag_close']       = '</ul></nav>';
        $config['first_link']           = '&laquo;';
        $config['first_tag_open']       = '<li class="page-item">';
        $config['first_tag_close']      = '</li>';
        $config['last_link']            = '&raquo;';
        $config['last_tag_open']        = '<li class="page-item">';
        $config['last_tag_close']       = '</li>';
        $config['next_link']            = '&rsaquo;';
        $config['next_tag_open']        = '<li class="page-item">';
        $config['next_tag_close']       = '</li>';
        $config['prev_link']            = '&lsaquo;';
        $config['prev_tag_open']        = '<li class="page-item">';
        $config['prev_tag_close']       = '</li>';
        $config['cur_tag_open']         = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']        = '</span></li>';
        $config['num_tag_open']         = '<li class="page-item">';
        $config['num_tag_close']        = '</li>';
        $config['attributes']           = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        $start = ($this->uri->segment(3)) ? (int) $this->uri->segment(3) : 0;

        $data['judul']         = 'Buku Kontak & Data Alumni SIJ';
        $data['alumni']        = $this->Alumni_model->get_alumni($config['per_page'], $start, $keyword, $kategori, $tahun);
        $data['pagination']    = $this->pagination->create_links();
        $data['start']         = $start;
        $data['keyword']       = $keyword;
        $data['kategori']      = $kategori;
        $data['tahun']         = $tahun;
        $data['total_alumni']  = $config['total_rows'];
        $data['total_semua']   = $this->Alumni_model->count_all();
        $data['statistik']     = $this->Alumni_model->get_statistik();
        $data['angkatan_list'] = $this->Alumni_model->get_angkatan_summary();
        $data['is_admin']      = (bool) $this->session->userdata('is_admin');

        $this->load->view('alumni/index', $data);
    }

    // Form Tambah Data Alumni (Khusus Admin)
    public function tambah()
    {
        $this->_cek_admin();

        $data['judul']    = 'Tambah Data Alumni - SIJ Alumni Connect';
        $data['is_admin'] = true;

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('tahun_masuk', 'Tahun Masuk', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('pekerjaan', 'Pekerjaan / Kampus', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('alumni/tambah', $data);
        } else {
            $foto_name = $this->_upload_foto();
            $input = [
                'nama'        => $this->input->post('nama', true),
                'tahun_masuk' => $this->input->post('tahun_masuk', true),
                'tahun_lulus' => $this->input->post('tahun_lulus', true),
                'pekerjaan'   => $this->input->post('pekerjaan', true),
                'no_hp'       => $this->input->post('no_hp', true),
                'foto'        => $foto_name
            ];

            $this->Alumni_model->insert($input);
            $this->session->set_flashdata('pesan', 'Data alumni berhasil ditambahkan!');
            redirect('alumni');
        }
    }

    // Form Edit Data Alumni (Khusus Admin)
    public function edit($id = null)
    {
        $this->_cek_admin();

        $id = (int) $id;
        if ($id <= 0) {
            show_404();
        }

        $alumni = $this->Alumni_model->get_by_id($id);
        if (!$alumni) {
            show_404();
        }

        $data['judul']    = 'Edit Data Alumni - SIJ Alumni Connect';
        $data['alumni']   = $alumni;
        $data['is_admin'] = true;

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('tahun_masuk', 'Tahun Masuk', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('pekerjaan', 'Pekerjaan / Kampus', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('alumni/edit', $data);
        } else {
            $foto_name = $this->_upload_foto($alumni['foto'] ?? null);
            $input = [
                'nama'        => $this->input->post('nama', true),
                'tahun_masuk' => $this->input->post('tahun_masuk', true),
                'tahun_lulus' => $this->input->post('tahun_lulus', true),
                'pekerjaan'   => $this->input->post('pekerjaan', true),
                'no_hp'       => $this->input->post('no_hp', true),
                'foto'        => $foto_name
            ];

            $this->Alumni_model->update($id, $input);
            $this->session->set_flashdata('pesan', 'Data alumni berhasil diperbarui!');
            redirect('alumni');
        }
    }

    // Hapus Data Alumni (Khusus Admin)
    public function hapus($id = null)
    {
        $this->_cek_admin();

        $id = (int) $id;
        if ($id <= 0) {
            show_404();
        }

        $alumni = $this->Alumni_model->get_by_id($id);
        if ($alumni && !empty($alumni['foto'])) {
            $file_path = FCPATH . 'assets/uploads/' . $alumni['foto'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }

        $this->Alumni_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data alumni berhasil dihapus!');
        redirect('alumni');
    }

    public function export_csv()
    {
        $this->_cek_akses_direktori();

        $filename = 'Data_Alumni_SIJ_' . date('Ymd') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: text/csv; charset=utf-8");

        $output = fopen("php://output", "w");
        fputcsv($output, ['No', 'Nama Lengkap', 'Tahun Masuk', 'Tahun Lulus', 'Pekerjaan / Kampus', 'No. HP / WhatsApp']);

        $rows = $this->Alumni_model->get_all_raw();
        $no = 1;
        foreach ($rows as $row) {
            fputcsv($output, [
                $no++,
                $row['nama'],
                $row['tahun_masuk'],
                $row['tahun_lulus'],
                $row['pekerjaan'],
                "'" . $row['no_hp']
            ]);
        }
        fclose($output);
        exit;
    }

    public function template_csv()
    {
        $this->_cek_admin();

        header("Content-Disposition: attachment; filename=Template_Import_Alumni_SIJ.csv");
        header("Content-Type: text/csv; charset=utf-8");
        $output = fopen("php://output", "w");
        fputcsv($output, ['nama', 'tahun_masuk', 'tahun_lulus', 'pekerjaan', 'no_hp']);
        fputcsv($output, ['Zaidan Al-Mubarak', '2021', '2024', 'Mahasiswa Teknik Mesin - ITS', '081233445566']);
        fputcsv($output, ['Nadia Khairunnisa', '2021', '2024', 'Mahasiswa Kedokteran - Unpad', '085799887766']);
        fclose($output);
        exit;
    }

    public function import_csv()
    {
        $this->_cek_admin();

        if (!empty($_FILES['file_csv']['name'])) {
            $file = $_FILES['file_csv']['tmp_name'];
            $handle = fopen($file, "r");
            $batch = [];
            $row_num = 0;

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row_num++;
                if ($row_num == 1) continue;
                if (!empty($data[0]) && !empty($data[3])) {
                    $batch[] = [
                        'nama'        => trim($data[0]),
                        'tahun_masuk' => !empty($data[1]) ? trim($data[1]) : '2021',
                        'tahun_lulus' => !empty($data[2]) ? trim($data[2]) : '2024',
                        'pekerjaan'   => trim($data[3]),
                        'no_hp'       => isset($data[4]) ? ltrim(trim($data[4]), "'") : ''
                    ];
                }
            }
            fclose($handle);

            if (!empty($batch)) {
                $this->Alumni_model->insert_batch($batch);
                $this->session->set_flashdata('pesan', count($batch) . ' data alumni berhasil diimpor dari CSV!');
            } else {
                $this->session->set_flashdata('error', 'File CSV kosong atau format kolom tidak sesuai.');
            }
        }
        redirect('alumni');
    }
}
