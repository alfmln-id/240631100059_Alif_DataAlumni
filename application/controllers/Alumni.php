<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    private $admin_user = 'admin';
    private $admin_pass = 'sij2024';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Alumni_model');
        $this->load->library(['form_validation', 'session', 'pagination', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    private function _cek_admin()
    {
        if (!$this->session->userdata('is_admin')) {
            $this->session->set_flashdata('error', 'Akses ditolak! Silakan login sebagai Administrator.');
            redirect('alumni/admin');
        }
    }

    // Halaman Tersembunyi Login Admin (/alumni/admin atau /alumni/login)
    public function admin()
    {
        if ($this->session->userdata('is_admin')) {
            redirect('alumni');
        }

        $data['judul'] = 'Login Administrator - SIJ Alumni Connect';
        $this->load->view('alumni/login', $data);
    }

    public function login()
    {
        if ($this->session->userdata('is_admin')) {
            redirect('alumni');
        }

        // Jika dibuka langsung lewat GET URL, tampilkan halaman form login
        if ($this->input->method() !== 'post') {
            $data['judul'] = 'Login Administrator - SIJ Alumni Connect';
            $this->load->view('alumni/login', $data);
            return;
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
        $this->session->unset_userdata('is_admin');
        $this->session->set_flashdata('pesan', 'Anda telah keluar dari mode Administrator.');
        redirect('alumni');
    }

    // Halaman Utama: Filter + Pencarian + Pagination + Statistik
    public function index()
    {
        $keyword  = $this->input->get('keyword', true);
        $kategori = $this->input->get('kategori', true);
        $tahun    = $this->input->get('tahun', true);

        $this->load->library('pagination');
        $config['base_url']            = base_url('alumni/index');
        $config['total_rows']          = $this->Alumni_model->count_alumni($keyword, $kategori, $tahun);
        $config['per_page']            = 10;
        $config['reuse_query_string']  = TRUE;

        $config['full_tag_open']   = '<nav><ul class="pagination pagination-sm mb-0">';
        $config['full_tag_close']  = '</ul></nav>';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']   = '</span></li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['first_tag_open']  = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open']   = '<li class="page-item">';
        $config['last_tag_close']  = '</li>';
        $config['attributes']      = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        $start = (int) $this->uri->segment(3);

        $data['judul']         = 'Buku Kontak & Data Alumni SIJ';
        $data['alumni']        = $this->Alumni_model->get_alumni($config['per_page'], $start, $keyword, $kategori, $tahun);
        $data['start']         = $start;
        $data['total_alumni']  = $config['total_rows'];
        $data['total_semua']   = $this->Alumni_model->count_all();
        $data['statistik']     = $this->Alumni_model->get_statistik();
        $data['angkatan_list'] = $this->Alumni_model->get_angkatan_summary();
        $data['keyword']       = $keyword;
        $data['kategori']      = $kategori;
        $data['tahun']         = $tahun;
        $data['pagination']    = $this->pagination->create_links();
        $data['is_admin']      = (bool) $this->session->userdata('is_admin');

        $this->load->view('alumni/index', $data);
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
        $config['encrypt_name']  = true;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            if ($old_foto && file_exists($upload_path . $old_foto)) {
                @unlink($upload_path . $old_foto);
            }
            return $this->upload->data('file_name');
        } else {
            $this->session->set_flashdata('error', 'Gagal upload foto: ' . strip_tags($this->upload->display_errors()));
            return $old_foto;
        }
    }

    public function tambah()
    {
        $this->_cek_admin();

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim', ['required' => '%s wajib diisi.']);
        $this->form_validation->set_rules('tahun_masuk', 'Tahun Masuk', 'required|numeric|exact_length[4]', ['required' => '%s wajib diisi.']);
        $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', 'required|numeric|exact_length[4]', ['required' => '%s wajib diisi.']);
        $this->form_validation->set_rules('pekerjaan', 'Pekerjaan / Kampus', 'required|trim', ['required' => '%s wajib diisi.']);

        if ($this->form_validation->run() == FALSE) {
            $data['judul'] = 'Tambah Data Alumni SIJ';
            $this->load->view('alumni/tambah', $data);
        } else {
            $foto_name = $this->_upload_foto(null);

            $data_simpan = [
                'nama'        => $this->input->post('nama', true),
                'tahun_masuk' => $this->input->post('tahun_masuk', true),
                'tahun_lulus' => $this->input->post('tahun_lulus', true),
                'pekerjaan'   => $this->input->post('pekerjaan', true),
                'no_hp'       => $this->input->post('no_hp', true),
                'foto'        => $foto_name
            ];
            $this->Alumni_model->insert($data_simpan);
            $this->session->set_flashdata('pesan', 'Data alumni berhasil ditambahkan!');
            redirect('alumni');
        }
    }

    public function edit($id)
    {
        $this->_cek_admin();

        $data['alumni'] = $this->Alumni_model->get_by_id($id);
        if (!$data['alumni']) {
            show_404();
        }

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim', ['required' => '%s wajib diisi.']);
        $this->form_validation->set_rules('tahun_masuk', 'Tahun Masuk', 'required|numeric|exact_length[4]', ['required' => '%s wajib diisi.']);
        $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', 'required|numeric|exact_length[4]', ['required' => '%s wajib diisi.']);
        $this->form_validation->set_rules('pekerjaan', 'Pekerjaan / Kampus', 'required|trim', ['required' => '%s wajib diisi.']);

        if ($this->form_validation->run() == FALSE) {
            $data['judul'] = 'Edit Data Alumni SIJ';
            $this->load->view('alumni/edit', $data);
        } else {
            $foto_name = $this->_upload_foto($data['alumni']['foto'] ?? null);

            $data_ubah = [
                'nama'        => $this->input->post('nama', true),
                'tahun_masuk' => $this->input->post('tahun_masuk', true),
                'tahun_lulus' => $this->input->post('tahun_lulus', true),
                'pekerjaan'   => $this->input->post('pekerjaan', true),
                'no_hp'       => $this->input->post('no_hp', true),
                'foto'        => $foto_name
            ];
            $this->Alumni_model->update($id, $data_ubah);
            $this->session->set_flashdata('pesan', 'Data alumni berhasil diperbarui!');
            redirect('alumni');
        }
    }

    public function hapus($id)
    {
        $this->_cek_admin();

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
        $alumni = $this->Alumni_model->get_all_raw();
        $filename = 'Data_Alumni_SIJ_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['No', 'Nama Lengkap', 'Tahun Masuk', 'Tahun Lulus', 'Pekerjaan / Kampus Saat Ini', 'No HP / WhatsApp']);

        $no = 1;
        foreach ($alumni as $row) {
            fputcsv($output, [
                $no++,
                $row['nama'],
                $row['tahun_masuk'],
                $row['tahun_lulus'],
                $row['pekerjaan'],
                $row['no_hp']
            ]);
        }
        fclose($output);
        exit;
    }

    public function template_csv()
    {
        $this->_cek_admin();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Template_Import_Alumni_SIJ.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Nama Lengkap', 'Tahun Masuk', 'Tahun Lulus', 'Pekerjaan / Kampus Saat Ini', 'No HP / WhatsApp']);
        fputcsv($output, ['Ahmad Zaki', '2021', '2024', 'Mahasiswa Teknik Sipil - UI', '081234567890']);
        fclose($output);
        exit;
    }

    public function import_csv()
    {
        $this->_cek_admin();

        if (!empty($_FILES['file_csv']['name'])) {
            $file = $_FILES['file_csv']['tmp_name'];
            $handle = fopen($file, 'r');
            $row_num = 0;
            $batch_data = [];

            while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $row_num++;
                if ($row_num == 1) continue;

                if (count($data) >= 4 && !empty(trim($data[0]))) {
                    $batch_data[] = [
                        'nama'        => trim($data[0]),
                        'tahun_masuk' => trim($data[1]),
                        'tahun_lulus' => trim($data[2]),
                        'pekerjaan'   => trim($data[3]),
                        'no_hp'       => isset($data[4]) ? trim($data[4]) : ''
                    ];
                }
            }
            fclose($handle);

            if (!empty($batch_data)) {
                $this->Alumni_model->insert_batch($batch_data);
                $inserted = count($batch_data);
                $this->session->set_flashdata('pesan', "Berhasil mengimpor $inserted data alumni dari file CSV!");
            } else {
                $this->session->set_flashdata('error', 'File CSV kosong atau format kolom tidak sesuai.');
            }
        } else {
            $this->session->set_flashdata('error', 'Silakan pilih file CSV terlebih dahulu.');
        }
        redirect('alumni');
    }
}