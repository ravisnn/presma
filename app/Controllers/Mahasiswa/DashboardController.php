<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\UsersModel;

class DashboardController extends BaseController
{

    protected PrestasiModel $prestasiModel;
    protected UsersModel $userModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->userModel = new UsersModel();
    }
    public function dashboard_mahasiswa()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Pastikan user_id ada di sesi
        if (!$userId) {
            return redirect()->to('/login');
        }

        $usersModel = new UsersModel();
        $user = $usersModel->find($userId);

        // Pastikan user ditemukan di database
        if (!$user) {
            return redirect()->to('/login');
        }

        // Menghitung jumlah prestasi
        $prestasiModel = new PrestasiModel();
        $prestasiCount = $prestasiModel->where('nama', $user['nama'])->countAllResults();

        // Menghitung jumlah sertifikat
        $sertifikatList = explode(',', $user['sertifikat']);
        $sertifikatCount = count(array_filter($sertifikatList));

        // Mengirim data ke views
        echo view('Mahasiswa/dashboard_mahasiswa', [
            'user' => $user,
            'prestasiCount' => $prestasiCount,
            'sertifikatCount' => $sertifikatCount,
        ]);
    }

    public function update_mahasiswa()
    {
        helper(['form', 'url']);

        $validation = \Config\Services::validation();

        $id = $this->request->getPost('id');
        $userData = $this->userModel->find($id);
        $existingEmail = $userData['email'];

        $currentEmail = $this->request->getPost('email');

        if ($currentEmail == $existingEmail) {
            // Jika NIM saat ini sama dengan NIM yang ada dalam database,
            // aturan validasi hanya 'required' tanpa is_unique
            $rulesemail = 'required';
        } else {
            // Jika NIM saat ini berbeda dengan NIM yang ada dalam database,
            // aturan validasi 'required' dan 'is_unique'
            $rulesemail = 'required|is_unique[users.email]';
        }

        $validation->setRules([
            'telp' => [
                'label' => 'telp',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Telepon harus diisi.',
                ]
            ],
            'email' => [
                'label' => 'email',
                'rules' => $rulesemail,
                'errors' => [
                    'required' => 'Email harus diisi.'
                ]
            ]
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $telp = $this->request->getPost('telp');
        $role = $this->request->getPost('role');

        // Validasi data jika diperlukan

        // Panggil model untuk memperbarui data
        $this->userModel->update($id, ['nama' => $nama, 'email' => $email, 'role' => $role, 'telp' => $telp]);

        // Tampilkan SweetAlert success
        return redirect()->to('/cek_prestasi')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function cek_prestasi()
    {
        $session = session();
        $userId = $session->get('user_id');
    
        // Pastikan user_id ada di sesi
        if (!$userId) {
            return redirect()->to('/login');
        }
    
        $usersModel = new UsersModel();
        $user = $usersModel->find($userId);
    
        // Pastikan user ditemukan di database
        if (!$user) {
            return redirect()->to('/login');
        }
    
        // Ambil keyword pencarian dari parameter GET
        $keyword = $this->request->getGet('keyword');
        $prestasiModel = new PrestasiModel();
    
        // Query dengan kondisi pencarian hanya untuk mahasiswa ini
        $prestasiQuery = $prestasiModel->where('nama', $user['nama']);
        if ($keyword) {
            $prestasiQuery->groupStart()
                          ->like('prestasi', $keyword)
                          ->orLike('kegiatan', $keyword)
                          ->orLike('tahun', $keyword)
                          ->orLike('kategori', $keyword)
                          ->orLike('tingkat', $keyword)
                          ->groupEnd();
        }
    
        // Pagination
        $dataPerPage = 10;
        $prestasi = $prestasiQuery->paginate($dataPerPage, 'prestasi');
        $pager = $prestasiModel->pager;
    
        // Hitung jumlah prestasi berdasarkan nama
        $prestasiCount = $prestasiModel->where('nama', $user['nama'])->countAllResults();
    
        // Ambil daftar sertifikat dari direktori
        $sertifikatPath = WRITEPATH . './assets/Sertifikat'; // Sesuaikan dengan lokasi sertifikat Anda
        $sertifikatFiles = [];
    
        if (is_dir($sertifikatPath)) {
            $sertifikatFiles = array_diff(scandir($sertifikatPath), ['.', '..']);
        }

        // Menghitung jumlah sertifikat
        $sertifikatList = explode(',', $user['sertifikat']);
        $sertifikatCount = count(array_filter($sertifikatList));
    
        echo view('Mahasiswa/cek_prestasi', [
            'user' => $user,
            'sertifikatFiles' => $sertifikatFiles,
            'prestasiCount' => $prestasiCount,
            'sertifikatCount' => $sertifikatCount,
            'prestasi' => $prestasi,
            'pager' => $pager,
            'keyword' => $keyword
        ]);
    }
}
