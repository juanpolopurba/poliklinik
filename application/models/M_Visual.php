<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Visual extends CI_Model
{

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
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

    public function getLineTbm()
    {
        $this->db->select("*");
        $this->db->from("tbm_line");
        $this->db->order_by("namaLine", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    function getDataByNik($id_share)
    {
        $this->db->where('id_share', $id_share);
        $query = $this->db->get('tbm_karyawan');
        return $query->row();
    }


    public function getKaryawanTbm()
    {
        $this->db->select("*");
        $this->db->from("tbm_karyawan");
        $this->db->order_by("namaKaryawan", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    public function getVisualTblByStatus($trxId, $status)
    {
        $this->db->select('*');
        $this->db->from('tbl_visual');
        $this->db->where("trxId", $trxId);
        $this->db->where("status", $status);
        $query = $this->db->get();
        return $query->result();
    }

    public function getObatTbm()
    {
        $this->db->select("*");
        $this->db->from("tbm_obat");
        $this->db->order_by("IdObt", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    public function getDataMpp()
    {
        $query = $this->db->get('tbm_mpp');
        return $query->result();
    }

    public function getDataCounterVisual()
    {
        $this->db->select("*");
        $this->db->from("tbl_countervisual");
        $this->db->order_by("created_at", "asc");
        $query = $this->db->get();
        return $query->result();
    }

    public function getDataUser()
    {
        $this->db->select("*");
        $this->db->from("tbl_user");
        $this->db->order_by("created_at", "desc");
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

    function getDiagnosaByTrx($trxId)
    {
        $this->db->select("*");
        $this->db->from("tbl_diagnosa");
        $this->db->where('trxId', $trxId);
        $query = $this->db->get();
        return $query->result();
    }

    function getResepByTrx($trxId)
    {
        $this->db->select("*");
        $this->db->from("tbl_resep");
        $this->db->where('trxId', $trxId);
        $query = $this->db->get();
        return $query->result();
    }

    function getDataDiagnosa()
    {
        $this->db->select("*");
        $this->db->from("tbm_diagnosa");
        $this->db->order_by("KetDiagnosa", "asc");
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

    function getObatNama($nama)
    {
        $this->db->select("*");
        $this->db->from("tbm_obat");
        $this->db->where('NamaObt', $nama);
        $query = $this->db->get();
        return $query->row_array();
    }
}
