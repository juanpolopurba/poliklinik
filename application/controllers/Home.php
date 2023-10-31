<?php

require 'vendor/autoload.php';

use PHPUnit\Util\Json;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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
    public function dashboardDokter()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DASHBOARD DOKTER';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa(); //query diagnosa untuk roleId DOKTER
        $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();

        $this->load->view('template/header', $data);
        $this->load->view('home/dashboardDokter');
    }

    function dashboardUser()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DASHBOARD USER';
        $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();

        $this->load->view('template/header', $data);
        $this->load->view('home/dashboardUser');
    }

    // Start Index Dokter
    function inputDiagnosa($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Visual->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Visual->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();

        $this->load->view('template/header', $data);
        $this->load->view('home/dokter/inputDiagnosa');
    }

    function updateDiagnosa($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Visual->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Visual->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa();
        $status = $this->M_Visual->getDiagnosaStatus($trxId);
        $this->inputRequired('Obat[]', 'Nama Obat');
        $this->inputRequired('aturan[]', 'Aturan Penggunaan Obat');
        $this->inputRequired('quantity[]', 'Jumlah Obat');
        $this->inputRequired('KetDiagnosa[]', 'Keterangan Diagnosa');
        $this->inputRequired('terapi', 'Anjuran');
        $this->inputRequired('therapyClassification', 'Klasifikasi Terapi');
        $this->inputRequired('fitnessType', 'Status Kebugaran');


        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/dokter/inputDiagnosa');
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
                'aturan' => htmlspecialchars(implode(', ', $this->input->post('aturan[]'))),
                'quantity' => htmlspecialchars(implode(', ', $this->input->post('quantity[]'))),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
            ];

            $insertDataTblDiagnosa = [
                'trxId' => htmlspecialchars($this->input->post('trxId')),
                'idDiagnosa' => htmlspecialchars(implode(', ', $diagId)),
                'KetDiagnosa' => htmlspecialchars(implode(' + ', $this->input->post('KetDiagnosa[]'))),
                'terapi' => htmlspecialchars($this->input->post('terapi')),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
            ];
            $updateDataTblPasien = [
                'status' => 'Selesai Pemeriksaan',
                'keluhan' => htmlspecialchars($this->input->post('keluhan')),
                'suratRujuk' => htmlspecialchars($suratRujuk),
                'suratSakit' => htmlspecialchars($suratSakit),
                'diagnosa' => 'Y',
                'resep' => 'Y',
                'dokNama' => htmlspecialchars($this->input->post('created_by')),
                'therapyClassification' => htmlspecialchars($this->input->post('therapyClassification')),
                'fitnessType' => htmlspecialchars($this->input->post('fitnessType')),
            ];

            if ($status == 'Y') {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Pasien Sudah Melakukan Pemeriksaan',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/dashboardDokter');
            } else {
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
                    header('Location: ' . base_url() . 'home/dashboardDokter');
                } else {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Berhasil Di Tambahkan',
                    'success'
                    )</script>");
                    header('Location: ' . base_url() . 'home/dashboardDokter');
                }
            }
        }
    }

    function tombolProses($trxId)
    {
        $data['login'] = $this->login;
        $status = $this->M_Visual->getStatus($trxId);
        $diagnosaStatus = $this->M_Visual->getDiagnosaStatus($trxId);
        $where = ['trxId' => $trxId];
        $table = 'tbl_pasien';

        if ($status == 'Proses') {
            $data = [
                'status' => 'Selesai Pemeriksaan'
            ];
            if ($diagnosaStatus == 'N') {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Pasien Belum Menerima Diagnosa & Resep',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/dashboardDokter');
            } else {
                $update = $this->M_Visual->update_data($where, $table, $data);
                if ($update == true) {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Selesai Pemeriksaan',
                    'Pasien Telah Selesai Pemeriksaan',
                    'success'
                    )</script>");
                    header('Location: ' . base_url() . 'home/dashboardDokter');
                } else {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Gagal Terupdate Ke Database',
                    'error'
                    )</script>");
                    header('Location: ' . base_url() . 'home/dashboardDokter');
                }
            }
        } else if ($status == 'Selesai Pemeriksaan') {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Pasien Ini Telah Melakukan Pemeriksaan',
                'warning'
                )</script>");
            header('Location: ' . base_url() . 'home/dashboardDokter');
        } else {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Pasien Ini Telah Selesai Pengobatan',
                'warning'
                )</script>");
            header('Location: ' . base_url() . 'home/dashboardDokter');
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
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Pasien Ini Telah Selesai Pengobatan',
                'success'
                )</script>");
            header('Location: ' . base_url() . 'home/dashboardUser');
        } else if ($status == 'Proses') {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Peringatan',
                'Pasien Ini Belum Selesai Pemeriksaan',
                'success'
                )</script>");
            header('Location: ' . base_url() . 'home/dashboardUser');
        } else {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Pasien Ini Telah Selesai Pengobatan',
                'success'
                )</script>");
            header('Location: ' . base_url() . 'home/dashboardUser');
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

    private function generateUniqueTrxId($initialTrxId): string
    {
        $trxId = $initialTrxId;
        $counter = 1; // Counter untuk inkremen

        // Cek apakah trx_id sudah ada dalam tabel
        while ($this->M_Visual->cekTrxIdExists($trxId)) {
            $counter++; // Tambahkan inkremen
            $trxId = $initialTrxId . '-' . $counter; // Generate trx_id baru
        }

        return $trxId;
    }

    function inputDataBerobatLuar()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Berobat Luar';
        $data['queryAllDiagnosa'] = $this->M_Visual->getDataDiagnosa();
        $tglAwal = htmlspecialchars($this->input->post('tglAwalSurDok', true));
        $tglAkhir = htmlspecialchars($this->input->post('tglAkhirSurDok', true));

        // hitung jumlah hari untuk surat sakit start
        $date_start = new DateTime($tglAwal);
        $date_end = new DateTime($tglAkhir);
        $selisih = $date_start->diff($date_end);
        $jumlah_hari = $selisih->days + 1;
        // hitung jumlah hari untuk surat sakit end

        $this->inputRequired('idShare', 'ID SHARE');
        $this->inputRequired('diagnosa', 'Diagnosa');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/pasien/dataBerobatLuar');
        } else {
            $inputBerobatLuar = [
                'idShare' => htmlspecialchars($this->input->post('idShare', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi')),
                'tglPengobatan' => htmlspecialchars($this->input->post('tglPengobatan', true)),
                'tglAwalSurDok' => $tglAwal,
                'tglAkhirSurDok' => $tglAkhir,
                'jumlahHari' => $jumlah_hari,
                'tglTerimaForm' => date("Y-m-d"),
                'namaTempat' => htmlspecialchars($this->input->post('namaTempat', true)),
                'namaDokter' => htmlspecialchars($this->input->post('namaDokter', true)),
                'diagnosa' => htmlspecialchars(implode(' + ', array_column(json_decode($this->input->post('diagnosa')), 'value')), true),
            ];

            $insert = $this->M_Visual->TambahData('tbl_berobat_luar', $inputBerobatLuar);
            if ($insert == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Pengobatan Luar Berhasil Ditambahkan',
                    'success'
                  )</script>");
                header('Location: ' . base_url() . 'home/dashboardUser');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Pengobatan Luar Gagal Ditambahkan',
                    'error'
                  )</script>");
                header('Location: ' . base_url() . 'home/dashboardUser');
            }
        }
    }

    function InputDataPasien()
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Input Data Pasien';
        $tglRegis = htmlspecialchars($this->input->post('tglRegis', true));
        $idShare = htmlspecialchars($this->input->post('id_share', true));
        $jumlahPengobatan = $this->M_Visual->countJumlahPengobatan($tglRegis, $idShare);

        $this->inputRequired('id_share', 'ID SHARE');
        $this->inputRequired('nama', 'Nama');
        $this->inputRequired('tglRegis', 'Tanggal Registrasi');
        $this->inputRequired('umur', 'Umur');
        $this->inputRequired('Jk', 'Jenis Kelamin');
        $this->inputRequired('posisi', 'Departemen');
        $this->inputRequired('tensi', 'Tensi Darah');
        $this->inputRequired('darah', 'Tensi Darah');
        $this->inputRequired('plant', 'Plant');
        $this->inputRequired('rbKeterangan', 'Keterangan Berobat');
        $this->inputRequired('consulType', 'Jenis Konsultasi');
        $this->inputRequired('incidentType', 'Jenis Insiden');
        $this->inputRequired('medicOfficer', 'Petugas Poliklinik');

        if ($this->form_validation->run() == false) {
            $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();
            $this->load->view('template/header', $data);
            $this->load->view('home/pasien/inputPasien');
        } else {
            $Keterangan = htmlspecialchars($this->input->post('rbKeterangan'));
            $hubKeluarga = htmlspecialchars($this->input->post('hubKeluarga'));
            if ($Keterangan == 'Karyawan') {
                $ketBerobat = 'Karyawan';
            } elseif ($Keterangan == 'Keluarga') {
                if ($hubKeluarga != null) {
                    switch ($hubKeluarga) {
                        case 'Suami':
                            $ketBerobat = 'Suami';
                            break;
                        case 'Istri':
                            $ketBerobat = 'Istri';
                            break;
                        case 'Anak':
                            $ketBerobat = 'Anak';
                            break;

                        default:
                            $ketBerobat = 'Karyawan';
                            break;
                    }
                } else {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                        'Gagal',
                        'Pilih Hubungan Keluarga Jika Keterangan Berobat Adalah Keluarga',
                        'error'
                      )</script>");
                    header('Location: ' . base_url() . 'home/InputDataPasien/');
                    return;
                }
            }
            if ($jumlahPengobatan > 0) {
                $imbuhan = "";
                switch ($jumlahPengobatan) {
                    case 1:
                        $imbuhan = 'ST';
                        break;
                    case 2:
                        $imbuhan = 'ND';
                        break;
                    case 3:
                        $imbuhan = 'RD';
                        break;
                    case 4:
                        $imbuhan = 'TH';
                        break;
                    case 5:
                        $imbuhan = 'TH';
                        break;
                    default:
                        $imbuhan = 'ST';
                        break;
                }
            } else {
                $imbuhan = 'ST';
            }
            $initialTrxId = str_replace(' ', '', date('Ymd-Hi-') . $this->input->post('id_share'));
            $trxId = $this->generateUniqueTrxId($initialTrxId);
            $tensi = htmlspecialchars($this->input->post('tensi'));
            $darah = htmlspecialchars($this->input->post('darah'));
            $tensi_drh = $tensi . '/' . $darah;
            $gulaDrh = htmlspecialchars($this->input->post('gulaDrh'));
            $suhuBdn = htmlspecialchars($this->input->post('suhuBdn'));
            $data = [
                'trxId' => $trxId,
                'id_share' => htmlspecialchars($this->input->post('id_share', true)),
                'Nama' => htmlspecialchars($this->input->post('nama', true)),
                'Jk' => htmlspecialchars($this->input->post('Jk')),
                'tensi_drh' => $tensi_drh,
                'gulaDrh' => $gulaDrh,
                'suhuBdn' => $suhuBdn,
                'umur' => htmlspecialchars($this->input->post('umur', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                'keluhan' => htmlspecialchars($this->input->post('keluhan', true)),
                'tglRegis' => htmlspecialchars($this->input->post('tglRegis', true)),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => htmlspecialchars($this->input->post('petugasKlinik', true)),
                'ketBerobat' => $ketBerobat,
                'consultationType' => htmlspecialchars($this->input->post('consulType', true)),
                'incidentType' => htmlspecialchars($this->input->post('incidentType', true)),
                'medicOfficer' => htmlspecialchars($this->input->post('medicOfficer', true)),
                'case' => $jumlahPengobatan . $imbuhan,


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
                header('Location: ' . base_url() . 'home/dashboardUser');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Berhasil',
					'Data Pasien Berhasil Di Tambahkan',
					'success'
				  )</script>");
                header('Location: ' . base_url() . 'home/dashboardUser');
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
        $this->inputRequired('incidentType', 'Jenis Insiden');
        $this->inputRequired('consulType', 'Jenis Konsultasi');
        $this->inputRequired('ketBerobat', 'Keterangan Berobat');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
				'Gagal',
				'Pastikan Semua Data Diisi!',
				'error'
			  )</script>");
            header('Location: ' . base_url() . 'home/dashboardUser');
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
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Berhasil Di Simpan',
                    'success'
                  )</script>");
                header('Location: ' . base_url() . 'home/dashboardUser');
            }
        }
    }

    public function pasienDelete($idPasien)
    {
        $where = array('idPasien' => $idPasien);
        $this->M_Visual->delete_data($where, 'tbl_pasien');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
		<strong>Data Berhasil Dihapus!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('home/dashboardUser');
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
        $this->inputUnique('idShare', 'ID SHARE', 'tbl_user');
        $this->inputUnique('username', 'Username', 'tbl_user');


        if ($this->form_validation->run() == false) {
            $data['tbl_user'] = $this->M_Visual->getDataUser();
            $this->load->view('template/header', $data);
            $this->load->view('home/user/dataUser', $data);
        } else {

            $data = [
                'plant_id' => htmlspecialchars($this->input->post('plant_id', true)),
                'idShare' => htmlspecialchars($this->input->post('idShare', true)),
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
        $this->inputRequired('idShare', 'ID SHARE');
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
                'idShare' => htmlspecialchars($this->input->post('idShare', true)),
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
                'idShare' => $this->input->post('nikLama'),
            ];
            if (!$this->db->update('tbl_user', $update_data, $where)) {;

                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
				<strong><?= $this->db->error(); ?></strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Gagal',
					'Username atau ID SHARE Sudah Digunakan!',
					'error'
				  )</script>");
                header('Location: ' . base_url() . 'home/dataUserEdit/' . $this->input->post('nikLama'));
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
				<strong><?= $this->db->error(); ?></strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Berhasil',
					'Data Berhasil Di Simpan',
					'success'
				  )</script>");
                header('Location: ' . base_url() . 'home/dataUser/');
            }
        }
    }

    public function deleteDataUser($idShare)
    {
        $where = array('idShare' => $idShare);
        $this->M_Visual->delete_data($where, 'tbl_user');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
		<strong>Data Berhasil Dihapus!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('home/dataUser');
    }

    public function dataUserEdit($idShare)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Ubah Data User';
        $data['getDataUserById'] = $this->M_Visual->getDataById('tbl_user', 'idShare', $idShare);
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
        $namaKaryawan = htmlspecialchars($this->input->post('namaKaryawan', true));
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
                    'namaKaryawan' => strtoupper($namaKaryawan),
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

        $this->inputUnique('NamaObt', 'Nama Obat', 'tbm_obat');
        $this->inputRequired('NamaObt', 'Nama Obat');
        $this->inputRequired('JenisObt', 'Jenis Obat');
        $this->inputRequired('Stok', 'Kuantitas');
        $this->inputRequired('KeteranganObt', 'Keterangan Obat');
        $this->inputRequired('Exp', 'Tanggal Kadaluarsa');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/obat/editObat', $data);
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
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Gagal Di Tambahkan',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/dataObat');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Obat Berhasil Di Simpan',
                    'success'
                    )</script>");
                header('Location: ' . base_url() . 'home/dataObat');
            }
        }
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
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Data Obat Berhasil Di Simpan',
                'success'
                )</script>");
            header('Location: ' . base_url() . 'home/dataObat');
        }
    }

    // function updateDataObat()
    // {
    //     $this->db->db_debug = false;
    //     $data['login'] = $this->login;
    //     $data['title'] = 'Data Obat';
    //     $data['allObat'] = $this->M_Visual->getObatTbm();

    //     $this->inputRequired('NamaObt', 'Nama Obat');
    //     $this->inputRequired('JenisObt', 'Jenis Obat');
    //     $this->inputRequired('Stok', 'Kuantitas');
    //     $this->inputRequired('KeteranganObt', 'Keterangan Obat');
    //     $this->inputRequired('Exp', 'Tanggal Kadaluarsa');

    //     if ($this->form_validation->run() == false) {
    //         $this->session->set_flashdata('message', "<script>Swal.fire(
    //             'Gagal',
    //             'Data Gagal Di Tambahkan',
    //             'error'
    //             )</script>");
    //         header('Location: ' . base_url() . 'home/editObat');
    //     } else {
    //         $update_data = [
    //             'NamaObt' => htmlspecialchars($this->input->post('NamaObt', true)),
    //             'JenisObt' => htmlspecialchars($this->input->post('JenisObt', true)),
    //             'Stok' => htmlspecialchars($this->input->post('Stok', true)),
    //             'KeteranganObt' => htmlspecialchars($this->input->post('KeteranganObt', true)),
    //             'Exp' => htmlspecialchars($this->input->post('Exp', true)),
    //             'update_at' => htmlspecialchars($this->input->post('update_at', true)),
    //             'created_by' => htmlspecialchars($this->login->nama),
    //         ];
    //         $where = ['IdObt' => $this->input->post('IdObt')];
    //         $table = 'tbm_obat';
    //         $update = $this->M_Visual->update_data($where, $table, $update_data);
    //         if ($update == false) {
    //             $this->session->set_flashdata('message', "<script>Swal.fire(
    //                 'Gagal',
    //                 'Data Gagal Di Tambahkan',
    //                 'error'
    //                 )</script>");
    //             header('Location: ' . base_url() . 'home/dataObat');
    //         } else {
    //             $this->session->set_flashdata('message', "<script>Swal.fire(
    //                 'Berhasil',
    //                 'Data Obat Berhasil Di Simpan',
    //                 'success'
    //                 )</script>");
    //             header('Location: ' . base_url() . 'home/dataObat');
    //         }
    //     }
    // }

    function deleteDataObat($IdObt)
    {
        $where = array('IdObt' => $IdObt);
        $this->M_Visual->delete_data($where, 'tbm_obat');
        $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Data Obat Berhasil Di Hapus',
            'success'
            )</script>");
        header('Location: ' . base_url() . 'home/dataObat');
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

    function laporanBerobatLuar()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA BEROBAT LUAR';
        $data['berobatLuar'] = $this->M_Visual->getAllLaporanLuar();

        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/dataLaporanBerobatLuar');
    }

    public function viewLaporan()
    {
        $tanggal_start = $this->input->post('tanggal_start');
        $tanggal_end = $this->input->post('tanggal_end');
        $dataLaporan = $this->sortLaporan();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($dataLaporan)) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Data Tidak Ditemukan',
                'Tidak Ada Data Laporan Pada Tanggal " . $tanggal_start . "-" . $tanggal_end . "',
                'error'
                )</script>");
                header('Location: ' . base_url() . 'home/viewLaporan');
                $this->dataLaporan($dataLaporan);
            } else {
                $this->dataLaporan($dataLaporan);
            }
        } else {
            $this->dataLaporan($dataLaporan);
        }
    }

    function dataLaporan($dataLaporan)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Laporan Pasien';
        $tanggal_start = $this->input->post('tanggal_start');
        $tanggal_end = $this->input->post('tanggal_end');
        $data['laporanPasien'] = $dataLaporan;
        $data['tglAwal'] = $tanggal_start;
        $data['tglAkhir'] = $tanggal_end;

        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/dataLaporan');
    }


    function generateExcel()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Laporan Pasien';
        $data['laporanPasien'] = $this->dataLaporan;
        $tanggal_start = $this->input->post('tanggal_start');
        $tanggal_end = $this->input->post('tanggal_end');
        $dataLaporan = $this->sortLaporan();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($dataLaporan)) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Data Tidak Ditemukan',
                    'Tidak Ada Data Laporan Pada Tanggal " . $tanggal_start . " Sampai " . $tanggal_end . "',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/viewLaporan');
            } else {
                $this->exportExcel($dataLaporan);
            }
        }
        $this->dataLaporan($dataLaporan);
    }

    function sortLaporan()
    {
        $tanggal_start = $this->input->post('tanggal_start');
        $tanggal_end = $this->input->post('tanggal_end');

        // Memanggil fungsi combinedDataLaporan() dari model
        $dataLaporan = $this->M_Visual->combinedDataLaporan();

        if ($tanggal_start && $tanggal_end) {
            // Jika tanggal start dan tanggal end diisi, lakukan sorting
            $filtered_laporan = array();

            // Loop melalui data laporan dan filter berdasarkan tanggal
            foreach ($dataLaporan as $laporan) {
                $tanggal_laporan = $laporan->tglRegis;
                if ($tanggal_laporan >= $tanggal_start && $tanggal_laporan <= $tanggal_end) {
                    $filtered_laporan[] = $laporan;
                }
            }
            if (empty($filtered_laporan)) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Data Tidak Ditemukan',
                    'Tidak Ada Data Laporan Pada Tanggal " . $tanggal_start . " sampai " . $tanggal_end . "',
                    'warning'
                    )</script>");
                header('Location: ' . base_url() . 'home/dataLaporan');
            } else {
                $filtered_laporan;
                return $filtered_laporan;
            }
        } elseif (!isset($tanggal_start) && !isset($tanggal_end)) {
            $allDataLaporan = $this->M_Visual->combinedDataLaporan();
            return $allDataLaporan;
        }
    }

    function rekamMedis($id_share)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Rekam Medis -';
        $data['rekamMedis'] = $this->M_Visual->getDataById('tbl_pasien', 'id_share', $id_share);
        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/rekamMedis');
    }

    function laporanByTrx($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Rekam Medis Pasien';
        $data['pasienByTrx'] = $this->M_Visual->getPasienTrx($trxId);
        $data['diagnosaByTrx'] = $this->M_Visual->getDiagnosaByTrx($trxId);
        $data['resepByTrx'] = $this->M_Visual->getResepByTrx($trxId);
        $data['id_share'] = $this->M_Visual->getIdByTrx($trxId);
        $id_share = $this->M_Visual->getPasienTrx($trxId);
        foreach ($id_share as $id) {
            $id_foto = $id->id_share;
        }
        $data['fotoKaryawan'] = $this->M_Visual->getFotoKaryawan($id_foto);


        foreach ($data['resepByTrx'] as $resep) {
            $data['namaObat'] = explode(', ', $resep->KeteranganObt);
            $data['satuanObat'] = explode(', ', $resep->aturan);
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
        $this->load->view('home/laporan/laporanByTrx', $data);
    }

    private function sortByDate()
    {
        $tanggalStart = $this->input->post('tanggal_start');
        $tanggalEnd = $this->input->post('tanggal_end');

        // Panggil Model Anda untuk melakukan sorting berdasarkan tanggal
        $sortedData = $this->your_model_name->sortDataByDate($tanggalStart, $tanggalEnd);

        // Buat tampilan data yang di-sort dan kirimkan ke tampilan
        return $sortedData;
    }
    // END Laporan

    // Generate File Start
    function exportExcel($therapyData)
    {
        $tanggal_start = $this->input->post('tanggal_start');
        $tanggal_end = $this->input->post('tanggal_end');
        $dateString1 = $tanggal_start;
        $timestamp = strtotime($dateString1);
        $bulan1 = date("F", $timestamp);
        $dateString2 = $tanggal_start;
        $timestamp = strtotime($dateString2);
        $bulan2 = date("F", $timestamp);
        // $therapyData = $this->M_Clinic->combinedDataLaporan();
        $tableHead = [
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
                'bold' => true,
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'color' => ['rgb' => '0000FF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $spreadsheet = new Spreadsheet();
        $activeWorksheet = $spreadsheet->getActiveSheet();

        $activeWorksheet->setCellValue('A1', 'Laporan Data Pasien E-Clinic');
        if ($bulan1 == $bulan2) {
            $activeWorksheet->setCellValue('A2', 'Periode : ' . $bulan1);
        } else {
            $activeWorksheet->setCellValue('A2', 'Periode : ' . $bulan1 . '-' . $bulan2);
        }

        $activeWorksheet->mergeCells("A1:F1");
        $activeWorksheet->mergeCells("A3:A4");
        $activeWorksheet->mergeCells("B3:B4");
        $activeWorksheet->mergeCells("C3:C4");
        $activeWorksheet->mergeCells("D3:D4");
        $activeWorksheet->mergeCells("E3:E4");
        $activeWorksheet->mergeCells("F3:F4");
        $activeWorksheet->mergeCells("G3:G4");
        $activeWorksheet->mergeCells("H3:H4");
        $activeWorksheet->mergeCells("I3:I4");
        $activeWorksheet->mergeCells("J3:J4");
        $activeWorksheet->mergeCells("K3:K4");
        $activeWorksheet->mergeCells("L3:L4");
        $activeWorksheet->mergeCells("M3:M4");
        $activeWorksheet->mergeCells("N3:N4");
        $activeWorksheet->mergeCells("O3:O4");
        $activeWorksheet->mergeCells("P3:P4");
        $activeWorksheet->mergeCells("AA3:AA4");
        $activeWorksheet->mergeCells("AB3:AB4");
        $activeWorksheet->mergeCells("AC3:AC4");
        $activeWorksheet->getStyle('A1:F1')->applyFromArray($tableHead);
        $activeWorksheet->getStyle('A1')->getFont()->setSize(20);

        $columnWidths = [
            'A' => 5,
            'B' => 15,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 20,
            'H' => 10,
            'I' => 15,
            'J' => 15,
            'K' => 15,
            'L' => 15,
            'M' => 20,
            'N' => 25,
            'O' => 25,
            'P' => 20,
            'Q' => 15,
            'R' => 15,
            'S' => 15,
            'T' => 15,
            'U' => 15,
            'V' => 15,
            'W' => 15,
            'X' => 15,
            'Y' => 15,
            'Z' => 15,
            'AA' => 15,
            'AB' => 15,
            'AC' => 15,
        ];
        $rows = 3;
        foreach ($columnWidths as $column => $width) {
            $activeWorksheet->getColumnDimension($column)->setWidth($width);
        }

        $columnHeaders = [
            'A3' => 'No',
            'B3' => 'Consultation Date',
            'C3' => 'Consultation Time',
            'D3' => 'Department',
            'E3' => 'Name',
            'F3' => 'Age',
            'G3' => 'Company',
            'H3' => 'Sex',
            'I3' => 'Type',
            'J3' => 'Nationality',
            'K3' => 'Consultation Type',
            'L3' => 'Case',
            'M3' => 'Incident Type',
            'N3' => 'Subjective',
            'O3' => 'Objective',
            'P3' => 'Assessment(Diagnosis)',
            'Q3' => 'Management & Therapy',
            'Q4' => 'Therapy 1',
            'R4' => 'Qty',
            'S4' => 'Therapy 2',
            'T4' => 'Qty',
            'U4' => 'Therapy 3',
            'V4' => 'Qty',
            'W4' => 'Therapy 4',
            'X4' => 'Qty',
            'Y4' => 'Therapy 5',
            'Z4' => 'Qty',
            'AA3' => 'Therapy Classification',
            'AB3' => 'Fitness Status',
            'AC3' => 'Medic Officer',
        ];

        foreach ($columnHeaders as $cell => $header) {
            $activeWorksheet->setCellValue($cell, $header);
            $activeWorksheet->getStyle($cell)->applyFromArray($tableHead);
        }

        $activeWorksheet->mergeCells('Q3:Z3');
        $therapyColumns = ['Q', 'S', 'U', 'W', 'Y']; // Kolom Therapy 1 hingga Therapy 5
        $qtyColumn = ['R', 'T', 'V', 'X', 'Z'];
        $rowData = 5;
        $no = 1;

        foreach ($therapyData as $data) {
            $dateString = $data->created_at;
            $hari = substr($dateString, 8, 2);
            $jam = substr($dateString, 11, 2);
            $menit = substr($dateString, 14, 2);
            $waktu = $jam . ':' . $menit;

            $suhu = $data->suhuBdn;
            $tensi = $data->tensi_drh;
            $ketPasien = 'TD : ' . $tensi . ' SB : ' . $suhu . ' C';
            if ($data->Jk == 'PRIA') {
                $sex = 'MALE';
            } else {
                $sex = 'FEMALE';
            }

            $activeWorksheet->setCellValue('A' . $rowData, $no++);
            $activeWorksheet->setCellValue('B' . $rowData, $hari);
            $activeWorksheet->setCellValue('C' . $rowData, $waktu);
            $activeWorksheet->setCellValue('D' . $rowData, strtoupper($data->posisi));
            $activeWorksheet->setCellValue('E' . $rowData, strtoupper($data->nama));
            $activeWorksheet->setCellValue('F' . $rowData, $data->umur);
            $activeWorksheet->setCellValue('G' . $rowData, 'PT. TIRTA INVESTAMA PLANT CITEUREUP');
            $activeWorksheet->setCellValue('H' . $rowData, $sex);
            $activeWorksheet->setCellValue('I' . $rowData, ($data->ketBerobat == 'Karyawan') ? 'CLIENT' : 'FAMILY');
            $activeWorksheet->setCellValue('J' . $rowData, 'INDONESIA');
            $activeWorksheet->setCellValue('K' . $rowData, $data->consultationType);
            $activeWorksheet->setCellValue('L' . $rowData, $data->case);
            $activeWorksheet->setCellValue('M' . $rowData, $data->incidentType);
            $activeWorksheet->setCellValue('N' . $rowData, $data->keluhan);
            $activeWorksheet->setCellValue('O' . $rowData, $ketPasien);
            $activeWorksheet->setCellValue('P' . $rowData, $data->KetDiagnosa);
            $activeWorksheet->setCellValue('AA' . $rowData, $data->therapyClassification);
            $activeWorksheet->setCellValue('AB' . $rowData, $data->fitnessType);
            $activeWorksheet->setCellValue('AC' . $rowData, strtoupper($data->medicOfficer));

            $namaObat = explode(', ', $data->KeteranganObt);
            $qty = explode(', ', $data->quantity);
            $activeWorksheet->setCellValue('R' . $rowData, var_dump($qty));
            $i = 0;
            $x = 0;
            foreach ($therapyColumns as $therapyColumn) {
                // Ambil data obat
                $therapyValue = isset($namaObat[$i]) ? $namaObat[$i] : '';


                // Set nilai pada kolom Therapy
                $activeWorksheet->setCellValue($therapyColumn . $rowData, strtoupper($therapyValue));

                // Increment indeks
                $i++;
            }
            foreach ($qtyColumn as $column) {
                $qtyValue = isset($qty[$x]) ? $qty[$x] : '';
                $activeWorksheet->setCellValue($column . $rowData, $qtyValue);

                $x++;
            }
            $rowData++;
        }

        foreach (range('A', 'AC') as $column) {
            $activeWorksheet->getColumnDimension($column)->setAutoSize(true);
        }

        $dataRowCount = $rowData - 1;
        $lastColumn = 'AC';
        $lastRow = $dataRowCount;

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];
        $activeWorksheet->getStyle('A3:' . $lastColumn . $lastRow)->applyFromArray($styleArray);



        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $filename = 'Data-Laporan-E-Clinic-' . $tanggal_start . '_' . $tanggal_end . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $writer->save('php://output');
    }

    // Generate File End

    // Controller View Antrian Start
    public function dashboardAntrian()
    {
        $data['login'] = $this->login;
        $data['title'] = 'LIST PASIEN';
        $data['diagnosa'] = $this->M_Visual->getDataDiagnosa(); //query diagnosa untuk roleId DOKTER
        $data['queryPasienTbl'] = $this->M_Visual->getPasienTbl();

        $this->load->view('template/header', $data);
        $this->load->view('home/dashboardAntrian');
    }

    function getDataStatus($trxId)
    {
        $status = $this->M_Visual->getStatus($trxId);

        // Kembalikan status dalam format JSON
        echo json_encode(['status' => $status]);
    }
    // Controller View Antrian End
}
