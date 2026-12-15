<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni_model extends CI_Model {

    private function _apply_filter($keyword = null, $kategori = null, $tahun = null)
    {
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('nama', $keyword);
            $this->db->or_like('pekerjaan', $keyword);
            $this->db->or_like('no_hp', $keyword);
            $this->db->or_like('tahun_lulus', $keyword);
            $this->db->group_end();
        }

        if (!empty($tahun)) {
            $this->db->where('tahun_lulus', $tahun);
        }

        if ($kategori === 'indo') {
            $this->db->like('pekerjaan', 'Mahasiswa', 'after');
            $this->db->not_like('pekerjaan', 'Madinah');
            $this->db->not_like('pekerjaan', 'Kairo');
            $this->db->not_like('pekerjaan', 'Mesir');
            $this->db->not_like('pekerjaan', 'Saudi');
            $this->db->not_like('pekerjaan', 'Turki');
            $this->db->not_like('pekerjaan', 'Malaysia');
            $this->db->not_like('pekerjaan', 'Jepang');
        } elseif ($kategori === 'luar') {
            $this->db->like('pekerjaan', 'Mahasiswa', 'after');
            $this->db->group_start();
            $this->db->like('pekerjaan', 'Madinah');
            $this->db->or_like('pekerjaan', 'Kairo');
            $this->db->or_like('pekerjaan', 'Mesir');
            $this->db->or_like('pekerjaan', 'Saudi');
            $this->db->or_like('pekerjaan', 'Turki');
            $this->db->or_like('pekerjaan', 'Malaysia');
            $this->db->or_like('pekerjaan', 'Jepang');
            $this->db->group_end();
        } elseif ($kategori === 'kerja') {
            $this->db->not_like('pekerjaan', 'Mahasiswa', 'after');
        }
    }

    public function get_alumni($limit, $start, $keyword = null, $kategori = null, $tahun = null)
    {
        $this->_apply_filter($keyword, $kategori, $tahun);
        $this->db->order_by('tahun_lulus', 'DESC');
        $this->db->order_by('nama', 'ASC');
        return $this->db->get('alumni', $limit, $start)->result_array();
    }

    public function count_alumni($keyword = null, $kategori = null, $tahun = null)
    {
        $this->_apply_filter($keyword, $kategori, $tahun);
        return $this->db->count_all_results('alumni');
    }

    public function count_all()
    {
        return $this->db->count_all('alumni');
    }

    public function get_angkatan_summary()
    {
        $this->db->select('tahun_lulus, COUNT(*) as jumlah');
        $this->db->group_by('tahun_lulus');
        $this->db->order_by('tahun_lulus', 'DESC');
        return $this->db->get('alumni')->result_array();
    }

    public function get_statistik()
    {
        $all = $this->db->get('alumni')->result_array();
        $indo = 0; $luar = 0; $kerja = 0;
        $luar_keywords = ['madinah', 'kairo', 'mesir', 'saudi', 'turki', 'malaysia', 'jepang'];

        foreach ($all as $row) {
            $pek = strtolower($row['pekerjaan']);
            if (strpos($pek, 'mahasiswa') === 0) {
                $is_luar = false;
                foreach ($luar_keywords as $kw) {
                    if (strpos($pek, $kw) !== false) {
                        $is_luar = true;
                        break;
                    }
                }
                if ($is_luar) $luar++; else $indo++;
            } else {
                $kerja++;
            }
        }

        return [
            'Mahasiswa (Indonesia)'   => $indo,
            'Studi Timur Tengah/Luar' => $luar,
            'Bekerja / Profesional'   => $kerja
        ];
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('alumni', ['id' => $id])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('alumni', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('alumni', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('alumni', ['id' => $id]);
    }
}