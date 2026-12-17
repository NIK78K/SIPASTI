<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_tim_kerja_model extends CI_Model
{
    public function get_all($year)
    {
        return $this->db
            ->where('tahun', (int) $year)
            ->order_by('nama_tim_kerja', 'ASC')
            ->get('master_tim_kerja')
            ->result();
    }

    public function get_active_names($year)
    {
        $rows = $this->db
            ->select('nama_tim_kerja')
            ->where('tahun', (int) $year)
            ->where('status', 'Aktif')
            ->order_by('nama_tim_kerja', 'ASC')
            ->get('master_tim_kerja')
            ->result_array();

        return array_column($rows, 'nama_tim_kerja');
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('master_tim_kerja', ['id' => (int) $id])->row();
    }

    public function exists_name($name, $year, $exclude_id = null)
    {
        $this->db->where('nama_tim_kerja', $name);
        $this->db->where('tahun', (int) $year);
        if ($exclude_id !== null) {
            $this->db->where('id !=', (int) $exclude_id);
        }

        return $this->db->count_all_results('master_tim_kerja') > 0;
    }

    public function is_active_name($name, $year)
    {
        return $this->db
            ->where('nama_tim_kerja', $name)
            ->where('tahun', (int) $year)
            ->where('status', 'Aktif')
            ->count_all_results('master_tim_kerja') > 0;
    }

    public function is_valid_selection($name, $year, $legacy_name = '')
    {
        $name = trim((string) $name);
        return $name === ''
            || $this->is_active_name($name, $year)
            || ($legacy_name !== '' && $name === $legacy_name);
    }

    public function insert_name($name, $year)
    {
        return $this->db->insert('master_tim_kerja', [
            'tahun' => (int) $year,
            'nama_tim_kerja' => $name,
            'status' => 'Aktif',
        ]);
    }

    public function copy_active_from_previous_year($year)
    {
        $year = (int) $year;
        $query = $this->db->query(
            "INSERT IGNORE INTO master_tim_kerja (tahun, nama_tim_kerja, status)
             SELECT ?, nama_tim_kerja, 'Aktif'
             FROM master_tim_kerja
             WHERE tahun = ? AND status = 'Aktif'",
            [$year, $year - 1]
        );

        return $query ? $this->db->affected_rows() : false;
    }

    public function update_name($id, $name)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update('master_tim_kerja', [
                'nama_tim_kerja' => $name,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    public function set_status($id, $status)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update('master_tim_kerja', [
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }
}
