<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\UsersModel;

class PrestasiController extends BaseController
{

    protected PrestasiModel $prestasiModel;
    protected UsersModel $userModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->userModel = new UsersModel();
    }
    public function form()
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

        echo view('admin/form_prestasi', ['user' => $user]);
    }

    public function submit()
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
            'nim' => [
                'label' => 'NIM',
                'rules' => 'required|numeric|is_unique[prestasi.nim]|max_length[8]',
                'errors' => [
                    'required' => 'NIM harus diisi.',
                    'is_unique' => 'NIM tidak boleh sama',
                    'numeric' => 'NIM harus berupa angka.',
                    'max_length' => 'Maksimal 8 digit'
                ]
            ],
            'prodi' => [
                'label' => 'Program Studi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Prodi harus diisi.'
                ]
            ],
            'kampus' => [
                'label' => 'Kampus',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kampus harus diisi.'
                ]
            ],
            'prestasi' => [
                'label' => 'Prestasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Prestasi harus diisi.'
                ]
            ],
            'kegiatan' => [
                'label' => 'Kegiatan',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kegiatan harus diisi.'
                ]
            ],
            'tahun' => [
                'label' => 'Tahun',
                'rules' => 'required|numeric|max_length[4]',
                'errors' => [
                    'required' => 'Tahun harus diisi.',
                    'numeric' => 'Tahun harus berupa angka.',
                    'max_length' => 'Maksimal 4 digit'
                ]
            ],
            'kategori' => [
                'label' => 'Kategori',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kategori harus dipilih.'
                ]
            ],
            'tingkat' => [
                'label' => 'Tingkat',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tingkat harus dipilih.'
                ]
            ],
            'judul' => [
                'label' => 'Judul',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Judul harus diisi.'
                ]
            ],
            'isi' => [
                'label' => 'Isi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Isi Artikel harus diisi.'
                ]
            ],
            'gambar' => [
                'label' => 'Gambar',
                'rules' => 'uploaded[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif]',
                'errors' => [
                    'uploaded' => 'Gambar harus diunggah.',
                    'mime_in' => 'Gambar harus berupa file jpg, jpeg, png, atau gif.'
                ]
            ]
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $gambar = $this->request->getFile('gambar');

        if ($gambar->isValid() && !$gambar->hasMoved()) {
            $gambarName = $gambar->getName();  // Dapatkan nama asli file
            $gambar->move('./assets/Img', $gambarName);  // Pindahkan file ke direktori tujuan
        } else {
            return redirect()->back()->withInput()->with('error', 'Gambar tidak valid atau terjadi kesalahan saat mengunggah.');
        }

        $prestasiModel = new PrestasiModel();

        // Hitung nomor urut berdasarkan jumlah data yang ada
        $nomor = $prestasiModel->countAll() + 1;

        $data = [
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'prodi' => $this->request->getPost('prodi'),
            'kampus' => $this->request->getPost('kampus'),
            'prestasi' => $this->request->getPost('prestasi'),
            'kegiatan' => $this->request->getPost('kegiatan'),
            'tahun' => $this->request->getPost('tahun'),
            'kategori' => $this->request->getPost('kategori'),
            'tingkat' => $this->request->getPost('tingkat'),
            'judul' => $this->request->getPost('judul'),
            'isi' => $this->request->getPost('isi'),
            'gambar' => $gambarName,
            'nomor' => $nomor,

        ];

        $prestasiModel->insert($data);

        return redirect()->to('/table')->with('success', 'Data prestasi berhasil disubmit.');
    }

    public function update()
    {
        helper(['form', 'url']);

        $validation = \Config\Services::validation();

        $id = $this->request->getPost('id');
        $prestasiData = $this->prestasiModel->find($id);

        $page = max(1, (int) $this->request->getPost('page_prestasi'));
        $tableUrl = '/table?page_prestasi=' . $page;

        if (!$id || !$prestasiData) {
            return redirect()->to($tableUrl)->with('error', 'Data prestasi tidak ditemukan.');
        }

        $existingNIM = $prestasiData['nim'];

        $currentNIM = $this->request->getPost('nim');

        if ($currentNIM == $existingNIM) {
            // Jika NIM saat ini sama dengan NIM yang ada dalam database,
            // aturan validasi hanya 'required' tanpa is_unique
            $rulesnim = 'required';
        } else {
            // Jika NIM saat ini berbeda dengan NIM yang ada dalam database,
            // aturan validasi 'required' dan 'is_unique'
            $rulesnim = 'required|is_unique[prestasi.nim]|max_length[8]';
        }
        $existingTahun = $prestasiData['tahun'];

        $currentTahun = $this->request->getPost('tahun');

        if ($currentTahun == $existingTahun) {
            // Jika NIM saat ini sama dengan NIM yang ada dalam database,
            // aturan validasi hanya 'required' tanpa is_unique
            $rulestahun = 'required';
        } else {
            // Jika NIM saat ini berbeda dengan NIM yang ada dalam database,
            // aturan validasi 'required' dan 'is_unique'
            $rulestahun = 'required|numeric|max_length[4]';
        }

        $validation->setRules([
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama harus diisi.',
                    'min_length' => 'Nama harus memiliki minimal 3 karakter.'
                ]
            ],
            'nim' => [
                'label' => 'NIM',
                'rules' => $rulesnim,
                'errors' => [
                    'required' => 'NIM harus diisi.',
                    'is_unique' => 'NIM sudah digunakan.',
                    'numeric' => 'NIM harus berupa angka.'
                ]
            ],
            'prestasi' => [
                'label' => 'Prestasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Prestasi harus diisi.'
                ]
            ],
            'kegiatan' => [
                'label' => 'Kegiatan',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kegiatan harus diisi.'
                ]
            ],
            'tahun' => [
                'label' => 'Tahun',
                'rules' => $rulestahun,
                'errors' => [
                    'required' => 'Tahun harus diisi.',
                    'numeric' => 'Tahun harus berupa angka.',
                    'max_length' => 'Maksimal 4 digit'
                ]
            ],
            'judul' => [
                'label' => 'Judul',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Judul harus diisi.'
                ]
            ],
            'isi' => [
                'label' => 'Isi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Judul harus diisi.'
                ]
            ],
            'gambar' => [
                'label' => 'Gambar',
                'rules' => 'mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif]',
                'errors' => [
                    'mime_in' => 'Gambar harus berupa file jpg, jpeg, png, atau gif.'
                ]
            ]
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->to($tableUrl)->withInput()->with('errors', $validation->getErrors());
        }

        $id = $this->request->getPost('id');

        // Periksa apakah ID telah disediakan
        if (!$id) {
            // Redirect ke halaman yang sesuai jika ID tidak ada
            return redirect()->to($tableUrl)->with('error', 'ID prestasi tidak valid.');
        }

        $gambar = $this->request->getFile('gambar');
        $gambarName = $this->request->getPost('old_gambar');

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $gambarName = $gambar->getRandomName();
            $gambar->move(FCPATH . 'assets/Img', $gambarName);
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'prodi' => $this->request->getPost('prodi'),
            'kampus' => $this->request->getPost('kampus'),
            'prestasi' => $this->request->getPost('prestasi'),
            'kegiatan' => $this->request->getPost('kegiatan'),
            'tahun' => $this->request->getPost('tahun'),
            'kategori' => $this->request->getPost('kategori'),
            'tingkat' => $this->request->getPost('tingkat'),
            'judul' => $this->request->getPost('judul'),
            'isi' => $this->request->getPost('isi'),
            'gambar' => $gambarName,
        ];

        // Lakukan pengecekan apakah data dengan ID yang sesuai ada dalam database
        $prestasi = $this->prestasiModel->find($id);

        if (!$prestasi) {
            // Redirect ke halaman yang sesuai jika data tidak ditemukan
            return redirect()->to($tableUrl)->with('error', 'Data prestasi tidak ditemukan.');
        }

        // Lakukan proses pembaruan data menggunakan model
        $this->prestasiModel->update($id, $data);

        // Tampilkan SweetAlert success
        return redirect()->to($tableUrl)->with('success', 'Data prestasi berhasil diubah.');
    }

    public function delete()
    {
        $id = $this->request->getPost('id'); // Mengambil ID dari POST request
        if ($this->prestasiModel->deletePrestasi($id)) {
            // Redirect atau load view dengan pesan sukses
            return redirect()->to('/table')->with('success', 'Data prestasi berhasil dihapus.');
        } else {
            // Tangani kesalahan
            return redirect()->back()->with('error', 'Gagal menghapus data.');
        }
    }

    public function table()
    {
        // Inisialisasi sesi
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
        $prestasiModel = new PrestasiModel();

        // Ambil keyword dari input pencarian
        $keyword = $this->request->getVar('keyword');

        // Ambil halaman saat ini dari URL
        $currentPage = $this->request->getVar('page_prestasi') ? (int) $this->request->getVar('page_prestasi') : 1;

        // Jumlah item per halaman
        $perPage = 5;

        if ($keyword) {
            // Jika ada keyword pencarian, lakukan pencarian
            $prestasi = $prestasiModel->like('nama', $keyword)
                ->orLike('nim', $keyword)
                ->orLike('prestasi', $keyword)
                ->orLike('kegiatan', $keyword)
                ->orLike('tahun', $keyword)
                ->orLike('kategori', $keyword)
                ->orLike('tingkat', $keyword)
                ->paginate($perPage, 'prestasi', $currentPage);
        } else {
            // Jika tidak ada keyword, ambil semua data dengan pagination
            $prestasi = $prestasiModel->paginate($perPage, 'prestasi', $currentPage);
        }


        // Dapatkan objek pager
        $pager = $prestasiModel->pager;

        // Inisialisasi model PrestasiModel
        $prestasiModel = new PrestasiModel();

        // Tampilkan view 'table' dengan data user dan prestasi
        return view('admin/table_prestasi', [
            'user' => $user,
            'prestasi' => $prestasi,
            'pager' => $pager,
            'keyword' => $keyword,
            'currentPage' => $currentPage,
            'perPage' => $perPage
        ]);
    }
}
