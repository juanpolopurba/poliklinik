<?php
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

    private $login;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('session');

        if ($this->session->userdata('roleId') != 'ADMIN') {
            if ($this->session->userdata('roleId') != 'DOKTER') {
                if ($this->session->userdata('roleId') != 'SUPERUSER') {
                    redirect('auth/logout2');
                }
            }
        }

        $this->login = $this->db->get_where(
            'tbl_user',
            ['username' => $this->session->userdata('username')]
        )->row_array();
    }

    private function inputUnique($inputNameId, $inputName, $tblName)
    {
        $this->form_validation->set_rules($inputNameId, $inputNameId, 'required|is_unique[' . $tblName . '.' . $inputNameId . ']', [
            'required' => "<script>Swal.fire(
                'Gagal',
                '$inputName Belum Terisi!',
                'error'
              )</script>",

            'is_unique' => "<script>Swal.fire(
                'Gagal',
                '$inputName Sudah Digunakan!',
                'error'
              )</script>",
        ]);
    }
    private function inputRequired($inputNameId, $inputName)
    {
        $this->form_validation->set_rules($inputNameId, $inputNameId, 'required', [
            'required' => "<script>Swal.fire(
                'Gagal',
                '$inputName Wajib Diisi!',
                'error'
              )</script>",

        ]);
    }

    // Start Index
    public function index()
    {
        $data['login'] = $this->login;
        $data['title'] = 'POLIKLINIK';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa(); //query diagnosa untuk roleId DOKTER
        $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();
        $this->load->view('template/header', $data);
        $this->load->view('home/index', $data);
    }

    // Start Index Dokter
    function inputDiagnosa($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();
        $data['obat'] = $this->M_Visual->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Visual->getPasienTrx($trxId);

        $this->load->view('template/header', $data);
        $this->load->view('home/dokter/inputDiagnosa');
    }

    function updateDiagnosa($trxId)
    {
        $data['login'] = $this->login;
        $this->inputRequired('Obat[]', 'Nama Obat');
        $this->inputRequired('satuan[]', 'Satuan Obat');
        $this->inputRequired('quantity[]', 'Jumlah Obat');
        $this->inputRequired('KetDiagnosa[]', 'Keterangan Diagnosa');


        if ($this->form_validation->run() == false) {
            $data['login'] = $this->login;
            $data['title'] = 'POLIKLINIK';
            $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();
            $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();
            $this->load->view('template/header', $data);
            $this->load->view('home/index', $data);
        } else {
            $ketDiagnosa = $this->input->post('KetDiagnosa[]');
            $diagId = array();
            foreach ($ketDiagnosa as $keterangan) { // foreach untuk mengambil ID Diagnosa
                $idDiagnosa = $this->M_Visual->getDiagnosaIdByKeterangan($keterangan);
                if ($idDiagnosa !== false) {
                    $diagId[] = $idDiagnosa;
                }
            }

            $ketObat = $this->input->post('Obat[]');
            $obtId = array();
            foreach ($ketObat as $nama) { //foreach untuk mengambil ID Obat
                $idObat = $this->M_Visual->getObatIdByNama($nama);
                if ($idObat !== false) {
                    $obtId[] = $idObat;
                }
            }

            $quantities = $this->input->post('quantity[]');
            for ($i = 0; $i < count($quantities); $i++) {
                $currentStock = $this->M_Visual->getStokObat($obtId[$i]);
                if ($currentStock !== false) {
                    $updatedStock = intval($quantities[$i]);
                    $this->M_Visual->updateStokObat($obtId[$i], $updatedStock);
                }
            }

            $suratRujuk = $this->input->post('suratRujuk');
            $suratSakit = $this->input->post('suratSakit');

            if (!empty($suratSakit)) {
                $suratSakit = 'Y';
                $suratRujuk = 'N';
            } else if (!empty($suratRujuk)) {
                $suratRujuk = 'Y';
                $suratSakit = 'N';
            } elseif (!empty($suratRujuk) && !empty($suratSakit)) {
                $suratRujuk = 'Y';
                $suratSakit = 'Y';
            } else {
                $suratRujuk = 'N';
                $suratSakit = 'N';
            }

            $insertDataTblResep = [
                'trxId' => htmlspecialchars($this->input->post('trxId')),
                'IdObt' => htmlspecialchars(implode(', ', $obtId)),
                'KeteranganObt' => htmlspecialchars(implode(', ', $this->input->post('Obat[]'))),
                'satuan' => htmlspecialchars(implode(', ', $this->input->post('satuan[]'))),
                'quantity' => htmlspecialchars(implode(', ', $this->input->post('quantity[]'))),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
            ];

            $insertDataTblDiagnosa = [
                'trxId' => htmlspecialchars($this->input->post('trxId')),
                'idDiagnosa' => htmlspecialchars(implode(', ', $diagId)),
                'KetDiagnosa' => htmlspecialchars(implode(', ', $this->input->post('KetDiagnosa[]'))),
                'terapi' => htmlspecialchars($this->input->post('terapi')),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
            ];
            $updateDataTblPasien = [
                'keluhan' => htmlspecialchars($this->input->post('keluhan')),
                'suratRujuk' => htmlspecialchars($suratRujuk),
                'suratSakit' => htmlspecialchars($suratSakit),
                'diagnosa' => 'Y',
                'resep' => 'Y',
                'created_at' => htmlspecialchars($this->input->post('created_at')),
                'dokNama' => htmlspecialchars($this->input->post('created_by')),
            ];

            $where = ['trxId' => htmlspecialchars($this->input->post('trxId'))];
            $update = $this->M_Visual->update_data($where, 'tbl_pasien', $updateDataTblPasien);
            $insert_diag = $this->M_Visual->TambahData('tbl_diagnosa', $insertDataTblDiagnosa);
            $insert_resep = $this->M_Visual->TambahData('tbl_resep', $insertDataTblResep);
            if ($insert_diag == false && $update == false && $insert_resep == false) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Data Gagal Di Tambahkan',
                'error'
                )</script>");
                header('Location: ' . base_url() . 'home/');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Berhasil Di Tambahkan',
                    'success'
                    )</script>");
                header('Location: ' . base_url() . 'home/');
            }
        }
    }

    function tombolProses($trxId)
    {
        $data['login'] = $this->login;
        $status = $this->M_Visual->getStatus($trxId);
        $where = ['trxId' => $trxId];
        $table = 'tbl_pasien';

        if ($status == 'Proses') {
            $data = [
                'status' => 'Selesai Pemeriksaan'
            ];

            $this->M_Visual->update_data($where, $table, $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Data Berhasil Diubah!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/');
        } else if ($status == 'Selesai Pemeriksaan') {
            $this->session->set_flashdata('message', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Pasien Telah Melakukan Pemeriksaan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Pasien Telah Selesai Pengobatan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/');
        }
    }
    // End Index Dokter

    // Start index Petugas
    function getKaryawanByNik()
    {
        $id_share = $this->input->post('id_share');
        $data = $this->M_Visual->getDataByNik($id_share);

        echo json_encode($data);
    }

    function tombolSelesai($trxId)
    {
        $data['login'] = $this->login;
        $status = $this->M_Visual->getStatus($trxId);
        $where = ['trxId' => $trxId];
        $table = 'tbl_pasien';

        if ($status == 'Selesai Pemeriksaan') {
            $data = [
                'status' => 'Selesai Pengobatan'
            ];

            $this->M_Visual->update_data($where, $table, $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Pasien Telah Selesai Pengobatan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/');
        } else if ($status == 'Proses') {
            $this->session->set_flashdata('message', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Pasien Belum Selesai Pemeriksaan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Pasien Telah Selesai Pengobatan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/');
        }
    }
    //End index Petugas

    //Start Data Pasien
    public function dataPasien()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA PASIEN';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();
        $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();
        $this->load->view('template/header', $data);
        $this->load->view('home/pasien/dataPasien');
    }

    function dataBerobat($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA KUNJUNGAN';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();
        $data['queryPasienTrx'] = $this->M_Visual->getPasienTrx($trxId);
        $data['queryDiagnosaTrx'] = $this->M_Visual->getDiagnosaByTrx($trxId);
        $data['resepByTrx'] = $this->M_Visual->getResepByTrx($trxId);
        $this->load->view('template/header', $data);
        $this->load->view('home/pasien/dataBerobat');
    }

    function dataDiagnosaByTrx($trxId)
    {
        $data['login'] = $this->login;
        $data['pasienById'] = $this->M_Visual->getDiagnosaByTrx($trxId);
    }

    function InputDataPasien()
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Input Data Pasien';


        $this->inputRequired('id_share', 'ID SHARE');
        $this->inputRequired('nama', 'Nama');
        $this->inputRequired('tglRegis', 'Tanggal Registrasi');
        $this->inputRequired('umur', 'Umur');
        $this->inputRequired('Jk', 'Jenis Kelamin');
        $this->inputRequired('posisi', 'Departemen');
        $this->inputRequired('tensi', 'Tensi Darah');
        $this->inputRequired('darah', 'Tensi Darah');
        $this->inputRequired('plant', 'Plant');



        if ($this->form_validation->run() == false) {

            $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();
            $this->load->view('template/header', $data);
            $this->load->view('home/pasien/inputPasien');
        } else {
            $tensi = htmlspecialchars($this->input->post('tensi'));
            $darah = htmlspecialchars($this->input->post('darah'));
            $tensi_drh = $tensi . '/' . $darah;
            $gulaDrh = htmlspecialchars($this->input->post('gulaDrh'));
            $suhuBdn = htmlspecialchars($this->input->post('suhuBdn'));
            $data = [
                'trxId' => str_replace(' ', '', date('Ymd-Hi-') . $this->input->post('id_share')),
                'id_share' => htmlspecialchars($this->input->post('id_share', true)),
                'Nama' => htmlspecialchars($this->input->post('nama', true)),
                'Jk' => htmlspecialchars($this->input->post('Jk')),
                'tensi_drh' => $tensi_drh,
                'gulaDrh' => $gulaDrh,
                'suhuBdn' => $suhuBdn,
                'umur' => htmlspecialchars($this->input->post('umur', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                'keluhan' => htmlspecialchars($this->input->post('keluhan', true)),
                'tglRegis' => htmlspecialchars($this->input->post('tglRegis')),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => htmlspecialchars($this->input->post('petugasKlinik', true)),
            ];
            $insertUmur = ['umur' => htmlspecialchars($this->input->post('umur', true))];
            $where = ['id_share' => htmlspecialchars($this->input->post('id_share', true))];
            $table = 'tbl_pasien';
            $insertUmur = $this->M_Visual->update_data($where, 'tbm_karyawan', $insertUmur);
            $insert = $this->M_Visual->TambahData($table, $data);

            if ($insert != true) {
                print_r($this->db->error());
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Gagal',
					'Data Pasien Gagal Di Tambahkan',
					'error'
				  )</script>");
                header('Location: ' . base_url() . 'home/');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Berhasil',
					'Data Pasien Berhasil Di Tambahkan',
					'success'
				  )</script>");
                header('Location: ' . base_url() . 'home/');
            }
        }
    }

    function editDataPasien()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Edit Data Pasien';
        $table = "tbl_pasien";
        $column_name = "idPasien";
        $where = $this->uri->segment(3);
        $data['pasienById'] = $this->M_Visual->getDataById($table, $column_name, $where);
        $this->load->view('template/header', $data);
        $this->load->view('home/pasien/editPasien', $data);
    }

    function updateDataPasien()
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Edit Data Pasien';
        $table = "tbl_pasien";
        $column_name = "idPasien";
        $where = $this->uri->segment(3);
        $data['pasienById'] = $this->M_Visual->getDataById($table, $column_name, $where);

        $this->inputRequired('id_share', 'ID SHARE');
        $this->inputRequired('nama', 'Nama');
        $this->inputRequired('tglRegis', 'Tanggal Registrasi');
        $this->inputRequired('umur', 'Umur');
        $this->inputRequired('Jk', 'Jenis Kelamin');
        $this->inputRequired('tensi', 'Tensi Darah');
        $this->inputRequired('darah', 'Tensi Darah');
        $this->inputRequired('suhuBdn', 'Suhu Badan');
        $this->inputRequired('posisi', 'Departemen');
        $this->inputRequired('plant', 'Plant');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
				'Gagal',
				'Pastikan Semua Data Diisi!',
				'error'
			  )</script>");
            header('Location: ' . base_url() . 'home/');
        } else {
            $tensi = htmlspecialchars($this->input->post('tensi'));
            $darah = htmlspecialchars($this->input->post('darah'));
            $tensi_drh = $tensi . '/' . $darah;
            $data = [
                'trxId' => $this->input->post('trxId', true),
                'id_share' => htmlspecialchars($this->input->post('id_share', true)),
                'Nama' => htmlspecialchars($this->input->post('nama', true)),
                'Jk' => $this->input->post('Jk'),
                'umur' => htmlspecialchars($this->input->post('umur', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                'tensi_drh' => $tensi_drh,
                'suhuBdn' => htmlspecialchars($this->input->post('suhuBdn', true)),
                'gulaDrh' => htmlspecialchars($this->input->post('gulaDrh', true)),
                'tglRegis' => $this->input->post('tglRegis'),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => htmlspecialchars($this->input->post('petugasKlinik', true)),
            ];
            $where = ['idPasien' => $this->input->post('idPasien')];

            $table = 'tbl_pasien';
            $update = $this->M_Visual->update_data($where, $table, $data);

            if ($update != true) {;
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Gagal',
					'Data Gagal Di Perbarui',
					'error'
				  )</script>");
                header('Location: ' . base_url() . 'home/pasien/editPasien/' . $this->input->post('trxId'));
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Data Berhasil Diubah!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect('home/');
            }
        }
    }

    public function pasienDelete($idPasien)
    {
        $where = array('idPasien' => $idPasien);
        $this->M_Visual->delete_data($where, 'tbl_pasien');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
		<strong>Data Berhasil Dihapus!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('home/');
    }
    //End Data Pasien
    // End Index

    // Start Data Petugas
    public function dataUser()
    {

        $data['login'] = $this->login;
        $data['title'] = 'Data User';

        $this->inputRequired('nama', 'Nama');
        $this->inputRequired('password', 'Password');
        $this->inputUnique('nik', 'NIK', 'tbl_user');
        $this->inputUnique('username', 'Username', 'tbl_user');


        if ($this->form_validation->run() == false) {
            $data['tbl_user'] = $this->M_Visual->getDataUser();
            $this->load->view('template/header', $data);
            $this->load->view('home/user/dataUser', $data);
        } else {

            $data = [
                'plant_id' => htmlspecialchars($this->input->post('plant_id', true)),
                'nik' => htmlspecialchars($this->input->post('nik', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'username' => htmlspecialchars($this->input->post('username', true)),
                'password' => htmlspecialchars($this->input->post('password', true)),
                'department' => htmlspecialchars($this->input->post('department', true)),
                'line' => htmlspecialchars($this->input->post('line', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                'is_active' => htmlspecialchars($this->input->post('is_active', true)),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),

            ];

            $this->db->insert('tbl_user', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
			<strong>Data Berhasil Ditambahkan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/dataUser');
        }
    }

    public function dataUserEditAction()
    {
        $this->db->db_debug = false;

        $this->inputRequired('nama', 'Nama');
        $this->inputRequired('password', 'Password');
        $this->inputRequired('nik', 'NIK');
        $this->inputRequired('username', 'Username');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
				'Gagal',
				'Pastikan Semua Data Diisi!',
				'error'
			  )</script>");
            header('Location: ' . base_url() . '/home/dataUserEdit/' . $this->input->post('nikLama'));
        } else {

            $update_data = [
                'nik' => htmlspecialchars($this->input->post('nik', true)),
                'plant_id' => htmlspecialchars($this->input->post('plant_id', true)),
                'roleId' => htmlspecialchars($this->input->post('roleId', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'username' => htmlspecialchars($this->input->post('username', true)),
                'password' => htmlspecialchars($this->input->post('password', true)),
                'department' => htmlspecialchars($this->input->post('department', true)),
                'line' => htmlspecialchars($this->input->post('line', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                'is_active' => htmlspecialchars($this->input->post('is_active', true)),
                'updated_at' => date('Y-m-d H:i:s'),

            ];
            $where = [
                'nik' => $this->input->post('nikLama'),
            ];
            if (!$this->db->update('tbl_user', $update_data, $where)) {;

                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
				<strong><?= $this->db->error(); ?></strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Gagal',
					'Username atau NIK Sudah Digunakan!',
					'error'
				  )</script>");
                header('Location: ' . base_url() . 'home/dataUserEdit/' . $this->input->post('nikLama'));
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
				<strong>Data Berhasil Diubah!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect('home/dataUser');
            }
        }
    }

    public function deleteDataUser($nik)
    {
        $where = array('nik' => $nik);
        $this->M_Visual->delete_data($where, 'tbl_user');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
		<strong>Data Berhasil Dihapus!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('home/dataUser');
    }

    public function dataUserEdit($nik)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Ubah Data User';
        $data['getDataUserById'] = $this->M_Visual->getDataById('tbl_user', 'nik', $nik);
        $this->load->view('home/user/dataUserEdit', $data);
    }
    // End Data Petugas

    // Start Data Karyawan
    public function dataUsermpp()
    {

        $data['login'] = $this->login;
        $data['title'] = 'Data Karyawan';
        $table = 'tbm_karyawan';
        $data['queryAllKaryawan'] = $this->M_Visual->getKaryawanTbm();
        $data['total_karyawan'] = $this->M_Visual->countTotalData($table);

        $this->load->view('template/header', $data);
        $this->load->view('home/karyawan/dataUsermpp');
    }

    private function hitungUmur($tanggal_lahir): string
    {
        // Ubah tanggal lahir ke dalam format objek DateTime
        $tanggal_lahir = new DateTime($tanggal_lahir);

        // Dapatkan tanggal sekarang
        $tanggal_sekarang = new DateTime();

        // Hitung selisih tahun
        $selisih_tahun = $tanggal_lahir->diff($tanggal_sekarang)->y;

        return $selisih_tahun;
    }


    function tambahDataKaryawan()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Tambah Data Karyawan';
        $table = 'tbm_karyawan';
        $this->inputUnique('id_share', 'ID SHARE', 'tbm_karyawan');
        $this->inputRequired('namaKaryawan', 'Nama Karyawan');
        $this->inputRequired('Jk', 'Jenis Kelamin');
        $this->inputRequired('tgl_lahir', 'Tanggal Lahir');
        $this->inputRequired('posisi', 'Posisi');
        $this->inputRequired('plant', 'Plant');
        $tgl = htmlspecialchars($this->input->post('tgl_lahir'), true);
        $umur = $this->hitungUmur($tgl);
        $idShare = htmlspecialchars($this->input->post('id_share'));
        // configurasi input foto karyawan
        $config['upload_path'] =  './foto-karyawan/'; // Lokasi penyimpanan file
        $config['allowed_types'] = 'jpg|jpeg|png'; // Ekstensi yang diperbolehkan
        $config['max_size'] = 2048; // Maksimal ukuran file (dalam KB)

        $config['file_name'] = 'foto-karyawan-' . $idShare; // Nama file yang diupload diganti menjadi foto-karyawan-(id_share)
        $this->upload->initialize($config);

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/karyawan/tambahData');
        } else {
            // Upload foto karyawan
            if (!$this->upload->do_upload('fotoKaryawan')) {
                $error = $this->upload->display_errors();
                //jika form upload foto dikosongkan, makan foto karyawan menjadi foto default
                $data = [
                    'plant' => htmlspecialchars($this->input->post('plant', true)),
                    'id_share' => htmlspecialchars($this->input->post('id_share', true)),
                    'namaKaryawan' => htmlspecialchars($this->input->post('namaKaryawan', true)),
                    'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                    'jk' => htmlspecialchars($this->input->post('Jk', true)),
                    'tgl_lahir' => htmlspecialchars($this->input->post('tgl_lahir', true)),
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                    'umur' => $umur,
                    'fotoKaryawan' => 'foto-karyawan-default.png', // Jika gagal unggah, gunakan gambar default
                ];
                $this->M_Visual->TambahData($table, $data);
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Berhasil Di Tambahkan Tetapi Foto Tidak Karena {$error}',
                    'warning'
                    )</script>");
                header('Location: ' . base_url() . 'home/dataUsermpp');
            } else {
                $upload_data = $this->upload->data();
                $config['image_library'] = 'gd2';
                $config['source_image'] = './foto-karyawan/' . $upload_data['file_name'];
                $this->load->library('image_lib', $config);
                $ext = pathinfo($_FILES['fotoKaryawan']['name'], PATHINFO_EXTENSION);
                $data = [
                    'plant' => htmlspecialchars($this->input->post('plant', true)),
                    'id_share' => htmlspecialchars($this->input->post('id_share', true)),
                    'namaKaryawan' => htmlspecialchars($this->input->post('namaKaryawan', true)),
                    'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                    'jk' => htmlspecialchars($this->input->post('Jk', true)),
                    'tgl_lahir' => htmlspecialchars($this->input->post('tgl_lahir', true)),
                    'umur' => $umur,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                    'fotoKaryawan' => htmlspecialchars($config['file_name'] . '.' . $ext),
                ];
                $this->db->insert('tbm_karyawan', $data);
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Data Berhasil Di Tambahkan',
                'success'
                )</script>");
                header('Location: ' . base_url() . 'home/dataUsermpp');
            }
        }
    }

    public function dataUserEditmpp($id_share)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Ubah Data Karyawan';
        $data['getDataUserById'] = $this->M_Visual->getDataById('tbm_karyawan', 'id_share', $id_share);
        $this->load->view('template/header', $data);
        $this->load->view('home/karyawan/datauserEditmpp');
    }

    function userEditmppAksi($id_share)
    {
        $this->load->library('upload');
        $this->inputRequired('namaKaryawan', 'Nama Karyawan');
        $this->inputRequired('Jk', 'Jenis Kelamin');
        $this->inputRequired('tgl_lahir', 'Tanggal Lahir');
        $this->inputRequired('posisi', 'Posisi');
        $this->inputRequired('plant', 'Plant');
        $hariIni = date("Y-m-d");
        $oldFoto = $this->M_Visual->getFotoKaryawan($id_share);

        if ($this->form_validation->run() == false) {
            header('Location: ' . base_url() . 'home/dataUserEditmpp/' . $id_share);
        } else {
            if ($_FILES['fotoKaryawan']['name']) {
                $ext = pathinfo($_FILES['fotoKaryawan']['name'], PATHINFO_EXTENSION);
                if ($oldFoto !== 'foto-karyawan-default.png') {
                    $config['upload_path'] = './foto-karyawan/';
                    $config['overwrite'] = true;
                    $config['allowed_types'] = 'jpg|jpeg|png';
                    $config['max_size'] = 2048;
                    $config['file_name'] = 'foto_' . $id_share . '_' . $hariIni . '.' . $ext;
                } else {
                    $config['upload_path'] = './foto-karyawan/';
                    $config['overwrite'] = false;
                    $config['allowed_types'] = 'jpg|jpeg|png';
                    $config['max_size'] = 2048;
                    $config['file_name'] = 'foto_' . $id_share . '_' . $hariIni . '.' . $ext;
                }

                $this->upload->initialize($config);
                $this->load->library('image_lib');

                if ($this->upload->do_upload('fotoKaryawan')) {

                    $resize_config['image_library'] = 'gd2';
                    $resize_config['source_image'] = './foto-karyawan/' . $config['file_name'];
                    $resize_config['create_thumb'] = false;
                    $resize_config['maintain_ratio'] = true;
                    $resize_config['width'] = 800; // Sesuaikan lebar yang Anda inginkan
                    $resize_config['height'] = 800; // Sesuaikan tinggi yang Anda inginkan

                    $this->image_lib->initialize($resize_config);

                    if (!$this->image_lib->resize()) {
                        // Handle kesalahan jika gagal meresize
                        $this->session->set_flashdata('message', "<script>Swal.fire(
                            'Gagal',
                            'Gagal meresize gambar',
                            'error'
                            )</script>");
                        header('Location: ' . base_url() . 'home/dataUsermpp');
                        return;
                    }

                    $data['plant'] = htmlspecialchars($this->input->post('plant', true));
                    $data['namaKaryawan'] = htmlspecialchars($this->input->post('namaKaryawan', true));
                    $data['posisi'] = htmlspecialchars($this->input->post('posisi', true));
                    $data['jk'] = htmlspecialchars($this->input->post('Jk', true));
                    $data['tgl_lahir'] = htmlspecialchars($this->input->post('tgl_lahir', true));
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $data['created_by'] = htmlspecialchars($this->input->post('created_by', true));
                    $data['fotoKaryawan'] = $config['file_name'];

                    $where = ['id_share' => $this->input->post('id_share')];
                    $this->M_Visual->update_data($where, 'tbm_karyawan', $data);
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                        'Berhasil',
                        'Data Berhasil Di Tambahkan',
                        'success'
                        )</script>");
                    header('Location: ' . base_url() . 'home/dataUsermpp');
                } else {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                        'Gagal',
                        'Data Gagal Di Tambahkan',
                        'error'
                        )</script>");
                    header('Location: ' . base_url() . 'home/dataUsermpp');
                }
            }
        }
    }

    public function deleteDataUsermpp($id_share)
    {
        $where = array('id_share' => $id_share);
        $this->M_Visual->delete_data($where, 'tbm_karyawan');
        $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Data Berhasil Di Hapus',
            'success'
            )</script>");
        header('Location: ' . base_url() . 'home/dataUsermpp');
    }
    // EnD Data Karyawan 



    // Start Data Obat
    function dataObat()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Obat';
        $data['allObat'] = $this->M_Visual->getObatTbm();
        $nama = $this->input->post('NamaObt');
        $data['obatByNama'] = $this->M_Visual->getObatNama($nama);
        $this->load->view('template/header', $data);
        $this->load->view('home/obat/dataObat', $data);
    }

    function editObat()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Edit Data Obat';
        $table = "tbm_obat";
        $column_name = "IdObt";
        $where = $this->uri->segment(3);
        $data['obatById'] = $this->M_Visual->getDataById($table, $column_name, $where);
        $this->load->view('template/header', $data);
        $this->load->view('home/obat/editObat', $data);
    }

    function tambahDataObat()
    {
        $this->db->db_debug = false;

        $data['login'] = $this->login;
        $data['title'] = 'Data Obat';
        $data['allObat'] = $this->M_Visual->getObatTbm();

        $this->inputRequired('NamaObt', 'Nama Obat');
        $this->inputRequired('JenisObt', 'Jenis Obat');
        $this->inputRequired('Stok', 'Kuantitas');
        $this->inputRequired('KeteranganObt', 'Keterangan Obat');
        $this->inputRequired('Exp', 'Tanggal Kadaluarsa');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/obat/inputObat', $data);
        } else {
            $insert_data = [
                'NamaObt' => htmlspecialchars($this->input->post('NamaObt', true)),
                'JenisObt' => htmlspecialchars($this->input->post('JenisObt', true)),
                'Stok' => htmlspecialchars($this->input->post('Stok', true)),
                'KeteranganObt' => htmlspecialchars($this->input->post('KeteranganObt', true)),
                'Exp' => htmlspecialchars($this->input->post('Exp', true)),
                'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                'created_at' => date("Y-m-d H:i:s"),
                'update_at' => date("Y-m-d H:i:s"),
            ];
            $table = 'tbm_obat';
            $this->M_Visual->TambahData($table, $insert_data);
            $this->session->set_flashdata('message', '<div class="alert alert-succes alert-dismissible fade show" role="alert">
			<strong>Data Berhasil Ditambahkan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/dataObat');
        }
    }

    function updateDataObat()
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Data Obat';
        $data['allObat'] = $this->M_Visual->getObatTbm();

        $this->inputRequired('NamaObt', 'Nama Obat');
        $this->inputRequired('JenisObt', 'Jenis Obat');
        $this->inputRequired('Stok', 'Kuantitas');
        $this->inputRequired('KeteranganObt', 'Keterangan Obat');
        $this->inputRequired('Exp', 'Tanggal Kadaluarsa');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<strong>Data Gagal Ditambahkan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('home/dataObat');
        } else {
            $update_data = [
                'NamaObt' => htmlspecialchars($this->input->post('NamaObt', true)),
                'JenisObt' => htmlspecialchars($this->input->post('JenisObt', true)),
                'Stok' => htmlspecialchars($this->input->post('Stok', true)),
                'KeteranganObt' => htmlspecialchars($this->input->post('KeteranganObt', true)),
                'Exp' => htmlspecialchars($this->input->post('Exp', true)),
                'update_at' => htmlspecialchars($this->input->post('update_at', true)),
                'created_by' => htmlspecialchars($this->login->nama),
            ];
            $where = ['IdObt' => $this->input->post('IdObt')];
            $table = 'tbm_obat';
            $update = $this->M_Visual->update_data($where, $table, $update_data);
            if ($update == false) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Data Gagal Ditambahkan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect('home/dataObat');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Data Berhasil Ditambahkan!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect('home/dataObat');
            }
        }
    }

    function deleteDataObat($IdObt)
    {
        $where = array('IdObt' => $IdObt);
        $this->M_Visual->delete_data($where, 'tbm_obat');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
		<strong>Data Berhasil Dihapus!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('home/dataObat');
    }
    // End Data Obat


    // Start Diagnosa

    function dataDiagnosa()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Diagnosa';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();
        $this->load->view('template/header', $data);
        $this->load->view('home/diagnosa/dataDiagnosa', $data);
    }

    function inputDataDiagnosa()
    {
        $data['login'] = $this->login;

        $this->inputRequired('KetDiagnosa', 'Keterangan Diagnosa');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Data Gagal Di Tambahkan',
                'error'
                )</script>");
            header('Location: ' . base_url() . 'home/dataDiagnosa');
        } else {
            $data = [
                'KetDiagnosa' => htmlspecialchars($this->input->post('KetDiagnosa')),
            ];

            $insertData = $this->M_Visual->TambahData('tbm_diagnosa', $data);
        }
    }
    // End Diagnosa

    // START Laporan
    function dataLaporan()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA LAPORAN';
        $laporanPasien = $this->M_Visual->combinedDataLaporan();
        $uniqueData = array();
        foreach ($laporanPasien as $row) {
            $uniqueData[$row->id_share] = $row;
        }
        $data['uniqueDataLaporan'] = array_values($uniqueData);
        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/dataLaporan');
    }

    function laporanByTrx($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Rekam Medis Pasien';
        $data['pasienByTrx'] = $this->M_Visual->getPasienTrx($trxId);
        $data['diagnosaByTrx'] = $this->M_Visual->getDiagnosaByTrx($trxId);
        $data['resepByTrx'] = $this->M_Visual->getResepByTrx($trxId);

        foreach ($data['resepByTrx'] as $resep) {
            $data['namaObat'] = explode(', ', $resep->KeteranganObt);
            $data['satuanObat'] = explode(', ', $resep->satuan);
            $data['jumlahObat'] = explode(', ', $resep->quantity);
        }
        $id = $this->M_Visual->getIdByTrx($trxId);
        $laporanPasien = $this->M_Visual->combinedDataById($id);
        $uniqueData = array();
        foreach ($laporanPasien as $row) {
            if ($row->id_share == $id) {
                $uniqueData[$row->id_share] = $row;
            }
        }
        $data['uniqueDataLaporan'] = array_values($uniqueData);

        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/laporanByTrx');
    }
    // END Laporan

}
