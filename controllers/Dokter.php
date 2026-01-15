<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokter extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('form_validation');
        $this->load->library('upload'); // Pastikan library upload dimuat
        $this->form_validation->set_error_delimiters('<small class="text-danger">', '</small>');
        $this->form_validation->set_message('required', 'Kolom {field} harus diisi');
        $this->form_validation->set_message('numeric', 'Kolom {field} hanya bisa diisi oleh angka');
        $this->form_validation->set_message('is_unique', '{field} sudah terdaftar.'); // Tambahkan pesan untuk is_unique
        $this->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
        $this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
        $this->form_validation->set_message('valid_email', 'Format {field} tidak valid.');


        // Jika bukan admin block
        is_role(2, true);
    }

    public function index()
    {
        $data['title']  = "Data Dokter";
        $data['setting'] = $this->MainModel->get_where('pengaturan', array('idPengaturan' => '1'));

        // Mengambil data dokter dengan join ke tabel spesialis untuk mendapatkan nama spesialis
        $this->load->model('DokterModel'); // Pastikan DokterModel dimuat
        $data['dokter'] = $this->DokterModel->get_all_with_spesialis(); // Ambil semua data dokter dengan spesialis

        // Debugging: Cek apakah data dokter berhasil diambil
        log_message('debug', 'Data dokter: ' . print_r($data['dokter'], true));

        template_view('dokter/data', $data);
    }

    private function _validasi($add = true)
    {
        if ($add) {
            // Tambahkan validasi is_unique untuk NIP saat menambah data baru
            $this->form_validation->set_rules('nip', 'NIP', 'required|trim|numeric|min_length[18]|max_length[18]|is_unique[dokter.nip]');
        }
        $this->form_validation->set_rules('namaDokter', 'Nama Dokter', 'required|trim');
        $this->form_validation->set_rules('id_spesialis', 'Spesialis', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('noTelp', 'Nomor Telepon', 'required|trim|numeric');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('biayaDokter', 'Biaya Dokter', 'required|numeric');

        // Validasi untuk file upload (opsional, tergantung kebutuhan)
        // Jika file_path tidak kosong, maka validasi tipe dan ukuran
        if (!empty($_FILES['file_path']['name'])) {
            $this->form_validation->set_rules('file_path', 'Foto Dokter', 'callback_file_check');
        }
    }

    // Callback function untuk validasi file upload
    public function file_check($str)
    {
        $allowed_mime_type_arr = array('image/gif', 'image/jpeg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/bmp');
        $mime_type = get_mime_by_extension($_FILES['file_path']['name']);
        if (isset($_FILES['file_path']['name']) && $_FILES['file_path']['name'] != "") {
            if (in_array($mime_type, $allowed_mime_type_arr)) {
                if ($_FILES['file_path']['size'] > 2 * 1024 * 1024) { // 2MB
                    $this->form_validation->set_message('file_check', 'Ukuran {field} terlalu besar (maksimal 2MB).');
                    return FALSE;
                }
                return TRUE;
            } else {
                $this->form_validation->set_message('file_check', 'Silakan pilih hanya file gambar (gif|jpg|png|jpeg|bmp).');
                return FALSE;
            }
        } else {
            // Jika file tidak diupload, ini tidak dianggap error jika tidak wajib
            return TRUE;
        }
    }


    public function add()
    {
        $data['title']    = "Tambah Dokter";
        $data['setting']  = $this->MainModel->get_where('pengaturan', ['idPengaturan' => '1']);
        $this->load->model('SpesialisModel');
        $data['spesialis'] = $this->SpesialisModel->get_all();

        $this->_validasi(); // Panggil validasi untuk mode 'add'

        if ($this->form_validation->run() == false) {
            // Jika validasi gagal, tampilkan kembali form dengan error
            template_view('dokter/add', $data);
        } else {
            // Konfigurasi upload file
            $config['upload_path']   = './assets/images/foto-dokter/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
            $config['max_size']      = 2048; // dalam KB (2MB)
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config); // Inisialisasi ulang upload library

            $input = [
                'nip'         => $this->input->post('nip', true),
                'namaDokter'  => $this->input->post('namaDokter', true),
                'id_spesialis'=> $this->input->post('id_spesialis', true),
                'email'       => $this->input->post('email', true),
                'noTelp'      => $this->input->post('noTelp', true),
                'alamat'      => $this->input->post('alamat', true),
                'biayaDokter' => $this->input->post('biayaDokter', true),
                'created_at'  => date('Y-m-d H:i:s')
            ];

            // Jika ada upload file
            if (!empty($_FILES['file_path']['name'])) {
                if ($this->upload->do_upload('file_path')) {
                    $file = $this->upload->data();
                    $uploaded_path = 'assets/images/foto-dokter/' . $file['file_name'];
                    $input['fotoDokter'] = $uploaded_path;

                    // Resize/compress image
                    $config_img['image_library']  = 'gd2';
                    $config_img['source_image']   = './' . $uploaded_path; // Path lengkap
                    $config_img['create_thumb']   = FALSE;
                    $config_img['maintain_ratio'] = FALSE;
                    $config_img['width']          = 354;
                    $config_img['height']         = 472;
                    $config_img['new_image']      = './' . $uploaded_path; // Path lengkap
                    $this->load->library('image_lib', $config_img);

                    if (!$this->image_lib->resize()) {
                        setMsg("danger", "Gagal resize gambar: " . $this->image_lib->display_errors());
                        redirect('dokter/add');
                        return;
                    }
                } else {
                    // Upload gagal
                    setMsg("danger", "Gagal upload gambar: " . $this->upload->display_errors());
                    redirect('dokter/add');
                    return;
                }
            } else {
                $input['fotoDokter'] = null; // default/null jika tidak ada foto
            }

            // Simpan ke DB
            $save = $this->MainModel->insert('dokter', $input);
            if ($save) {
                msgBox('save');
                redirect('dokter');
            } else {
                msgBox('save', false);
                redirect('dokter/add');
            }
        }
    }

    public function edit($getNip)
    {
        $this->load->model(['DokterModel', 'SpesialisModel']);
        $nip = encode_php_tags($getNip);
        $data['title']  = "Edit Dokter";
        $data['setting'] = $this->MainModel->get_where('pengaturan', array('idPengaturan' => '1'));
        $data['dokter'] = $this->MainModel->get_where('dokter', ['nip' => $nip]);
        $data['spesialis'] = $this->SpesialisModel->get_all(); // Ambil semua spesialis

        // Pastikan data dokter ditemukan
        if (!$data['dokter']) {
            setMsg("danger", "Data dokter tidak ditemukan.");
            redirect('dokter');
            return;
        }

        $this->_validasi(false); // Panggil validasi untuk mode 'edit'
        if ($this->form_validation->run() == false) {
            template_view('dokter/edit', $data);
        } else {
            $config['upload_path'] = './assets/images/foto-dokter/'; //path folder
            $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp'; //type yang dapat diakses bisa anda sesuaikan
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE; // Enkripsi nama file untuk menghindari duplikasi

            $this->upload->initialize($config);

            $input = [
                'namaDokter' => $this->input->post('namaDokter', true),
                'id_spesialis' => $this->input->post('id_spesialis', true), // Ambil id_spesialis
                'email' => $this->input->post('email', true),
                'noTelp' => $this->input->post('noTelp', true),
                'alamat' => $this->input->post('alamat', true),
                'biayaDokter' => $this->input->post('biayaDokter', true),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if (!empty($_FILES['file_path']['name'])) {
                if ($this->upload->do_upload('file_path')) {
                    // Hapus foto lama jika ada
                    if ($data['dokter']->fotoDokter && file_exists('./' . $data['dokter']->fotoDokter)) {
                        unlink('./' . $data['dokter']->fotoDokter);
                    }

                    $file = $this->upload->data();
                    $uploaded_path = 'assets/images/foto-dokter/' . $file['file_name'];
                    $input['fotoDokter'] = $uploaded_path;

                    // Compress Image
                    $config_img['image_library'] = 'gd2';
                    $config_img['source_image'] = './' . $uploaded_path;
                    $config_img['create_thumb'] = FALSE;
                    $config_img['maintain_ratio'] = FALSE;
                    $config_img['width'] = 354;
                    $config_img['height'] = 472;
                    $config_img['new_image'] = './' . $uploaded_path;
                    $this->load->library('image_lib', $config_img);

                    if (!$this->image_lib->resize()) {
                        setMsg("danger", "Gagal resize gambar: " . $this->image_lib->display_errors());
                        redirect('dokter/edit/' . $nip);
                        return;
                    }
                } else {
                    setMsg("danger", "Gagal upload gambar: " . $this->upload->display_errors());
                    redirect('dokter/edit/' . $nip);
                    return;
                }
            }

            // Update data dokter
            $edit = $this->MainModel->update('dokter', $input, ['nip' => $nip]);
            if ($edit) {
                msgBox('edit');
                redirect('dokter'); // Redirect ke halaman dokter setelah berhasil
            } else {
                msgBox('edit', false);
                redirect('dokter/edit/' . $nip); // Kembali ke form jika gagal
            }
        }
    }

    public function delete($getNip)
    {
        $nip = encode_php_tags($getNip);
        $dokter_data = $this->MainModel->get_where('dokter', ['nip' => $nip]);

        if ($dokter_data) {
            // Hapus foto dokter jika ada
            if ($dokter_data->fotoDokter && file_exists('./' . $dokter_data->fotoDokter)) {
                unlink('./' . $dokter_data->fotoDokter);
            }

            $del = $this->MainModel->delete('dokter', ['nip' => $nip]);
            if ($del) {
                msgBox('delete');
            } else {
                msgBox('delete', false);
            }
        } else {
            setMsg("danger", "Data dokter tidak ditemukan.");
        }
        redirect('dokter');
    }
}
