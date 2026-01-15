<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DokterModel extends CI_Model {
    // Method untuk mendapatkan data dokter berdasarkan NIP
    public function get_by_nip($nip) {
        $this->db->select('dokter.*, spesialis.nama_spesialis');
        $this->db->from('dokter');
        $this->db->join('spesialis', 'spesialis.id_spesialis = dokter.id_spesialis');
        $this->db->where('dokter.nip', $nip);
        return $this->db->get()->row();
    }

    // Di DokterModel.php
public function get_all_dokter()
{
    $this->db->select('d.*, s.nama_spesialis');
    $this->db->from('dokter d');
    $this->db->join('spesialis s', 's.id_spesialis = d.id_spesialis', 'left');
    return $this->db->get()->result();
}

    // Method baru untuk mendapatkan semua data dokter dengan nama spesialis
    public function get_all_with_spesialis() {
    $this->db->select('dokter.*, spesialis.nama_spesialis');
    $this->db->from('dokter');
    $this->db->join('spesialis', 'spesialis.id_spesialis = dokter.id_spesialis', 'left'); // Gunakan left join jika ada dokter tanpa spesialis
    return $this->db->get()->result();
}


    // Method untuk update data dokter
    public function update($nip, $data) {
        $this->db->where('nip', $nip);
        return $this->db->update('dokter', $data);
    }
}
