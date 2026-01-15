<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SpesialisModel extends CI_Model {
    public function get_all() {
        return $this->db->get('spesialis')->result();
    }

    // Tambahkan method ini jika Anda perlu mengambil nama spesialis berdasarkan ID
    public function get_by_id($id_spesialis) {
        return $this->db->get_where('spesialis', ['id_spesialis' => $id_spesialis])->row();
    }
}
