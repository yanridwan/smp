<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function index()
	{
        $data['pegawai'] = $this->db->from('pegawai')
            // ->join('member', 'member.member_id = customer.member_id')
            ->get()
            ->result();
        // $data['member'] = $this->db->get('member')->result();
		$this->load->view('Admin/index', $data);
	}
	
	public function pegawai()
	{
        $data['pegawai'] = $this->db->from('pegawai')
            // ->join('member', 'member.member_id = customer.member_id')
            ->get()
            ->result();
        // $data['member'] = $this->db->get('member')->result();
		$this->load->view('Admin/pegawai', $data);
	}
	
	public function suratMasuk()
	{
        $data['surat'] = $this->db->from('surat_masuk')
            // ->join('member', 'member.member_id = customer.member_id')
            ->get()
            ->result();
        // $data['member'] = $this->db->get('member')->result();
		$this->load->view('Admin/suratmasuk', $data);
	}
	
	public function suratKeluar()
	{
        $data['pegawai'] = $this->db->from('pegawai')
            // ->join('member', 'member.member_id = customer.member_id')
            ->get()
            ->result();
        // $data['member'] = $this->db->get('member')->result();
		$this->load->view('Admin/suratkeluar', $data);
	}

	public function tambahPegawai()
	{
		$data = [
			'pegawai_nama' => $this->input->post('pegawaiNama'),
			'pegawai_nip' => $this->input->post('pegawaiNIP'),
			'pegawai_jabatan' => $this->input->post('pegawaiJabatan'),
			'pegawai_status' => $this->input->post('pegawaiStatus'),
		];
		$this->db->insert('pegawai', $data);
		redirect('Admin/pegawai');
	}

    public function ubahPegawai()
    {
        $this->form_validation->set_rules('pegawaiNama', 'pegawaiNama', 'required');
        $this->form_validation->set_rules('pegawaiNIP', 'pegawaiNIP', 'required');
        $this->form_validation->set_rules('pegawaiJabatan', 'pegawaiJabatan', 'required');
        $this->form_validation->set_rules('pegawaiStatus', 'pegawaiStatus', 'required');

        if ($this->form_validation->run() == TRUE) {
            $pegawaiID = $this->input->post('pegawaiID', TRUE);
            $pegawaiNama = $this->input->post('pegawaiNama', TRUE);
            $pegawaiNIP = $this->input->post('pegawaiNIP', TRUE);
            $pegawaiJabatan = $this->input->post('pegawaiJabatan', TRUE);
            $pegawaiStatus = $this->input->post('pegawaiStatus', TRUE);

            $where = array(
                'pegawai_id' => $pegawaiID
            );

            $data = array(
                'pegawai_nama' => $pegawaiNama,
                'pegawai_nip' => $pegawaiNIP,
                'pegawai_jabatan' => $pegawaiJabatan,
                'pegawai_status' => $pegawaiStatus,
            );

            $this->db->where($where)->update('pegawai', $data);
            $this->session->set_flashdata('updt', 'Data Berhasil DiUpdate');

            redirect('Admin/pegawai');
        } else {
            redirect('Admin');
        }
    }

	public function tambahSurat()
	{
		$config['upload_path']          = './uploads/';
		$config['allowed_types']        = 'pdf|doc|docx|jpg|png';
		$config['max_size']             = 10240; // 10MB
		$config['encrypt_name']         = TRUE;

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('suratFile')) {
			$error = array('error' => $this->upload->display_errors());
			print_r($error);
			// $this->load->view('upload_form', $error);
		} else {
			$fileData = $this->upload->data();
			$fileName = $fileData['file_name'];

			$data = [
				'surat_masuk_no' => $this->input->post('suratNomor'),
				'surat_masuk_tanggal_surat' => $this->input->post('suratTanggal'),
				'surat_masuk_instansi' => $this->input->post('suratInstansi'),
				'surat_masuk_perihal' => $this->input->post('suratPerihal'),
				'surat_masuk_diterima' => $this->input->post('suratDiterima'),
				'surat_masuk_agenda' => $this->input->post('suratAgenda'),
				'surat_masuk_klasifikasi' => $this->input->post('suratKlasifikasi'),
				'surat_masuk_lampiran' => $this->input->post('suratLampiran'),
				'surat_masuk_status' => $this->input->post('suratStatus'),
				'surat_masuk_sifat' => $this->input->post('suratSifat'),
				'surat_masuk_file' => $fileName,
			];
			$this->db->insert('surat_masuk', $data);
			redirect('Admin/suratMasuk');
		}
	}
}