<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Clinic extends CI_Model
{

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    public function update_data($where, $table, $data)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
        return true;
    }

    public function TambahData($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function getDataById($table, $column_name, $where)
    {
        $this->db->select("*");
        $this->db->from($table);
        $this->db->where($column_name, $where);
        $query = $this->db->get();
        return $query->result();
    }

    public function countTotalData($table)
    {
        $query = $this->db->get($table);
        return $query->num_rows();
    }

    // Models Untuk Query Data Pasien START
    public function cekTrxIdExists($trxId)
    {
        $this->db->where('trxId', $trxId);
        $query = $this->db->get('tbl_pasien');

        return $query->num_rows() > 0;
    }

    function getNamaDokter($trxId): string
    {
        $this->db->select('dokNama');
        $this->db->from('tbl_pasien');
        $this->db->where('trxId', $trxId);

        $query = $this->db->get();
        return $query->row()->dokNama;
    }

    function countJumlahPengobatan($tglRegis, $idShare)
    {
        $this->db->where('tglRegis', $tglRegis);
        $this->db->where('id_share', $idShare);
        $query = $this->db->get('tbl_pasien');

        return $query->num_rows();
    }

    function getPasienTrx($trxId)
    {
        $this->db->select("*");
        $this->db->from('tbl_pasien');
        $this->db->where('trxId', $trxId);
        $query = $this->db->get();
        return $query->result();
    }

    function getTrxInputPasien($id_share)
    {
        $this->db->select("trxId");
        $this->db->from('tbl_pasien');
        $this->db->where('id_share', $id_share);
        $this->db->order_by("trxId", "desc");
        $this->db->limit(1);
        $query =  $this->db->get();
        return $query->row()->trxId;
    }

    function getDiagnosaStatus($trxId)
    {
        $this->db->select('diagnosa');
        $this->db->from('tbl_pasien');
        $this->db->where('trxId', $trxId);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->diagnosa;
        } else {
            return false;
        }
    }

    public function getPasienTbl()
    {
        $this->db->select("*");
        $this->db->from("tbl_pasien");
        $this->db->order_by("created_at", "desc");
        $query = $this->db->get();
        return $query->result();
    }

    function getStatus($trxId)
    {
        $this->db->select('status');
        $this->db->from('tbl_pasien');
        $this->db->where('trxId', $trxId);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->status;
        } else {
            return false;
        }
    }
    // Models Untuk Query Data Pasien END

    function getDataByNik($id_share)
    {
        $this->db->where('id_share', $id_share);
        $query = $this->db->get('tbm_karyawan');
        return $query->row();
    }

    // Models Untuk Query Data User/Petugas START
    public function getDataUser()
    {
        $this->db->select("*");
        $this->db->from("tbl_user");
        $this->db->order_by("created_at", "desc");
        $query = $this->db->get();
        return $query->result();
    }

    function getAllDokter()
    {
        $this->db->select("*");
        $this->db->from("tbm_dokter");
        $this->db->order_by("nama", "desc");
        $query = $this->db->get();
        return $query->result();
    }
    // Models Untuk Query Data User/Petugas END

    // Models Untuk Query Data Karyawan START
    public function getKaryawanTbm()
    {
        $this->db->select("*");
        $this->db->from("tbm_karyawan");
        $this->db->order_by("namaKaryawan", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    public function getDatakaryawan()
    {
        $this->db->select("*");
        $this->db->from("tbm_karyawan");
        $this->db->order_by("created_at", "desc");
        $query = $this->db->get();
        return $query->result();
    }

    public function getFotoKaryawan($id_share)
    {
        $this->db->select("fotoKaryawan");
        $this->db->from("tbm_karyawan");
        $this->db->where('id_share', $id_share);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row()->fotoKaryawan;
        } else {
            return false;
        }
    }
    // Models Untuk Query Data Karyawan END

    // Models Untuk Query Data Resep START
    function getResepByTrx($trxId)
    {
        $this->db->select("*");
        $this->db->from("tbl_resep");
        $this->db->where('trxId', $trxId);
        $query = $this->db->get();
        return $query->result();
    }
    // Models Untuk Query Data Resep END


    // Models Untuk Query Data Diagnosa Start
    function getDataDiagnosa()
    {
        $this->db->select("*");
        $this->db->from("tbm_diagnosa");
        $this->db->order_by("KetDiagnosa", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    function getDiagnosaByTrx($trxId)
    {
        $this->db->select("*");
        $this->db->from("tbl_diagnosa");
        $this->db->where('trxId', $trxId);
        $query = $this->db->get();
        return $query->result();
    }

    public function getDiagnosaIdByKeterangan($keterangan)
    {
        $this->db->select('IdDiagnosa');
        $this->db->from('tbm_diagnosa');
        $this->db->where('KetDiagnosa', $keterangan);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->IdDiagnosa;
        } else {
            return false;
        }
    }

    function getKategoriDiagnosa(): array
    {
        $this->db->select('kategori');
        $this->db->distinct();
        $query = $this->db->get('tbm_diagnosa');

        return $query->result();
    }

    // Models Untuk Query Data Diagnosa End

    // Models untuk query Obat Start
    public function getObatTbm()
    {
        $this->db->select("*");
        $this->db->from("tbm_obat");
        $this->db->order_by("IdObt", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    function getObatIdByNama($nama)
    {
        $this->db->select('IdObt');
        $this->db->from('tbm_obat');
        $this->db->where('NamaObt', $nama);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->IdObt;
        } else {
            return false;
        }
    }

    function getStokObat($id)
    {
        $this->db->select('Stok');
        $this->db->from('tbm_obat');
        $this->db->where('IdObt', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->Stok;
        } else {
            return false;
        }
    }

    public function updateStokObat($obatId, $quantity)
    {
        $currentStock = $this->getStokObat($obatId);

        if ($currentStock !== false) {
            $updatedStock = intval($currentStock) - intval($quantity);

            // Update stok obat di dalam tabel obat
            $this->db->where('IdObt', $obatId);
            $this->db->update('tbm_obat', array('Stok' => $updatedStock));

            return true;
        }

        return false;
    }

    function getObatNama($nama)
    {
        $this->db->select("*");
        $this->db->from("tbm_obat");
        $this->db->where('NamaObt', $nama);
        $query = $this->db->get();
        return $query->row_array();
    }
    // Models untuk query Obat End

    // Model Untuk Query Data Laporan START
    public function countDataDiagnosa(): string
    {
        return $this->db->count_all("tbm_diagnosa");
    }

    public function fetch_laporan($limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->get("tbm_diagnosa");
        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return false;
    }
    function combinedDataLaporan()
    {
        $this->db->select('
            tbl_pasien.*, 
            tbl_diagnosa.KetDiagnosa, 
            tbl_diagnosa.terapi,
            tbl_diagnosa.subjective, 
            tbl_diagnosa.objective, 
            tbl_diagnosa.created_by, 
            tbl_resep.KeteranganObt, 
            tbl_resep.quantity, 
            tbl_resep.aturan
            ');
        $this->db->from('tbl_pasien');
        $this->db->join('tbl_diagnosa', 'tbl_pasien.trxId = tbl_diagnosa.trxId', 'left');
        $this->db->join('tbl_resep', 'tbl_pasien.trxId = tbl_resep.trxId', 'left');
        $this->db->order_by('tglRegis', 'desc');
        $this->db->where('status', 'Selesai Pengobatan');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return array(); // Data tidak ditemukan
        }
    }

    function combinedDataLaporanExcel($tglAwal, $tglAkhir)
    {
        $this->db->select('
            tbl_pasien.*, 
            tbl_diagnosa.KetDiagnosa, 
            tbl_diagnosa.terapi, 
            tbl_diagnosa.subjective, 
            tbl_diagnosa.objective, 
            tbl_diagnosa.created_by, 
            tbl_resep.KeteranganObt, 
            tbl_resep.quantity, 
            tbl_resep.aturan
            ');
        $this->db->from('tbl_pasien');
        $this->db->join('tbl_diagnosa', 'tbl_pasien.trxId = tbl_diagnosa.trxId', 'left');
        $this->db->join('tbl_resep', 'tbl_pasien.trxId = tbl_resep.trxId', 'left');
        $this->db->order_by('tglRegis', 'desc');
        $this->db->where('status', 'Selesai Pengobatan');
        $this->db->where('tglRegis >=', $tglAwal);
        $this->db->where('tglRegis <=', $tglAkhir);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return array(); // Data tidak ditemukan
        }
    }

    function combinedDataById($id)
    {
        $this->db->select('*');
        $this->db->from('tbl_pasien');
        $this->db->where('tbl_pasien.id_share', $id);
        $this->db->join('tbl_diagnosa', 'tbl_diagnosa.trxId = tbl_pasien.trxId');
        $this->db->join('tbl_resep', 'tbl_resep.trxId = tbl_pasien.trxId');

        $query = $this->db->get();
        return $query->result();
    }

    function combinedDataByTrx($trxId)
    {
        $this->db->select('*');
        $this->db->from('tbl_pasien');
        $this->db->where('tbl_pasien.trxId', $trxId);
        $this->db->join('tbl_diagnosa', 'tbl_diagnosa.trxId = tbl_pasien.trxId');
        $this->db->join('tbl_resep', 'tbl_resep.trxId = tbl_pasien.trxId');

        $query = $this->db->get();
        return $query->result();
    }

    function getIdByTrx($trxId): string
    {
        $this->db->select('id_share');
        $this->db->from('tbl_pasien');
        $this->db->where('trxId', $trxId);

        $query = $this->db->get();
        return $query->row()->id_share;
    }

    public function getSortedLaporan($tanggal_start, $tanggal_end)
    {
        // Ambil data laporan pasien yang sudah di-sort
        $this->db->select('*');
        $this->db->from('tbl_pasien');
        $this->db->where('tglRegis >=', $tanggal_start);
        $this->db->where('tglRegis <=', $tanggal_end);
        $query = $this->db->get();
        return $query->result();
    }

    function getAllLaporanLuar()
    {
        $this->db->select("*");
        $this->db->from("tbl_berobat_luar");
        $this->db->order_by("tglTerimaForm", "desc");
        $query = $this->db->get();
        return $query->result();
    }


    public function getTopDiagnosaAll()
    {
        $this->db->select('diagnosis, COUNT(diagnosis) as total');
        $this->db->from('tbl_laporan');
        $this->db->group_by('diagnosis');
        $this->db->order_by('total', 'DESC');
        $this->db->limit(10);

        $query = $this->db->get();
        return $query->result();
    }

    public function getTopDiagnosa($selectedMonth)
    {
        $this->db->select('diagnosis, COUNT(*) as total');
        $this->db->from('tbl_laporan');
        $this->db->where('MONTH(tglRegis)', date('m', strtotime($selectedMonth)));
        $this->db->where('YEAR(tglRegis)', date('Y', strtotime($selectedMonth)));
        $this->db->group_by('diagnosis');
        $this->db->order_by('total', 'DESC');
        $this->db->limit(10);
        $query = $this->db->get();

        return $query->result();
    }

    function getLaporanBerobatLuar($tglAwal, $tglAkhir)
    {
        $this->db->select('*');
        $this->db->from('tbl_berobat_luar');
        $this->db->where('tglTerimaForm >=', $tglAwal);
        $this->db->where('tglTerimaForm <=', $tglAkhir);
        $this->db->order_by('tglTerimaForm', 'asc');
        $query = $this->db->get();

        return $query->result();
    }
    // Model Untuk Query Data Laporan END

    // Models Surat Start
    function getDataSuratSakit($trxId)
    {
        $this->db->select("*");
        $this->db->from("tbl_surat_sakit");
        $this->db->where("trxId", $trxId);

        $query = $this->db->get();
        return $query->result();
    }

    function getDataSuratRujuk($trxId)
    {
        $this->db->select("*");
        $this->db->from("tbl_surat_rujuk");
        $this->db->where("trxId", $trxId);

        $query = $this->db->get();
        return $query->result();
    }

    public function cekSuratSakit($id): bool
    {
        $this->db->where('trxId', $id);
        $query = $this->db->get('tbl_surat_sakit');

        if ($query->num_rows() > 0) {
            return true;
        }

        return false;
    }
    public function cekSuratRujuk($id): bool
    {
        $this->db->where('trxId', $id);
        $query = $this->db->get('tbl_surat_rujuk');

        if ($query->num_rows() > 0) {
            return true;
        }

        return false;
    }

    function getIdShareByTrx($trxId)
    {
        $this->db->select("id_share");
        $this->db->from("tbl_pasien");
        $this->db->where('trxId', $trxId);
        $query = $this->db->get();
        return $query->row()->id_share;
    }

    function getTglLahir($idShare)
    {
        $this->db->select("tgl_lahir");
        $this->db->from("tbm_karyawan");
        $this->db->where('id_share', $idShare);
        $query = $this->db->get();
        return $query->row()->tgl_lahir;
    }

    function antrianPasien()
    {
        $this->db->select("*");
        $this->db->from("tbl_pasien");
        $this->db->where('status', 'Proses');
        $this->db->or_where('status', 'Selesai Pemeriksaan');
        $this->db->order_by("created_at", "desc");
        $query = $this->db->get();
        return $query->result();
    }
    // Models Surat End
}
