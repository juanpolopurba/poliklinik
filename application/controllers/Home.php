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
        if ($this->session->userdata('logged_in') !== true) {
            // Sesuatu yang dapat Anda tambahkan jika sesi telah habis
            redirect('auth/logout2'); // Redirect ke halaman login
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
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa(); //query diagnosa untuk roleId DOKTER
        $data['queryPasienTbl'] = $this->M_Clinic->getPasienTbl();

        $this->load->view('template/header', $data);
        $this->load->view('home/dashboardDokter');
    }

    function dashboardUser()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DASHBOARD USER';
        $data['queryPasienTbl'] = $this->M_Clinic->getPasienTbl();

        $this->load->view('template/header', $data);
        $this->load->view('home/dashboardUser');
    }

    // Start Index Dokter
    function inputDiagnosa($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Clinic->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['NamaDokter'] = $this->M_Clinic->getAllDokter();
        $data['suratSakit'] = $this->M_Clinic->cekSuratSakit($trxId);
        $data['suratRujuk'] = $this->M_Clinic->cekSuratRujuk($trxId);
        $data['dataObat'] = $this->M_Clinic->getObatTbm();
        $idShare = $this->M_Clinic->getIdShareByTrx($trxId);
        $data['tglLahir'] = $this->M_Clinic->getTglLahir($idShare);
        $data['dokterBertugas'] = $this->M_Clinic->getNamaDokter($trxId);
        $obat = $this->M_Clinic->getObatTbm();
        $obatBukanRacikan = [];
        foreach ($obat as $obt) {
            if (strpos($obt->KeteranganObt, ' + ') == false) {
                $obatBukanRacikan[] = $obt->NamaObt;
            }
        }
        $data['obtBukanRacikan'] = $obatBukanRacikan;

        $this->load->view('template/header', $data);
        $this->load->view('home/dokter/inputDiagnosa');
    }

    function inputSuratSakit($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Clinic->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['NamaDokter'] = $this->M_Clinic->getAllDokter();
        $data['suratSakit'] = $this->M_Clinic->cekSuratSakit($trxId);
        $data['suratRujuk'] = $this->M_Clinic->cekSuratRujuk($trxId);
        $data['dataObat'] = $this->M_Clinic->getObatTbm();
        $idShare = $this->M_Clinic->getIdShareByTrx($trxId);
        $data['tglLahir'] = $this->M_Clinic->getTglLahir($idShare);
        $data['dokterBertugas'] = $this->M_Clinic->getNamaDokter($trxId);


        $ketDiagnosa = $this->M_Clinic->getDiagnosaByTrx($trxId);
        $diagnosa = [];
        foreach ($ketDiagnosa as $diag) {
            $diagnosa[] = explode(' + ', $diag->KetDiagnosa);
        }


        $obat = $this->M_Clinic->getObatTbm();
        $obatBukanRacikan = [];
        foreach ($obat as $obt) {
            if (strpos($obt->KeteranganObt, ' + ') == false) {
                $obatBukanRacikan[] = $obt->NamaObt;
            }
        }
        $data['obtBukanRacikan'] = $obatBukanRacikan;

        $this->inputRequired('tglAwal', 'Tanggal Awal');
        $this->inputRequired('tglAkhir', 'Tanggal Akhir');
        $this->inputRequired('dokNama', 'Dokter Yang Bertugas');

        if ($this->form_validation->run() == false) {

            $this->load->view('template/header', $data);
            $this->load->view('home/dokter/inputDiagnosa');
        } else {
            $tanggal_awal = htmlspecialchars($this->input->post('tglAwal', true));
            $tanggal_akhir = htmlspecialchars($this->input->post('tglAkhir', true));

            if ($tanggal_awal && $tanggal_akhir && strtotime($tanggal_awal) > strtotime($tanggal_akhir)) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Tanggal Akhir Harus Lebih Besar Dari Tanggal Awal',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
            } else {
                if ($data['suratSakit'] == true) {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                        'Gagal',
                        'Pasien Sudah Memiliki Surat Sakit',
                        'error'
                        )</script>");
                    header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
                    return;
                }
                // Penghitungan Jumlah Hari Izin
                $tanggal_awal_obj = new DateTime($tanggal_awal);
                $tanggal_akhir_obj = new DateTime($tanggal_akhir);
                $selisih = $tanggal_akhir_obj->diff($tanggal_awal_obj)->days + 1;

                $dataInput = [
                    'trxId' => htmlspecialchars($this->input->post('trxId', true)),
                    'idShare' => htmlspecialchars($this->input->post('idShare', true)),
                    'nama' => htmlspecialchars($this->input->post('nama', true)),
                    'umur' => htmlspecialchars($this->input->post('umur', true)),
                    'jk' => htmlspecialchars($this->input->post('jk', true)),
                    'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                    'tglAwal' => $tanggal_awal,
                    'tglAkhir' => $tanggal_akhir,
                    'created_by' => htmlspecialchars($this->input->post('dokNama', true)),
                    'created_at' => date("Y-m-d H:i:s"),
                    'jumlahHari' => $selisih,
                ];

                $dataSurat = [
                    'suratSakit' => 'Y',
                ];
                $trxId = htmlspecialchars($this->input->post('trxId', true));
                $where = ['trxId' => $trxId];
                $this->M_Clinic->update_data($where, 'tbl_pasien', $dataSurat);
                $insert = $this->M_Clinic->TambahData('tbl_surat_sakit', $dataInput);
                if ($insert == false) {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Surat Sakit Gagal Dibuat',
                    'error'
                    )</script>");
                    header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
                } else {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Surat Sakit Berhasil Dibuat',
                    'success'
                    )</script>");
                    header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
                }
            }
        }
    }

    function inputSuratRujuk($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Clinic->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['NamaDokter'] = $this->M_Clinic->getAllDokter();
        $data['suratSakit'] = $this->M_Clinic->cekSuratSakit($trxId);
        $data['suratRujuk'] = $this->M_Clinic->cekSuratRujuk($trxId);
        $data['dataObat'] = $this->M_Clinic->getObatTbm();
        $idShare = $this->M_Clinic->getIdShareByTrx($trxId);
        $data['tglLahir'] = $this->M_Clinic->getTglLahir($idShare);
        $data['dokterBertugas'] = $this->M_Clinic->getNamaDokter($trxId);
        $obat = $this->M_Clinic->getObatTbm();
        $obatBukanRacikan = [];
        foreach ($obat as $obt) {
            if (strpos($obt->KeteranganObt, ' + ') == false) {
                $obatBukanRacikan[] = $obt->NamaObt;
            }
        }
        $data['obtBukanRacikan'] = $obatBukanRacikan;

        $this->inputRequired('dokNama', 'Dokter Yang Bertugas');
        $this->inputRequired('pemeriksaan', 'Permintaan Pemeriksaan');
        $this->inputRequired('diagnosis', 'Diagnosis');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/dokter/inputDiagnosa');
        } else {
            $inputDiagnosa = array_column(json_decode($this->input->post('diagnosis')), 'value');
            $pemisah = "-";
            $diagnosa = [];
            $hasil = "";
            foreach ($inputDiagnosa as $inputString) {
                $parts = explode($pemisah, $inputString); // $parts berisi nama diagnosa
                if (count($parts) === 2) {
                    $result = $parts[1];  // Bagian setelah tanda "-"
                    $diagnosa[] = $result;
                    $hasil = implode(', ', $diagnosa);
                }
            }
            $dataInput = [
                'trxId' => htmlspecialchars($this->input->post('trxId', true)),
                'idShare' => htmlspecialchars($this->input->post('idShare', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'tglLahir' => htmlspecialchars($this->input->post('tglLahir', true)),
                'jk' => htmlspecialchars($this->input->post('jk', true)),
                'pemeriksaan' => implode(' + ', array_column(json_decode($this->input->post('pemeriksaan')), 'value')),
                'created_by' => htmlspecialchars($this->input->post('dokNama', true)),
                'created_at' => date("Y-m-d H:i:s"),
                'diagnosis' => $hasil
            ];
            $dataSurat = [
                'suratRujuk' => 'Y',
            ];
            $trxId = htmlspecialchars($this->input->post('trxId', true));
            $where = ['trxId' => $trxId];
            $this->M_Clinic->update_data($where, 'tbl_pasien', $dataSurat);
            $insert = $this->M_Clinic->TambahData('tbl_surat_rujuk', $dataInput);
            if ($insert == false) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Surat Rujuk Gagal Dibuat',
                'error'
                )</script>");
                header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Surat Rujuk Berhasil Dibuat',
                'success'
                )</script>");
                header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
            }
        }
    }

    function updateSuratRujuk($trxId)
    {
        $inputDiagnosa = array_column(json_decode($this->input->post('diagnosis')), 'value');
        $pemisah = "-";
        $diagnosa = [];
        $hasil = "";
        foreach ($inputDiagnosa as $inputString) {
            $parts = explode($pemisah, $inputString); // $parts berisi nama diagnosa
            if (count($parts) === 2) {
                $result = $parts[1];  // Bagian setelah tanda "-"
                $diagnosa[] = $result;
            } else {
                $diagnosa[] = $inputString;
            }
            $hasil = implode(', ', $diagnosa);
        }
        $dataInput = [
            'trxId' => htmlspecialchars($this->input->post('trxId', true)),
            'idShare' => htmlspecialchars($this->input->post('idShare', true)),
            'nama' => htmlspecialchars($this->input->post('nama', true)),
            'tglLahir' => htmlspecialchars($this->input->post('tglLahir', true)),
            'jk' => htmlspecialchars($this->input->post('jk', true)),
            'pemeriksaan' => implode(' + ', array_column(json_decode($this->input->post('pemeriksaan')), 'value')),
            'created_by' => htmlspecialchars($this->input->post('namaDokterSuratRujuk', true)),
            'created_at' => date("Y-m-d H:i:s"),
            'diagnosis' => $hasil
        ];

        $where = ['trxId' => $trxId];
        $update = $this->M_Clinic->update_data($where, 'tbl_surat_rujuk', $dataInput);
        if ($update == false) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
            'Gagal',
            'Surat Rujuk Gagal Diperbarui',
            'error'
            )</script>");
            header('Location: ' . base_url() . 'home/dataBerobat/' . $trxId);
        } else {
            $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Surat Rujuk Berhasil Diperbarui',
            'success'
            )</script>");
            header('Location: ' . base_url() . 'home/dataBerobat/' . $trxId);
        }
    }

    function updateSuratSakit($trx_Id)
    {
        $tanggal_awal = htmlspecialchars($this->input->post('tglAwal', true));
        $tanggal_akhir = htmlspecialchars($this->input->post('tglAkhir', true));

        // Penghitungan Jumlah Hari Izin
        $tanggal_awal_obj = new DateTime($tanggal_awal);
        $tanggal_akhir_obj = new DateTime($tanggal_akhir);
        $selisih = $tanggal_akhir_obj->diff($tanggal_awal_obj)->days + 1;

        $dataInput = [
            'tglAwal' => $tanggal_awal,
            'tglAkhir' => $tanggal_akhir,
            'created_by' => htmlspecialchars($this->input->post('namaDokterSuratSakit', true)),
            'created_at' => htmlspecialchars($this->input->post('tglFormSuratSakit', true)),
            'jumlahHari' => $selisih,
            'update_by' => htmlspecialchars($this->input->post('updated_by', true)),
            'update_at' => date("Y-m-d H:i:s"),
        ];
        $where = ['trxId' => $trx_Id];
        $update = $this->M_Clinic->update_data($where, 'tbl_surat_sakit', $dataInput);
        if ($update == false) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Surat Sakit Gagal Diperbarui',
                'error'
                )</script>");
            header('Location: ' . base_url() . 'home/dataBerobat/' . $trx_Id);
        } else {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Surat Sakit Berhasil Diperbarui',
                'success'
                )</script>");
            header('Location: ' . base_url() . 'home/dataBerobat/' . $trx_Id);
        }
    }

    function updateDiagnosa($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Clinic->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['NamaDokter'] = $this->M_Clinic->getAllDokter();
        $data['suratSakit'] = $this->M_Clinic->cekSuratSakit($trxId);
        $data['suratRujuk'] = $this->M_Clinic->cekSuratRujuk($trxId);
        $data['dataObat'] = $this->M_Clinic->getObatTbm();
        $status = $this->M_Clinic->getDiagnosaStatus($trxId);
        $idShare = $this->M_Clinic->getIdShareByTrx($trxId);
        $data['tglLahir'] = $this->M_Clinic->getTglLahir($idShare);
        $data['dokterBertugas'] = $this->M_Clinic->getNamaDokter($trxId);
        $obat = $this->M_Clinic->getObatTbm();
        $obatBukanRacikan = [];
        foreach ($obat as $obt) {
            if (strpos($obt->KeteranganObt, ' + ') == false) {
                $obatBukanRacikan[] = $obt->NamaObt;
            }
        }
        $data['obtBukanRacikan'] = $obatBukanRacikan;

        $this->inputRequired('Obat[]', 'Nama Obat');
        $this->inputRequired('aturan[]', 'Aturan Penggunaan Obat');
        $this->inputRequired('quantity[]', 'Jumlah Obat');
        $this->inputRequired('diagnosa', 'Keterangan Diagnosa');
        $this->inputRequired('terapi', 'Anjuran');
        $this->inputRequired('therapyClassification', 'Klasifikasi Terapi');
        $this->inputRequired('fitnessType', 'Status Kebugaran');
        $this->inputRequired('subjective', 'Subjective');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/dokter/inputDiagnosa');
        } else {
            $ID_Diagnosa = array_column(json_decode($this->input->post('diagnosa')), 'value');
            $data['idDiagnosa'] = $ID_Diagnosa;
            // $ketDiagnosa = explode(' + ', $ID_Diagnosa);
            $diagId = array();
            foreach ($ID_Diagnosa as $keterangan) { // foreach untuk mengambil ID Diagnosa
                $idDiagnosa = $this->M_Clinic->getDiagnosaIdByKeterangan($keterangan);
                if ($idDiagnosa !== false) {
                    $diagId[] = $idDiagnosa;
                }
            }

            $ketObat = $this->input->post('Obat[]');
            $obtId = array();
            foreach ($ketObat as $nama) { //foreach untuk mengambil ID Obat
                $idObat = $this->M_Clinic->getObatIdByNama($nama);
                if ($idObat !== false) {
                    $obtId[] = $idObat;
                }
            }

            $cekSuratSakit = $this->M_Clinic->cekSuratSakit($trxId);
            $cekSuratRujuk = $this->M_Clinic->cekSuratRujuk($trxId);

            if ($cekSuratSakit == true) {
                $suratSakit = 'Y';
            } else {
                $suratSakit = 'N';
            }

            if ($cekSuratRujuk == true) {
                $suratRujuk = 'Y';
            } else {
                $suratRujuk = 'N';
            }
            $inputDiagnosa = array_column(json_decode($this->input->post('diagnosa')), 'value');
            $pemisah = "-";
            $diagnosa = [];
            $hasil = "";
            foreach ($inputDiagnosa as $inputString) {
                $parts = explode($pemisah, $inputString); // $parts berisi nama diagnosa
                if (count($parts) === 2) {
                    $result = $parts[1];  // Bagian setelah tanda "-"
                    $diagnosa[] = $result;
                    $hasil = implode(' + ', $diagnosa);
                }
            }

            $insertDataTblResep = [
                'trxId' => htmlspecialchars($this->input->post('trxId')),
                'IdObt' => htmlspecialchars(implode(', ', $obtId)),
                'KeteranganObt' => htmlspecialchars(implode(' + ', $this->input->post('Obat[]'))),
                'aturan' => htmlspecialchars(implode(', ', $this->input->post('aturan[]'))),
                'quantity' => htmlspecialchars(implode(', ', $this->input->post('quantity[]'))),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
            ];

            $insertDataTblDiagnosa = [
                'trxId' => htmlspecialchars($this->input->post('trxId')),
                'idDiagnosa' => htmlspecialchars(implode(', ', $diagId)),
                'KetDiagnosa' => $hasil,
                'terapi' => htmlspecialchars($this->input->post('terapi')),
                'subjective' => htmlspecialchars($this->input->post('subjective')),
                'objective' => htmlspecialchars($this->input->post('objective')),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
            ];
            $updateDataTblPasien = [
                'status' => 'Selesai Pemeriksaan',
                'keluhan' => htmlspecialchars($this->input->post('keluhan')),
                'diagnosa' => 'Y',
                'resep' => 'Y',
                'suratSakit' => $suratSakit,
                'suratRujuk' => $suratRujuk,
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
                $update = $this->M_Clinic->update_data($where, 'tbl_pasien', $updateDataTblPasien);
                $insert_diag = $this->M_Clinic->TambahData('tbl_diagnosa', $insertDataTblDiagnosa);
                $insert_resep = $this->M_Clinic->TambahData('tbl_resep', $insertDataTblResep);
                if ($insert_diag == false || $update == false || $insert_resep == false) {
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
        $status = $this->M_Clinic->getStatus($trxId);
        $diagnosaStatus = $this->M_Clinic->getDiagnosaStatus($trxId);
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
                $update = $this->M_Clinic->update_data($where, $table, $data);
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
        $data = $this->M_Clinic->getDataByNik($id_share);

        echo json_encode($data);
    }

    function tombolSelesai($trxId)
    {
        $data['login'] = $this->login;
        $status = $this->M_Clinic->getStatus($trxId);
        $where = ['trxId' => $trxId];
        $table = 'tbl_pasien';
        $laporanPasien = $this->M_Clinic->combinedDataByTrx($trxId);

        if ($status == 'Selesai Pemeriksaan') {
            $data = [
                'status' => 'Selesai Pengobatan'
            ];
            foreach ($laporanPasien as $lpr) { //insert data ke tabel laporan
                $diagnosa = explode(' + ', $lpr->KetDiagnosa);
                $tgl = $lpr->tglRegis;
                $exp = explode('-', $tgl);
                $hari = end($exp);
                $dateString = $lpr->created_at;
                $jam = substr($dateString, 11, 2);
                $menit = substr($dateString, 14, 2);
                $waktu = $jam . ':' . $menit;
                $type = ($lpr->ketBerobat == 'Karyawan') ? 'CLIENT' : 'FAMILY';
                $increment = count($diagnosa);
                if ($increment > 1) {
                    for ($i = 0; $i < $increment; $i++) {

                        $dataPasien = [
                            'consulDate' => $hari,
                            'consulTime' => $waktu,
                            'trxId' => $lpr->trxId,
                            'idShare' => $lpr->id_share,
                            'namaPasien' => $lpr->nama,
                            'umur' => $lpr->umur,
                            'company' => 'PT. TIRTA INVESTAMA PLANT CITEUREUP',
                            'sex' => $lpr->Jk,
                            'type' => $type,
                            'typeDesc' => $lpr->ketBerobat,
                            'nationality' => 'INDONESIA',
                            'case' => $lpr->case,
                            'incidentType' => $lpr->incidentType,
                            'subjective' => $lpr->subjective,
                            'objective' => $lpr->objective,
                            'diagnosis' => $diagnosa[$i],
                            'obat' => $lpr->KeteranganObt,
                            'qty' => $lpr->quantity,
                            'tglRegis' => $lpr->tglRegis
                        ];

                        $insert = $this->M_Clinic->TambahData('tbl_laporan', $dataPasien);
                        if ($insert == false) {
                            $this->session->set_flashdata('message', "<script>Swal.fire(
                                    'Gagal',
                                    'Ada Eror Saat Mencoba Memasukan Data Ke Database',
                                    'error'
                                    )</script>");
                            header('Location: ' . base_url() . 'home/dashboardUser');
                        } else {
                            $this->M_Clinic->update_data($where, $table, $data);
                            $this->session->set_flashdata('message', "<script>Swal.fire(
                                    'Berhasil',
                                    'Pasien Ini Telah Selesai Pengobatan',
                                    'success'
                                    )</script>");
                            header('Location: ' . base_url() . 'home/dashboardUser');
                        }
                    }
                } else {
                    $dataPasien = [
                        'consulDate' => $hari,
                        'consulTime' => $waktu,
                        'trxId' => $lpr->trxId,
                        'idShare' => $lpr->id_share,
                        'namaPasien' => $lpr->nama,
                        'umur' => $lpr->umur,
                        'company' => 'PT. TIRTA INVESTAMA PLANT CITEUREUP',
                        'sex' => $lpr->Jk,
                        'type' => $type,
                        'typeDesc' => $lpr->ketBerobat,
                        'nationality' => 'INDONESIA',
                        'case' => $lpr->case,
                        'incidentType' => $lpr->incidentType,
                        'subjective' => $lpr->subjective,
                        'objective' => $lpr->objective,
                        'diagnosis' => $lpr->KetDiagnosa,
                        'obat' => $lpr->KeteranganObt,
                        'qty' => $lpr->quantity,
                    ];

                    $insert = $this->M_Clinic->TambahData('tbl_laporan', $dataPasien);
                    if ($insert == false) {
                        $this->session->set_flashdata('message', "<script>Swal.fire(
                                'Gagal',
                                'Ada Eror Saat Mencoba Memasukan Data Ke Database',
                                'error'
                                )</script>");
                        header('Location: ' . base_url() . 'home/dashboardUser');
                    } else {
                        $this->M_Clinic->update_data($where, $table, $data);
                        $this->session->set_flashdata('message', "<script>Swal.fire(
                                'Berhasil',
                                'Pasien Ini Telah Selesai Pengobatan',
                                'success'
                                )</script>");
                        header('Location: ' . base_url() . 'home/dashboardUser');
                    }
                }
            }
        } else if ($status == 'Proses') {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Pasien Ini Belum Selesai Pemeriksaan',
                'error'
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

    function dataDokter()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA DOKTER';
        $data['allDokter'] = $this->M_Clinic->getAllDokter();

        $this->load->view('template/header', $data);
        $this->load->view('home/user/dataDokter');
    }

    function inputDataDokter()
    {
        $this->inputUnique('NIK', 'NIK', 'tbm_dokter');
        $this->inputRequired('nama', 'Nama Dokter');
        $this->inputRequired('ijinPraktek', 'Nomor Surat Izin Praktek');

        if ($this->form_validation->run() == false) {
            $data['login'] = $this->login;
            $data['title'] = 'DATA DOKTER';
            $data['allDokter'] = $this->M_Clinic->getAllDokter();
            $this->load->view('template/header', $data);
            $this->load->view('home/user/dataDokter');
        } else {
            $dataInput = [
                'NIK' => htmlspecialchars($this->input->post('NIK', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'ijinPraktek' => htmlspecialchars($this->input->post('ijinPraktek', true)),
                'created_by' => htmlspecialchars($this->input->post('created_by', true))
            ];

            $insert = $this->M_Clinic->TambahData('tbm_dokter', $dataInput);
            if ($insert == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Dokter Berhasil Ditambahkan',
                    'success'
                  )</script>");
                header('Location: ' . base_url() . 'home/dataDokter');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Dokter Gagal Ditambahkan',
                    'error'
                  )</script>");
                header('Location: ' . base_url() . 'home/dataDokter');
            }
        }
    }

    function updateDataDokter($id)
    {
        $this->inputRequired('NIK', 'Nomor Induk Kependudukan');
        $this->inputRequired('nama', 'Nama Dokter');
        $this->inputRequired('ijinPraktek', 'Nomor Surat Izin Praktek');

        if ($this->form_validation->run() == false) {
            $data['login'] = $this->login;
            $data['title'] = 'DATA DOKTER';
            $data['allDokter'] = $this->M_Clinic->getAllDokter();
            $this->load->view('template/header', $data);
            $this->load->view('home/user/dataDokter');
        } else {
            $dataInput = [
                'NIK' => htmlspecialchars($this->input->post('NIK', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'ijinPraktek' => htmlspecialchars($this->input->post('ijinPraktek', true)),
                'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                'created_at' => htmlspecialchars($this->input->post('created_at', true)),
            ];
            $where = ['id' => $id];
            $update = $this->M_Clinic->update_data($where, 'tbm_dokter', $dataInput);
            if ($update == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Dokter Berhasil Di Ubah',
                    'success'
                  )</script>");
                header('Location: ' . base_url() . 'home/dataDokter');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Dokter Gagal Di Ubah',
                    'error'
                  )</script>");
                header('Location: ' . base_url() . 'home/dataDokter');
            }
        }
    }

    function deleteDokter($idDokter)
    {
        $where = array('id' => $idDokter);
        $this->M_Clinic->delete_data($where, 'tbm_dokter');
        $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Data Berhasil Di Hapus',
            'success'
          )</script>");
        header('Location: ' . base_url() . 'home/dataDokter');
    }

    function detailDataKaryawan($idShare)
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA KARYAWAN';
        $data['idShare'] = $idShare;
        $data['karyawan'] = $this->M_Clinic->getDataById('tbm_karyawan', 'id_share', $idShare);
        $data['rekamMedis'] = $this->M_Clinic->getDataById('tbl_pasien', 'id_share', $idShare);
        $data['fotoKaryawan'] = $this->M_Clinic->getFotoKaryawan($idShare);
        $data['namaKaryawan'] = $this->M_Clinic->getDataById('tbm_karyawan', 'namaKaryawan', $idShare);
        $data['hasilLab'] = $this->M_Clinic->getDataById('tbl_hasil_lab', 'idShare', $idShare);

        $this->load->view('template/header', $data);
        $this->load->view('home/karyawan/detailDataKaryawan', $data);
    }
    //End index Petugas

    //Start Data Pasien
    public function dataPasien()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA PASIEN';
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['queryPasienTbl'] = $this->M_Clinic->getPasienTbl();
        $this->load->view('template/header', $data);
        $this->load->view('home/pasien/dataPasien');
    }

    function dataBerobat($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA KUNJUNGAN';
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['dokterNama'] = $this->M_Clinic->getAllDokter();
        $data['queryPasienTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['queryDiagnosaTrx'] = $this->M_Clinic->getDiagnosaByTrx($trxId);
        $data['resepByTrx'] = $this->M_Clinic->getResepByTrx($trxId);
        $data['suratSakit'] = $this->M_Clinic->getDataSuratSakit($trxId);
        $data['suratRujuk'] = $this->M_Clinic->getDataSuratRujuk($trxId);
        $this->load->view('template/header', $data);
        $this->load->view('home/pasien/dataBerobat');
    }

    function dataDiagnosaByTrx($trxId)
    {
        $data['login'] = $this->login;
        $data['pasienById'] = $this->M_Clinic->getDiagnosaByTrx($trxId);
    }

    private function generateUniqueTrxId($initialTrxId): string
    {
        $trxId = $initialTrxId;
        $counter = 1; // Counter untuk inkremen

        // Cek apakah trx_id sudah ada dalam tabel
        while ($this->M_Clinic->cekTrxIdExists($trxId)) {
            $counter++; // Tambahkan inkremen
            $trxId = $initialTrxId . '-' . $counter; // Generate trx_id baru
        }

        return $trxId;
    }

    function inputDataBerobatLuar()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Berobat Luar';
        $data['queryAllDiagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $tglAwal = htmlspecialchars($this->input->post('tglAwalSurDok', true));
        $tglAkhir = htmlspecialchars($this->input->post('tglAkhirSurDok', true));
        $tgl = date("Ymd-His");
        $idShare = htmlspecialchars($this->input->post('idShare', true));
        $trxId = $tgl . "-" . $idShare;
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
            $inputDiagnosa = array_column(json_decode($this->input->post('diagnosa')), 'value');
            $pemisah = "-";
            $diagnosa = [];
            $hasil = "";
            foreach ($inputDiagnosa as $inputString) {
                $parts = explode($pemisah, $inputString); // $parts berisi nama diagnosa
                if (count($parts) === 2) {
                    $result = $parts[1];  // Bagian setelah tanda "-"
                    $diagnosa[] = $result;
                } else {
                    $diagnosa[] = $inputString;
                }
                $hasil = implode(' + ', $diagnosa);
            }
            $inputBerobatLuar = [
                'trxId' => $trxId,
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
                'obat' => htmlspecialchars(implode(' + ', array_column(json_decode($this->input->post('obat')), 'value'))),
                'keterangan' => htmlspecialchars($this->input->post('keterangan', true)),
                'diagnosa' => $hasil,
                'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                'created_at' => htmlspecialchars($this->input->post('created_at', true)),
            ];

            $insert = $this->M_Clinic->TambahData('tbl_berobat_luar', $inputBerobatLuar);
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

    function updateDataBerobatLuar($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'EDIT DATA BEROBAT LUAR';
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['berobatLuar'] = $this->M_Clinic->getDataById('tbl_berobat_luar', 'trxId', $trxId);

        $tglAwal = htmlspecialchars($this->input->post('tglAwal', true));
        $tglAkhir = htmlspecialchars($this->input->post('tglAkhir', true));

        // hitung jumlah hari untuk surat sakit start
        $date_start = new DateTime($tglAwal);
        $date_end = new DateTime($tglAkhir);
        $selisih = $date_start->diff($date_end);
        $jumlah_hari = $selisih->days + 1;
        // hitung jumlah hari untuk surat sakit end

        $this->inputRequired('idShare', 'ID SHARE');
        $this->inputRequired('diagnosa', 'Diagnosa');
        $this->inputRequired('lokBerobat', 'Tempat Berobat');
        $this->inputRequired('dokNama', 'Nama Dokter');
        $this->inputRequired('tglPengobatan', 'Tanggal Berobat');
        $this->inputRequired('tglAwal', 'Tanggal Awal');
        $this->inputRequired('tglAkhir', 'Tanggal Akhir');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/laporan/editLaporanLuar');
        } else {
            $inputDiagnosa = array_column(json_decode($this->input->post('diagnosa')), 'value');
            $pemisah = "-";
            $diagnosa = [];
            $hasil = "";
            foreach ($inputDiagnosa as $inputString) {
                $parts = explode($pemisah, $inputString); // $parts berisi nama diagnosa
                if (count($parts) === 2) {
                    $result = $parts[1];  // Bagian setelah tanda "-"
                    $diagnosa[] = $result;
                } else {
                    $diagnosa[] = $inputString;
                }
                $hasil = implode(' + ', $diagnosa);
            }
            $updateData = [
                'idShare' => htmlspecialchars($this->input->post('idShare', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi')),
                'tglPengobatan' => htmlspecialchars($this->input->post('tglPengobatan', true)),
                'tglAwalSurDok' => $tglAwal,
                'tglAkhirSurDok' => $tglAkhir,
                'jumlahHari' => $jumlah_hari,
                'tglTerimaForm' => htmlspecialchars($this->input->post('tglTerima', true)),
                'namaTempat' => htmlspecialchars($this->input->post('lokBerobat', true)),
                'namaDokter' => htmlspecialchars($this->input->post('dokNama', true)),
                'diagnosa' => $hasil,
                'obat' => htmlspecialchars(implode(' + ', array_column(json_decode($this->input->post('therapi')), 'value'))),
                'keterangan' => htmlspecialchars($this->input->post('keterangan', true)),
                'update_at' => htmlspecialchars($this->input->post('update_at', true)),
                'update_by' => htmlspecialchars($this->input->post('update_by', true)),
            ];
            $where = ['trxId' => $trxId];
            $update = $this->M_Clinic->update_data($where, 'tbl_berobat_luar', $updateData);
            if ($update == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Pengobatan Luar Berhasil Disimpan',
                    'success'
                  )</script>");
                header('Location: ' . base_url() . 'home/laporanBerobatLuar');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Pengobatan Luar Gagal Diubah',
                    'error'
                  )</script>");
                header('Location: ' . base_url() . 'home/laporanBerobatLuar');
            }
        }
    }

    function InputDataPasien()
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Input Data Pasien';
        $data['NamaDokter'] = $this->M_Clinic->getAllDokter();
        $tglRegis = htmlspecialchars($this->input->post('tglRegis', true));
        $idShare = htmlspecialchars($this->input->post('id_share', true));

        $jumlahPengobatan = $this->M_Clinic->countJumlahPengobatan($tglRegis, $idShare);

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
        $this->inputRequired('dokNama', 'Dokter Yang Bertugas');

        if ($this->form_validation->run() == false) {
            $data['queryPasienTbl'] = $this->M_Clinic->getPasienTbl();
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
            $imbuhan = "";
            switch ($jumlahPengobatan) {
                case 0:
                    $imbuhan = 'ST';
                    break;
                case 1:
                    $imbuhan = 'ND';
                    break;
                case 2:
                    $imbuhan = 'RD';
                    break;
                case 3:
                    $imbuhan = 'TH';
                    break;
                default:
                    $imbuhan = 'TH';
                    break;
            }
            $jumlahPengobatan += 1;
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
                'medicOfficer' => html_entity_decode($this->input->post('medicOfficer', true)),
                'dokNama' => html_entity_decode($this->input->post('dokNama', true)),
                'case' => $jumlahPengobatan . $imbuhan,


            ];
            $insertUmur = ['umur' => htmlspecialchars($this->input->post('umur', true))];
            $where = ['id_share' => htmlspecialchars($this->input->post('id_share', true))];
            $table = 'tbl_pasien';
            $insertUmur = $this->M_Clinic->update_data($where, 'tbm_karyawan', $insertUmur);
            $insert = $this->M_Clinic->TambahData($table, $data);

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

    function editDataPasien($id)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Edit Data Pasien';
        $table = "tbl_pasien";
        $column_name = "idPasien";
        $where = $this->uri->segment(3);
        $data['pasienById'] = $this->M_Clinic->getDataById($table, $column_name, $where);
        $this->load->view('template/header', $data);
        $this->load->view('home/pasien/editPasien');
    }

    function updateDataPasien($id)
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Edit Data Pasien';
        $table = "tbl_pasien";
        $column_name = "idPasien";
        $where = $this->uri->segment(3);
        $data['where'] = $where;
        $data['pasienById'] = $this->M_Clinic->getDataById($table, $column_name, $where);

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
            $this->editDataPasien($id);
            return;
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
            $update = $this->M_Clinic->update_data($where, $table, $data);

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
        $this->M_Clinic->delete_data($where, 'tbl_pasien');
        $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Data Berhasil Di Hapus',
            'success'
          )</script>");
        header('Location: ' . base_url() . 'home/dashboardUser');
    }

    function deleteBerobatLuar($id)
    {
        $where = array('id' => $id);
        $delete = $this->M_Clinic->delete_data($where, 'tbl_berobat_luar');
        if ($delete = true) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Data Berhasil Di Hapus',
                'success'
              )</script>");
            header('Location: ' . base_url() . 'home/dashboardUser');
        } else {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Data Gagal Di Hapus',
                'error'
              )</script>");
            header('Location: ' . base_url() . 'home/dashboardUser');
        }
        redirect('home/laporanBerobatLuar');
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
            $data['tbl_user'] = $this->M_Clinic->getDataUser();
            $this->load->view('template/header', $data);
            $this->load->view('home/user/dataUser', $data);
        } else {

            $data = [
                'plant_id' => htmlspecialchars($this->input->post('plant_id', true)),
                'idShare' => htmlspecialchars($this->input->post('idShare', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'username' => htmlspecialchars($this->input->post('username', true)),
                'password' => htmlspecialchars($this->input->post('password', true)),
                'posisi' => htmlspecialchars($this->input->post('posisi', true)),
                'is_active' => htmlspecialchars($this->input->post('is_active', true)),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),

            ];

            $this->db->insert('tbl_user', $data);
            $this->session->set_flashdata('message', "<script>Swal.fire(
				'Berhasil',
				'Data Berhasil Ditambahkan',
				'success'
			  )</script>");
            header('Location: ' . base_url() . '/home/dataUser/');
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
                $this->session->set_flashdata('message', "<script>Swal.fire(
					'Gagal',
					'Username atau ID SHARE Sudah Digunakan!',
					'error'
				  )</script>");
                header('Location: ' . base_url() . 'home/dataUserEdit/' . $this->input->post('nikLama'));
            } else {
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
        $this->M_Clinic->delete_data($where, 'tbl_user');
        $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Data Berhasil Di Hapus',
            'success'
          )</script>");
        header('Location: ' . base_url() . 'home/dataUser/');
    }

    public function dataUserEdit($idShare)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Ubah Data User';
        $data['getDataUserById'] = $this->M_Clinic->getDataById('tbl_user', 'idShare', $idShare);
        $this->load->view('home/user/dataUserEdit', $data);
    }
    // End Data Petugas

    // Start Data Karyawan
    public function dataUsermpp()
    {

        $data['login'] = $this->login;
        $data['title'] = 'Data Karyawan';
        $table = 'tbm_karyawan';
        $data['queryAllKaryawan'] = $this->M_Clinic->getKaryawanTbm();
        $data['total_karyawan'] = $this->M_Clinic->countTotalData($table);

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
        $config['max_size'] = 5120; // Maksimal ukuran file (dalam KB)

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
                $this->M_Clinic->TambahData($table, $data);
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
        $data['getDataUserById'] = $this->M_Clinic->getDataById('tbm_karyawan', 'id_share', $id_share);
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
        $oldFoto = $this->M_Clinic->getFotoKaryawan($id_share);

        if ($this->form_validation->run() == false) {
            header('Location: ' . base_url() . 'home/dataUserEditmpp/' . $id_share);
        } else {
            if ($_FILES['fotoKaryawan']['name']) {
                $ext = pathinfo($_FILES['fotoKaryawan']['name'], PATHINFO_EXTENSION);
                if ($oldFoto !== 'foto-karyawan-default.png') {
                    $config['upload_path'] = './foto-karyawan/';
                    $config['overwrite'] = true;
                    $config['allowed_types'] = 'jpg|jpeg|png';
                    $config['max_size'] = 5120;
                    $config['file_name'] = 'foto_' . $id_share . '_' . $hariIni . '.' . $ext;
                    $config['width'] = 800; // Sesuaikan lebar yang Anda inginkan
                    $config['height'] = 800; // Sesuaikan tinggi yang Anda inginkan
                } else {
                    $config['upload_path'] = './foto-karyawan/';
                    $config['overwrite'] = false;
                    $config['allowed_types'] = 'jpg|jpeg|png';
                    $config['max_size'] = 5120;
                    $config['file_name'] = 'foto_' . $id_share . '_' . $hariIni . '.' . $ext;
                }

                $this->upload->initialize($config);
                $this->load->library('image_lib');

                if ($this->upload->do_upload('fotoKaryawan')) {

                    $resize_config['image_library'] = 'gd2';
                    $resize_config['source_image'] = './foto-karyawan/' . $config['file_name'];
                    $resize_config['create_thumb'] = false;
                    $resize_config['overwrite'] = true;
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
                    $this->M_Clinic->update_data($where, 'tbm_karyawan', $data);
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                        'Berhasil',
                        'Data Berhasil Di Tambahkan',
                        'success'
                        )</script>");
                    header('Location: ' . base_url() . 'home/dataUsermpp');
                } else {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                        'Gagal',
                        'Data Gagal Di Tambahkan Karena {$error}',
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
        $this->M_Clinic->delete_data($where, 'tbm_karyawan');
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
        $data['allObat'] = $this->M_Clinic->getObatTbm();
        $nama = $this->input->post('NamaObt');
        $data['obatByNama'] = $this->M_Clinic->getObatNama($nama);
        $this->load->view('template/header', $data);
        $this->load->view('home/obat/dataObat', $data);
    }

    function editObat()
    {
        $data['login'] = $this->login;
        $data['title'] = 'EDIT DATA OBAT';
        $table = "tbm_obat";
        $column_name = "IdObt";
        $where = $this->uri->segment(3);
        $data['obatById'] = $this->M_Clinic->getDataById($table, $column_name, $where);

        $this->inputUnique('NamaObt', 'Nama Obat', 'tbm_obat');
        $this->inputRequired('NamaObt', 'Nama Obat');
        $this->inputRequired('JenisObt', 'Jenis Obat');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/obat/editObat', $data);
        } else {
            $update_data = [
                'NamaObt' => htmlspecialchars($this->input->post('NamaObt', true)),
                'JenisObt' => htmlspecialchars($this->input->post('JenisObt', true)),
                'KeteranganObt' => htmlspecialchars($this->input->post('KeteranganObt', true)),
                'created_at' => htmlspecialchars($this->input->post('created_at', true)),
                'created_by' => htmlspecialchars($this->login->nama),
            ];
            $where = ['IdObt' => $this->input->post('IdObt')];
            $table = 'tbm_obat';
            $update = $this->M_Clinic->update_data($where, $table, $update_data);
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
        $data['allObat'] = $this->M_Clinic->getObatTbm();

        $this->inputRequired('NamaObt', 'Nama Obat');
        $this->inputRequired('JenisObt', 'Jenis Obat');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/obat/inputObat', $data);
        } else {
            $insert_data = [
                'NamaObt' => htmlspecialchars($this->input->post('NamaObt', true)),
                'JenisObt' => htmlspecialchars($this->input->post('JenisObt', true)),
                'KeteranganObt' => htmlspecialchars($this->input->post('KeteranganObt', true)),
                'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                'created_at' => date("Y-m-d H:i:s"),
            ];
            $table = 'tbm_obat';
            $insert = $this->M_Clinic->TambahData($table, $insert_data);
            if ($insert == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Data Obat Berhasil Di Simpan',
                'success'
                )</script>");
                header('Location: ' . base_url() . 'home/dataObat');
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Obat Gagal Di Simpan',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/dataObat');
            }
        }
    }

    function tambahDataObatRacikan($trxId) //untuk menangani input racikan obat di halaman input diagnosa
    {
        $this->db->db_debug = false;
        $data['login'] = $this->login;
        $data['title'] = 'Input Diagnosa';
        $data['obat'] = $this->M_Clinic->getObatTbm();
        $data['queryPasienTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $data['NamaDokter'] = $this->M_Clinic->getAllDokter();
        $data['suratSakit'] = $this->M_Clinic->cekSuratSakit($trxId);
        $data['suratRujuk'] = $this->M_Clinic->cekSuratRujuk($trxId);
        $data['dataObat'] = $this->M_Clinic->getObatTbm();

        $this->inputRequired('NamaObt', 'Nama Obat');
        $this->inputRequired('JenisObt', 'Jenis Obat');
        $this->inputRequired('KeteranganObt', 'Keterangan Campuran Obat');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/dokter/inputDiagnosa');
        } else {
            $insert_data = [
                'NamaObt' => htmlspecialchars($this->input->post('NamaObt', true)),
                'JenisObt' => htmlspecialchars($this->input->post('JenisObt', true)),
                'KeteranganObt' => implode(' + ', array_column(json_decode($this->input->post('KeteranganObt')), 'value')),
                'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                'created_at' => date("Y-m-d H:i:s"),
            ];
            $table = 'tbm_obat';
            $insert = $this->M_Clinic->TambahData($table, $insert_data);
            if ($insert == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Data Racikan Obat Berhasil Di Simpan',
                'success'
                )</script>");
                // header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Racikan Obat Gagal Di Simpan',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/inputDiagnosa/' . $trxId);
            }
        }
    }

    function deleteDataObat($IdObt)
    {
        $where = array('IdObt' => $IdObt);
        $this->M_Clinic->delete_data($where, 'tbm_obat');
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
        $data['kategori'] = $this->M_Clinic->getKategoriDiagnosa();
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();
        $this->load->view('template/header', $data);
        $this->load->view('home/diagnosa/dataDiagnosa', $data);
    }

    function inputDataDiagnosa()
    {
        $data['login'] = $this->login;

        $this->inputRequired('KetDiagnosa', 'Keterangan Diagnosa');
        $this->inputRequired('kategori', 'Kategori Diagnosa');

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
                'kategori' => htmlspecialchars($this->input->post('kategori')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
                'created_by' => htmlspecialchars($this->input->post('created_by')),

            ];

            $insertData = $this->M_Clinic->TambahData('tbm_diagnosa', $data);
            if ($insertData == true) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Diagnosa Berhasil Di Tambahkan',
                    'success'
                    )</script>");
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Gagal Di Tambahkan',
                    'error'
                    )</script>");
            }
            redirect('home/dataDiagnosa');
        }
    }

    function updateDataDiagnosa($IdDiagnosa)
    {
        $data['login'] = $this->login;
        $data['title'] = 'EDIT DATA DIAGNOSA';
        $data['kategori'] = $this->M_Clinic->getKategoriDiagnosa();
        $data['diagnosa'] = $this->M_Clinic->getDataById('tbm_diagnosa', 'IdDiagnosa', $IdDiagnosa);

        $this->inputRequired('KetDiagnosa', 'Kode & Nama Diagnosa');
        $this->inputRequired('kategori', 'Kategori');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('home/diagnosa/editDiagnosa');
            return;
        } else {
            $update_data = [
                'KetDiagnosa' => htmlspecialchars($this->input->post('KetDiagnosa')),
                'kategori' => htmlspecialchars($this->input->post('kategori')),
                'created_at' => htmlspecialchars($this->input->post('created_at')),
                'created_by' => htmlspecialchars($this->input->post('created_by')),
            ];

            $where = ['IdDiagnosa' => htmlspecialchars($this->input->post('idDiagnosa'))];
            $updateData = $this->M_Clinic->update_data($where, 'tbm_diagnosa', $update_data);
            if ($updateData == false) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Data Gagal Di Simpan ',
                    'error'
                    )</script>");
            } else {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Data Diagnosa Berhasil Di Simpan',
                    'success'
                    )</script>");
            }
            $this->dataDiagnosa();
            return;
        }
    }

    function deleteDataDiagnosa($IdDiagnosa)
    {
        $where = array('IdDiagnosa' => $IdDiagnosa);
        $this->M_Clinic->delete_data($where, 'tbm_diagnosa');
        $this->session->set_flashdata('message', "<script>Swal.fire(
            'Berhasil',
            'Data Diagnosa Berhasil Di Hapus',
            'success'
            )</script>");
        header('Location: ' . base_url() . 'home/dataDiagnosa');
    }
    // End Diagnosa

    // START Laporan

    function laporanBerobatLuar()
    {
        $data['login'] = $this->login;
        $data['title'] = 'DATA BEROBAT LUAR';
        $data['berobatLuar'] = $this->M_Clinic->getAllLaporanLuar();
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa();

        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/dataLaporanBerobatLuar');
    }

    function dataLaporan()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Laporan Pasien';
        $tanggal_start = $this->input->post('tanggal_start');
        $tanggal_end = $this->input->post('tanggal_end');
        $data['laporanPasien'] = $this->M_Clinic->combinedDataLaporan();
        $data['tglAwal'] = $tanggal_start;
        $data['tglAkhir'] = $tanggal_end;

        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/dataLaporan');
    }

    public function getTopDiagnosa()
    {
        $selectedMonth = $this->input->post('selectedMonth');
        $dataTopDiagnosa = $this->M_Clinic->getTopDiagnosa($selectedMonth);

        echo json_encode($dataTopDiagnosa);
    }

    function rekamMedis($id_share)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Rekam Medis - ' . $id_share;
        $data['rekamMedis'] = $this->M_Clinic->getDataById('tbl_pasien', 'id_share', $id_share);

        $from_input_diagnosa = $this->uri->segment(4);
        if ($from_input_diagnosa == 'from_input_diagnosa') {
            $data['backToInputPasien'] = $this->M_Clinic->getTrxInputPasien($id_share);
        } else {
            $data['backToInputPasien'] = "";
        }

        $this->load->view('template/header', $data);
        $this->load->view('home/laporan/rekamMedis');
    }

    function laporanByTrx($trxId)
    {
        $data['login'] = $this->login;
        $data['title'] = 'Rekam Medis - ' . $trxId;
        $data['pasienByTrx'] = $this->M_Clinic->getPasienTrx($trxId);
        $data['diagnosaByTrx'] = $this->M_Clinic->getDiagnosaByTrx($trxId);
        $data['resepByTrx'] = $this->M_Clinic->getResepByTrx($trxId);
        $data['id_share'] = $this->M_Clinic->getIdByTrx($trxId);
        $data['suratSakit'] = $this->M_Clinic->getDataById('tbl_surat_sakit', 'trxId', $trxId);
        $data['suratRujuk'] = $this->M_Clinic->getDataById('tbl_surat_rujuk', 'trxId', $trxId);
        $id_share = $this->M_Clinic->getPasienTrx($trxId);
        foreach ($id_share as $id) {
            $id_foto = $id->id_share;
        }
        $data['fotoKaryawan'] = $this->M_Clinic->getFotoKaryawan($id_foto);


        foreach ($data['resepByTrx'] as $resep) {
            $data['namaObat'] = explode(', ', $resep->KeteranganObt);
            $data['satuanObat'] = explode(', ', $resep->aturan);
            $data['jumlahObat'] = explode(', ', $resep->quantity);
        }
        $id = $this->M_Clinic->getIdByTrx($trxId);
        $laporanPasien = $this->M_Clinic->combinedDataById($id);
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
    // END Laporan

    // Generate File Start
    function generateExcel()
    {
        $data['login'] = $this->login;
        $data['title'] = 'Data Laporan Pasien';
        $tglAwal = $this->input->post('tanggal_start');
        $tglAkhir = $this->input->post('tanggal_end');
        $dataLaporan = $this->M_Clinic->combinedDataLaporanExcel($tglAwal, $tglAkhir);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($dataLaporan)) {
                $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Data Tidak Ditemukan',
                    'Tidak Ada Data Laporan Pada Tanggal " . $tglAwal . " Sampai " . $tglAkhir . "',
                    'error'
                    )</script>");
                header('Location: ' . base_url() . 'home/dataLaporan');
            } else {
                $this->exportExcel($dataLaporan);
            }
        }
    }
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
            $activeWorksheet->setCellValue('E2', 'Periode : ' . $bulan1);
        } else {
            $activeWorksheet->setCellValue('E2', 'Periode : ' . $bulan1 . '-' . $bulan2);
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
            $gulaDarah = $data->gulaDrh;
            $ketPasien = 'TD : ' . $tensi . ' SB : ' . $suhu . ' C' . ' GDS : ' . $gulaDarah;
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
            $activeWorksheet->setCellValue('N' . $rowData, $data->subjective);
            $activeWorksheet->setCellValue('O' . $rowData, $data->objective);
            $activeWorksheet->setCellValue('P' . $rowData, $data->KetDiagnosa);
            $activeWorksheet->setCellValue('AA' . $rowData, $data->therapyClassification);
            $activeWorksheet->setCellValue('AB' . $rowData, $data->fitnessType);
            $activeWorksheet->setCellValue('AC' . $rowData, strtoupper($data->medicOfficer));

            $namaObat = explode(', ', $data->KeteranganObt);
            $qty = explode(', ', $data->quantity);
            // $activeWorksheet->setCellValue('R' . $rowData, $qty); // HAPUS BARIS INI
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

    public function exportBerobatLuar()
    {
        // Load model atau ambil data dari database sesuai kebutuhan
        $tglAwal = htmlspecialchars($this->input->post('tanggal_start'), true);
        $tglAkhir = htmlspecialchars($this->input->post('tanggal_end'), true);
        $data = $this->M_Clinic->getLaporanBerobatLuar($tglAwal, $tglAkhir);
        if (empty($data)) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Data Tidak Ditemukan',
                    'Tidak Ada Data Laporan Pada Tanggal " . $tglAwal . " Sampai " . $tglAkhir . "',
                    'error'
                    )</script>");
            header('Location: ' . base_url() . 'home/laporanBerobatLuar');
        }

        $columnWidths = [
            'A' => 6,
            'B' => 24,
            'C' => 19,
            'D' => 13,
            'E' => 14,
            'F' => 24,
            'G' => 24,
            'H' => 20,
            'I' => 40,
            'J' => 17,
            'K' => 17,
            'L' => 14,
            'M' => 25,
            'N' => 15,
            'O' => 15,
            'P' => 15,
            'Q' => 15,
            'R' => 15,
        ];
        $tableHead = [
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'color' => ['rgb' => 'EC8F5E'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THICK,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];
        $tableBody = [
            'font' => [
                'color' => ['rgb' => '000000'],
                'size' => 10,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        // Load library PhpSpreadsheet
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Laporan Data Berobat Luar');

        foreach ($columnWidths as $column => $width) {
            $spreadsheet->getActiveSheet()->getColumnDimension($column)->setWidth($width);
        }
        // Set nama sheet
        $spreadsheet->getActiveSheet()->setTitle('Nama_Bulan');

        // Set header kolom
        $spreadsheet->getActiveSheet()->setCellValue('A4', 'NO');
        $spreadsheet->getActiveSheet()->setCellValue('B4', 'TANGGAL TERIMA FORM');
        $spreadsheet->getActiveSheet()->setCellValue('C4', 'NAMA');
        $spreadsheet->getActiveSheet()->setCellValue('D4', 'ID SHARE');
        $spreadsheet->getActiveSheet()->setCellValue('E4', 'DEPARTMENT');
        $spreadsheet->getActiveSheet()->setCellValue('F4', 'TANGGAL PENGOBATAN');
        $spreadsheet->getActiveSheet()->setCellValue('G4', 'NAMA TEMPAT');
        $spreadsheet->getActiveSheet()->setCellValue('H4', 'NAMA DOKTER');
        $spreadsheet->getActiveSheet()->setCellValue('I4', 'Diagnosa');
        $spreadsheet->getActiveSheet()->setCellValue('J4', 'KETERANGAN SURAT SAKIT');
        $spreadsheet->getActiveSheet()->setCellValue('J5', 'TANGGAL AWAL');
        $spreadsheet->getActiveSheet()->setCellValue('K5', 'TANGGAL AKHIR');
        $spreadsheet->getActiveSheet()->setCellValue('L4', 'JUMLAH IJIN');
        $spreadsheet->getActiveSheet()->setCellValue('M4', 'KETERANGAN');
        $spreadsheet->getActiveSheet()->setCellValue('N4', 'THERAPY 1');
        $spreadsheet->getActiveSheet()->setCellValue('O4', 'THERAPY 2');
        $spreadsheet->getActiveSheet()->setCellValue('P4', 'THERAPY 3');
        $spreadsheet->getActiveSheet()->setCellValue('Q4', 'THERAPY 4');
        $spreadsheet->getActiveSheet()->setCellValue('R4', 'THERAPY 5');
        // style Header tabel
        $spreadsheet->getActiveSheet()->getStyle('A5:R5')->applyFromArray($tableHead);
        $spreadsheet->getActiveSheet()->getStyle('A4:R4')->applyFromArray($tableHead);

        $spreadsheet->getActiveSheet()->mergeCells("A1:E1");
        $spreadsheet->getActiveSheet()->mergeCells("A4:A5");
        $spreadsheet->getActiveSheet()->mergeCells("B4:B5");
        $spreadsheet->getActiveSheet()->mergeCells("C4:C5");
        $spreadsheet->getActiveSheet()->mergeCells("D4:D5");
        $spreadsheet->getActiveSheet()->mergeCells("E4:E5");
        $spreadsheet->getActiveSheet()->mergeCells("F4:F5");
        $spreadsheet->getActiveSheet()->mergeCells("G4:G5");
        $spreadsheet->getActiveSheet()->mergeCells("H4:H5");
        $spreadsheet->getActiveSheet()->mergeCells("I4:I5");
        $spreadsheet->getActiveSheet()->mergeCells("L4:L5");
        $spreadsheet->getActiveSheet()->mergeCells("M4:M5");
        $spreadsheet->getActiveSheet()->mergeCells("N4:N5");
        $spreadsheet->getActiveSheet()->mergeCells("O4:O5");
        $spreadsheet->getActiveSheet()->mergeCells("P4:P5");
        $spreadsheet->getActiveSheet()->mergeCells("Q4:Q5");
        $spreadsheet->getActiveSheet()->mergeCells("R4:R5");

        $spreadsheet->getActiveSheet()->mergeCells("J4:K4");

        // Isi data
        $row = 6;
        $no = 1;
        foreach ($data as $item) {
            $spreadsheet->getActiveSheet()->setCellValue('A' . $row, $no++);
            $spreadsheet->getActiveSheet()->setCellValue('B' . $row, $item->tglTerimaForm);
            $spreadsheet->getActiveSheet()->setCellValue('C' . $row, $item->nama);
            $spreadsheet->getActiveSheet()->setCellValue('D' . $row, $item->idShare);
            $spreadsheet->getActiveSheet()->setCellValue('E' . $row, $item->posisi);
            $spreadsheet->getActiveSheet()->setCellValue('F' . $row, $item->tglPengobatan);
            $spreadsheet->getActiveSheet()->setCellValue('G' . $row, $item->namaTempat);
            $spreadsheet->getActiveSheet()->setCellValue('H' . $row, $item->namaDokter);
            $spreadsheet->getActiveSheet()->setCellValue('I' . $row, $item->diagnosa);
            $spreadsheet->getActiveSheet()->setCellValue('J' . $row, $item->tglAwalSurDok);
            $spreadsheet->getActiveSheet()->setCellValue('K' . $row, $item->tglAkhirSurDok);
            $spreadsheet->getActiveSheet()->setCellValue('L' . $row, $item->jumlahHari);
            $spreadsheet->getActiveSheet()->setCellValue('M' . $row, $item->keterangan);

            $medicine = explode(' + ', $item->obat);
            $medicineColumns = ['N', 'O', 'P', 'Q', 'R'];
            for ($i = 0; $i < count($medicine) && $i < count($medicineColumns); $i++) {
                $spreadsheet->getActiveSheet()->setCellValue($medicineColumns[$i] . $row, $medicine[$i]);
            }

            $row++;
        }

        // Set format Excel
        $spreadsheet->getActiveSheet()->getStyle('A4:R4')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('A6:R' . ($row - 1))->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle('A6:R' . ($row - 1))->applyFromArray($tableBody);


        ob_end_clean();
        // Simpan sebagai file Excel
        $writer = new Xlsx($spreadsheet);
        $filename = 'Data-Laporan-Berobat-Luar_' . $tglAwal . '_' . $tglAkhir . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        $writer->save('php://output');
    }

    function cetakTopDiagnosa()
    {
        $selectedMonth = $this->input->post('topDiagnosa');
        $namaBulan = date("F", strtotime($selectedMonth));
        $topDiagnosa = $this->M_Clinic->getTopDiagnosa($selectedMonth);
        if (empty($topDiagnosa)) {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Data Tidak Ditemukan',
                    'Tidak Ada Data Diagnosa Pada Bulan " . $namaBulan . "',
                    'error'
                    )</script>");
            header('Location: ' . base_url() . 'home/dataLaporan');
        }
        //style header dan body
        $tableHead = [
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'color' => ['rgb' => 'EC8F5E'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $tableBody = [
            'font' => [
                'color' => ['rgb' => '000000'],
                'size' => 10,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $spreadsheet = new Spreadsheet();

        // Set nama sheet
        $spreadsheet->getActiveSheet()->setTitle("$namaBulan");
        // title
        $spreadsheet->getActiveSheet()->setCellValue('A1', 'TOP 10 DIAGNOSA ' . $namaBulan);
        $spreadsheet->getActiveSheet()->setCellValue('A4', 'NO');
        $spreadsheet->getActiveSheet()->setCellValue('B4', 'NAMA DIAGNOSA');
        $spreadsheet->getActiveSheet()->setCellValue('C4', 'JUMLAH');
        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->applyFromArray($tableHead);
        $spreadsheet->getActiveSheet()->mergeCells("A1:E1");
        $spreadsheet->getActiveSheet()->getStyle('A4:C4')->applyFromArray($tableHead);

        $row = 5;
        $no = 1;
        foreach ($topDiagnosa as $item) {
            $spreadsheet->getActiveSheet()->setCellValue('A' . $row, $no++);
            $spreadsheet->getActiveSheet()->setCellValue('B' . $row, $item->diagnosis);
            $spreadsheet->getActiveSheet()->setCellValue('C' . $row, $item->total);


            $row++;
        }
        $spreadsheet->getActiveSheet()->getStyle('A5:C' . ($row - 1))->applyFromArray($tableBody);
        foreach (range('A', 'C') as $col) {
            $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        }
        ob_end_clean();
        // Simpan sebagai file Excel
        $writer = new Xlsx($spreadsheet);
        $filename = 'Data-Top-Diagnosa-' . $namaBulan . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        $writer->save('php://output');
    }
    // Generate File End

    //View Antrian Start
    public function dashboardAntrian()
    {
        $data['login'] = $this->login;
        $data['title'] = 'LIST PASIEN';
        $data['diagnosa'] = $this->M_Clinic->getDataDiagnosa(); //query diagnosa untuk roleId DOKTER
        $data['queryPasienTbl'] = $this->M_Clinic->getPasienTbl();

        $this->load->view('template/header', $data);
        $this->load->view('home/dashboardAntrian');
    }

    public function getStatus($trxId)
    {
        // Assuming you have a model method to get status based on $trxId
        $status = $this->M_Clinic->getStatus($trxId);

        // Return status as JSON
        $this->output->set_content_type('application/json')->set_output(json_encode(['status' => $status]));
    }

    public function getAllDataPasien()
    {
        // Fetch entire table data
        $data['queryPasienTbl'] = $this->M_Clinic->antrianPasien();
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }
    //View Antrian End

    //Input Hasil Lab START 
    function inputHasilLab($idShare)
    {
        $this->inputRequired('ketHasilLab', 'Keterangan Pemeriksaan Laboratorium');
        if ($this->form_validation->run() == false) {
            $data['login'] = $this->login;
            $data['title'] = 'DATA KARYAWAN';
            $data['idShare'] = $idShare;
            $data['karyawan'] = $this->M_Clinic->getDataById('tbm_karyawan', 'id_share', $idShare);
            $data['rekamMedis'] = $this->M_Clinic->getDataById('tbl_pasien', 'id_share', $idShare);
            $data['fotoKaryawan'] = $this->M_Clinic->getFotoKaryawan($idShare);
            $data['namaKaryawan'] = $this->M_Clinic->getDataById('tbm_karyawan', 'namaKaryawan', $idShare);
            $data['hasilLab'] = $this->M_Clinic->getDataById('tbl_hasil_lab', 'idShare', $idShare);

            $this->load->view('template/header', $data);
            $this->load->view('home/karyawan/detailDataKaryawan', $data);
        } else {
            $tgl = date("YmdHis");
            // Membuat folder berdasarkan nomor rekam medis jika belum ada
            $folder_path = FCPATH . '/assets/hasil-lab/' . $idShare . '/';
            if (!is_dir($folder_path)) {
                mkdir($folder_path, 0777, true);
            }

            $config['upload_path']          = $folder_path;
            $config['allowed_types']        = 'pdf';
            $config['max_size']             = 10000; // in kilobytes
            $config['file_name']            = "Hasil-Lab-" . $idShare . "-" . "$tgl";
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('fileLab')) {
                $error = $this->upload->display_errors();
                $data['message'] = $error;
                $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Gagal Menyimpan Data Hasil Laboratorium " . $error . "',
                'error'
                )</script>");
            } else {
                $insertHasilLab = [
                    'idShare' => $idShare,
                    'keteranganLab' => htmlspecialchars($this->input->post('ketHasilLab', true)),
                    'fileLab' => htmlspecialchars($config['file_name'], true) . '.pdf',
                    'created_by' => htmlspecialchars($this->input->post('created_by', true)),
                    'created_at' => htmlspecialchars($this->input->post('created_at', true))
                ];
                $insert = $this->M_Clinic->TambahData('tbl_hasil_lab', $insertHasilLab);
                if ($insert == false) {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Gagal',
                    'Gagal Menyimpan Data Hasil Laboratorium',
                    'error'
                    )</script>");
                } else {
                    $this->session->set_flashdata('message', "<script>Swal.fire(
                    'Berhasil',
                    'Berhasil Menyimpan Data Hasil Laboratorium',
                    'success'
                    )</script>");
                }
            }
            redirect('home/detailDataKaryawan/' . $idShare);
        }
    }

    function deleteHasilLab($idShare, $namaFile)
    {
        $pathFile = FCPATH . '/assets/hasil-lab/' . $idShare . '/' . $namaFile;

        if (file_exists($pathFile)) {
            unlink($pathFile);
            $where = ['fileLab' => $namaFile];
            $this->M_Clinic->delete_data($where, 'tbl_hasil_lab');

            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Berhasil',
                'Data Telah Terhapus',
                'success'
                )</script>");
        } else {
            $this->session->set_flashdata('message', "<script>Swal.fire(
                'Gagal',
                'Data Gagal Dihapus',
                'error'
                )</script>");
        }
        redirect('home/detailDataKaryawan/' . $idShare);
    }

    public function downloadHasilLab($idShare, $fileName)
    {
        $filePath = FCPATH . 'assets/hasil-lab/' . $idShare . '/' . $fileName;

        if (file_exists($filePath)) {

            // Memulai proses download
            force_download($filePath, NULL);
        } else {
            // Jika file tidak ditemukan, tampilkan halaman 404
            $data['message'] = 'File Tidak Ditemukan';
            $data['heading'] = '404';
            $this->load->view('errors/html/error_404', $data);
        }
    }
    //Input Hasil Lab END 
}
