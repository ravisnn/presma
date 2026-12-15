<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\UsersModel;

class UserController extends BaseController
{

    protected PrestasiModel $prestasiModel;
    protected UsersModel $userModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->userModel = new UsersModel();
    }
    public function form_admin()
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

        echo view('admin/form_admin', ['user' => $user]);
    }

    public function form_submit_admin()
    {
        $userModel = new UsersModel();
        $nomor = $userModel->countAll() + 1;
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $telp = $this->request->getPost('telp');
        $role = $this->request->getPost('role');
        $nim = $this->request->getPost('nim');
        $prodi = $this->request->getPost('prodi');
        $kampus = $this->request->getPost('kampus');

        // Validasi data required
        helper(['form', 'url']);

        $validation = \Config\Services::validation();

        $validation->setRules([
            'username' => [
                'label' => 'Username',
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama harus diisi.',
                    'min_length' => 'Nama harus memiliki minimal 3 karakter.'
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password harus diisi.'
                ]
            ],
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama harus diisi.'
                ]
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email harus diisi.'
                ]
            ],
            'role' => [
                'label' => 'role',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Role harus diisi.'
                ]
            ],
            'nim' => [
                'label' => 'nim',
                'rules' => 'min_length[8]|is_unique[users.nim]',
                'errors' => [
                    'required' => 'NIM maksimal 8 angka.'
                ]
            ],
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Hash password menggunakan password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Load model untuk mengakses database
        $userModel = new UsersModel();

        $sertifikat = $this->request->getFileMultiple('sertifikat');
        $fileNames = [];

        foreach ($sertifikat as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                // Menyimpan file ke folder assets/Sertifikat dengan nama asli
                $fileName = $file->getName();
                $file->move(ROOTPATH . 'public/assets/Sertifikat', $fileName); // Menyimpan file

                // Menambahkan nama file ke array
                $fileNames[] = $fileName;
            }
        }

        // Gabungkan nama file sertifikat (jika ada lebih dari satu file, digabungkan dengan koma)
        $sertifikatFile = implode(',', $fileNames);

        // Simpan data ke database
        $data = [
            'username' => $username,
            'password' => $hashed_password,
            'nama' => $nama,
            'email' => $email,
            'role' => $role,
            'nomor' => $nomor,
            'nim' => $nim,
            'telp' => $telp,
            'prodi' => $prodi,
            'kampus' => $kampus,
            'sertifikat' => $sertifikatFile // Menyimpan nama file sertifikat
        ];

        // Insert ke database
        $userModel->insert($data);

        // Tampilkan respons atau redirect ke halaman lain
        return redirect()->to(site_url('/table_admin'))->with('success', 'Data admin berhasil disubmit.');
    }

    public function table_admin()
    {
        $session = session();

        // Ambil user_id dari sesi
        $userId = $session->get('user_id');

        // Pastikan user_id ada di sesi
        if (!$userId) {
            // Jika tidak ada, redirect ke halaman login
            return redirect()->to('/login');
        }

        // Inisialisasi model UsersModel
        $usersModel = new UsersModel();

        // Ambil data user dari database
        $user = $usersModel->find($userId);

        // Pastikan user ditemukan di database
        if (!$user) {
            // Jika tidak ditemukan, redirect ke halaman login
            return redirect()->to('/login');
        }

        // Ambil keyword dari input pencarian
        $keyword = $this->request->getVar('keyword');

        // Ambil halaman saat ini dari URL
        $currentPage = $this->request->getVar('page_admin') ? (int) $this->request->getVar('page_admin') : 1;

        // Jumlah item per halaman
        $perPage = 3;

        // Setup pencarian jika ada keyword
        if ($keyword) {
            $admins = $usersModel->like('username', $keyword)
                ->orLike('email', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('role', $keyword)
                ->orlike('nim', $keyword)
                ->orlike('prodi', $keyword)
                ->orlike('kampus', $keyword)
                ->orlike('telp', $keyword)
                ->paginate($perPage, 'admin', $currentPage);
        } else {
            $admins = $usersModel->paginate($perPage, 'admin', $currentPage);
        }

        // Dapatkan objek pager
        $pager = $usersModel->pager;

        // Tampilkan view 'table_admin' dengan data user, admin, pager, dan keyword
        return view('admin/table_admin', [
            'user' => $user,
            'admins' => $admins,
            'pager' => $pager,
            'keyword' => $keyword,
            'currentPage' => $currentPage,
            'perPage' => $perPage
        ]);
    }

    public function delete_admin()
    {
        $id = $this->request->getPost('id'); // Mengambil ID dari POST request
        if ($this->userModel->deleteAdmin($id)) {
            // Redirect atau load view dengan pesan sukses
            return redirect()->to('/table_admin')->with('success', 'Data admin berhasil dihapus.');
        } else {
            // Tangani kesalahan
            return redirect()->back()->with('error', 'Gagal menghapus data.');
        }
    }

    public function update_admin()
    {
        helper(['form', 'url']);

        $validation = \Config\Services::validation();

        $id = $this->request->getPost('id');
        $userData = $this->userModel->find($id);
        $page = max(1, (int) $this->request->getPost('page_admin'));
        $tableUrl = '/table_admin?page_admin=' . $page;

        if (!$id || !$userData) {
            return redirect()->to($tableUrl)->with('error', 'Data pengguna tidak ditemukan.');
        }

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

        $existingUser = $userData['username'];

        $currentUser = $this->request->getPost('username');

        if ($currentUser == $existingUser) {
            // Jika NIM saat ini sama dengan NIM yang ada dalam database,
            // aturan validasi hanya 'required' tanpa is_unique
            $rulesusername = 'required';
        } else {
            // Jika NIM saat ini berbeda dengan NIM yang ada dalam database,
            // aturan validasi 'required' dan 'is_unique'
            $rulesusername = 'required|is_unique[users.username]';
        }

        $existingNim = $userData['nim']; // NIM yang ada di database
        $currentNim = $this->request->getPost('nim'); // NIM yang sedang dimasukkan oleh pengguna

        if ($currentNim == $existingNim) {
            // Jika NIM saat ini sama dengan yang ada di database, aturan hanya 'min_length[8]'
            $rulesnim = 'min_length[8]';
        } else {
            // Jika NIM berbeda, aturan 'required' dan 'is_unique', kecuali jika NIM sama dengan yang ada di database
            $rulesnim = 'min_length[8]|is_unique[users.nim]';
        }

        $validation->setRules([
            'username' => [
                'label' => 'Username',
                'rules' => $rulesusername,
                'errors' => [
                    'required' => 'Username harus diisi.',
                ]
            ],
            'password' => [
                'label' => 'password',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password harus diisi.'
                ]
            ],
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama harus diisi.'
                ]
            ],
            'email' => [
                'label' => 'Email',
                'rules' => $rulesemail,
                'errors' => [
                    'required' => 'Email harus diisi.'
                ]
            ],
            'role' => [
                'label' => 'role',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Role harus diisi.'
                ]
            ],
            'nim' => [
                'label' => 'nim',
                'rules' => $rulesnim,
                'errors' => [
                    'required' => 'NIM minimal 8 angka.'
                ]
            ],
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->to($tableUrl)->withInput()->with('errors', $validation->getErrors());
        }
        $usersModel = new UsersModel();

        $id = $this->request->getPost('id');
        $data = [
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'nim' => $this->request->getPost('nim'),
            'telp' => $this->request->getPost('telp'),
            'prodi' => $this->request->getPost('prodi'),
            'kampus' => $this->request->getPost('kampus'),
        ];

        $password = $this->request->getPost('password');
        if (empty($password) || $password === $userData['password']) {
            // Jika password kosong atau sama dengan password lama, gunakan password lama
            $data['password'] = $userData['password'];
        } else {
            // Jika password berbeda, hash password baru
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $admin = $usersModel->find($id);
        $existingCertificates = [];
        if (is_array($admin) && isset($admin['sertifikat']) && is_string($admin['sertifikat']) && $admin['sertifikat'] !== '') {
            $existingCertificates = explode(',', $admin['sertifikat']);
        }
        
        // Tangani file sertifikat yang diunggah
        $sertifikat = $this->request->getFileMultiple('sertifikat');
        $fileNames = $existingCertificates; // Mulai dengan data sertifikat lama
        
        if ($sertifikat) {
            foreach ($sertifikat as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $fileName = $file->getClientName(); // Gunakan nama file asli
                    $targetPath = FCPATH . 'assets/Sertifikat/' . $fileName;
        
                    // Cek jika file dengan nama yang sama sudah ada, tambahkan suffix jika perlu
                    $count = 1;
                    $originalName = pathinfo($fileName, PATHINFO_FILENAME);
                    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        
                    while (file_exists($targetPath)) {
                        $fileName = $originalName . '_' . $count . '.' . $extension;
                        $targetPath = FCPATH . 'assets/Sertifikat/' . $fileName;
                        $count++;
                    }
        
                    $file->move(FCPATH . 'assets/Sertifikat', $fileName);
                    $fileNames[] = $fileName; // Tambahkan nama file baru
                }
            }
        }
        
        // Gabungkan sertifikat lama dan baru
        $data['sertifikat'] = implode(',', $fileNames);
        
        if ($usersModel->update($id, $data)) {
            return redirect()->to($tableUrl)->with('success', 'Data admin berhasil diperbarui.');
        } else {
            return redirect()->to($tableUrl)->with('error', 'Gagal memperbarui data admin.');
        }
    }
}
