<?php

namespace App\Controllers\Admin;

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
    public function dashboard_admin()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Pastikan user_id ada di sesi
        if (!$userId) {
            return redirect()->to('/login');
        }

        $usersModel = new UsersModel();
        $prestasiModel = new PrestasiModel();

        // Ambil data user berdasarkan user_id
        $user = $usersModel->find($userId);

        // Pastikan user ditemukan di database
        if (!$user) {
            return redirect()->to('/login');
        }

        // Ambil jumlah pengguna dan jumlah prestasi yang dikelola
        $userCount = $usersModel->countAllResults();
        $prestasiCount = $prestasiModel->countAllResults();

        // Kirim data ke view
        echo view('admin/dashboard_admin', [
            'user' => $user,
            'userCount' => $userCount,
            'prestasiCount' => $prestasiCount
        ]);
    }

    public function update_dashboard()
    {
        helper(['form', 'url']);

        $validation = \Config\Services::validation();

        $validation->setRules([
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama harus diisi.',
                    'min_length' => 'Nama harus memiliki minimal 3 karakter.'
                ]
            ],
            'email' => [
                'label' => 'email',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Email harus diisi.'
                ]
            ],
            'role' => [
                'label' => 'Role',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Role harus diisi.'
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
        $role = $this->request->getPost('role');

        // Validasi data jika diperlukan

        // Panggil model untuk memperbarui data
        $this->userModel->update($id, ['nama' => $nama, 'email' => $email, 'role' => $role]);

        // Tampilkan SweetAlert success
        return redirect()->to('/dashboard_admin')->with('success', 'Data admin berhasil diperbarui.');
    }
}
