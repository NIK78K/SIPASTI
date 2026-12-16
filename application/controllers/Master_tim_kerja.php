<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_tim_kerja extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            show_error('Akses ditolak', 403);
        }

        $this->load->model('Master_tim_kerja_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $year = $this->input->get('tahun', true);
        $year = $year === null || $year === '' ? (int) date('Y') : $this->valid_year($year);
        if ($year === false) {
            $year = (int) date('Y');
        }

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('admin/master_tim_kerja/index', [
            'tim_kerja' => $this->Master_tim_kerja_model->get_all($year),
            'tahun' => $year,
            'success' => $this->session->flashdata('success'),
            'error' => $this->session->flashdata('error'),
        ]);
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $year = $this->valid_year($this->input->post('tahun', true));
        if ($year === false) {
            $this->redirect_to_year((int) date('Y'));
            return;
        }
        $name = $this->validated_name();
        if ($name === false) {
            $this->redirect_to_year($year);
            return;
        }
        if ($this->Master_tim_kerja_model->exists_name($name, $year)) {
            $this->session->set_flashdata('error', 'Nama Tim Kerja sudah terdaftar.');
            $this->redirect_to_year($year);
            return;
        }
        if (!$this->Master_tim_kerja_model->insert_name($name, $year)) {
            $this->session->set_flashdata('error', 'Gagal menambahkan Tim Kerja.');
            $this->redirect_to_year($year);
            return;
        }

        $this->session->set_flashdata('success', 'Tim Kerja berhasil ditambahkan.');
        $this->redirect_to_year($year);
    }

    public function update($id)
    {
        $id = (int) $id;
        $entry = $id > 0 ? $this->Master_tim_kerja_model->get_by_id($id) : null;
        $name = $this->validated_name();
        if (!$entry || $name === false) {
            $this->redirect_to_year($entry ? (int) $entry->tahun : (int) date('Y'));
            return;
        }
        $year = (int) $entry->tahun;
        if ($this->Master_tim_kerja_model->exists_name($name, $year, $id)) {
            $this->session->set_flashdata('error', 'Nama Tim Kerja sudah terdaftar.');
            $this->redirect_to_year($year);
            return;
        }
        if (!$this->Master_tim_kerja_model->update_name($id, $name)) {
            $this->session->set_flashdata('error', 'Gagal memperbarui Tim Kerja.');
            $this->redirect_to_year($year);
            return;
        }

        $this->session->set_flashdata('success', 'Tim Kerja berhasil diperbarui.');
        $this->redirect_to_year($year);
    }

    public function ubah_status($id)
    {
        $id = (int) $id;
        $entry = $id > 0 ? $this->Master_tim_kerja_model->get_by_id($id) : null;
        $status = $this->input->post('status', true);
        if (!$entry || !in_array($status, ['Aktif', 'Nonaktif'], true)) {
            $this->session->set_flashdata('error', 'Data status Tim Kerja tidak valid.');
            $this->redirect_to_year($entry ? (int) $entry->tahun : (int) date('Y'));
            return;
        }

        $updated = $this->Master_tim_kerja_model->set_status($id, $status);
        $this->session->set_flashdata(
            $updated ? 'success' : 'error',
            $updated ? 'Status Tim Kerja berhasil diperbarui.' : 'Gagal memperbarui status Tim Kerja.'
        );
        $this->redirect_to_year((int) $entry->tahun);
    }

    public function salin_tahun()
    {
        $year = $this->valid_year($this->input->post('tahun', true));
        if ($year === false) {
            $this->redirect_to_year((int) date('Y'));
            return;
        }

        $copied = $this->Master_tim_kerja_model->copy_active_from_previous_year($year);
        if ($copied === false) {
            $this->session->set_flashdata('error', 'Gagal menyalin Tim Kerja dari tahun sebelumnya.');
        } elseif ($copied === 0) {
            $this->session->set_flashdata('success', 'Tidak ada Tim Kerja baru untuk disalin; daftar mungkin sudah tersedia.');
        } else {
            $this->session->set_flashdata('success', $copied . ' Tim Kerja berhasil disalin dari tahun sebelumnya.');
        }
        $this->redirect_to_year($year);
    }

    private function validated_name()
    {
        $this->form_validation->set_rules('nama_tim_kerja', 'Nama Tim Kerja', 'required|trim|max_length[150]');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            return false;
        }

        return trim($this->input->post('nama_tim_kerja', true));
    }

    private function valid_year($value)
    {
        $year = filter_var($value, FILTER_VALIDATE_INT);
        if ($year === false || $year < 2000 || $year > 9999) {
            $this->session->set_flashdata('error', 'Tahun harus berupa angka antara 2000 dan 9999.');
            return false;
        }

        return $year;
    }

    private function redirect_to_year($year)
    {
        redirect('master_tim_kerja?tahun=' . (int) $year);
    }
}
