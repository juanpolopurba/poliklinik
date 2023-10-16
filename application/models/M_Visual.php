<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Visual extends CI_Model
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
    function getPasienTrx($trxId)
    {
        $this->db->where('trxId', $trxId);
        $query = $this->db->get('tbl_pasien');
        return $query->result();
    }

    public function getPasienTbl()
    {
        $this->db->select("*");
        $this->db->from("tbl_pasien");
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
    function combinedDataLaporan()
    {
        $this->db->select('tbl_pasien.trxId, tbl_pasien.id_share, tbl_pasien.nama, tbl_pasien.tensi_drh, tbl_pasien.Jk, tbl_pasien.umur, tbl_pasien.plant, tbl_pasien.tglRegis, tbl_pasien.posisi, tbl_pasien.created_by, tbl_pasien.created_at, tbl_pasien.posisi, tbl_pasien.keluhan, tbl_pasien.diagnosa, tbl_pasien.resep, tbl_pasien.suratSakit, tbl_pasien.suratRujuk, tbl_diagnosa.KetDiagnosa, tbl_diagnosa.terapi, tbl_resep.KeteranganObt, tbl_resep.quantity, tbl_resep.satuan', false);
        $this->db->distinct();
        $this->db->from('tbl_pasien');
        $this->db->join('tbl_diagnosa', 'tbl_pasien.trxId = tbl_diagnosa.trxId');
        $this->db->join('tbl_resep', 'tbl_pasien.trxId = tbl_diagnosa.trxId');
        $query = $this->db->get();
        return $query->result();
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

    function getIdByTrx($trxId): string
    {
        $this->db->select('id_share');
        $this->db->from('tbl_pasien');
        $this->db->where('trxId', $trxId);

        $query = $this->db->get();
        return $query->row()->id_share;
    }

    // Model Untuk Query Data Laporan END
}
