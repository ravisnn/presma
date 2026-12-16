<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\UsersModel;

class HomeController extends BaseController
{

    protected PrestasiModel $prestasiModel;
    protected UsersModel $userModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->userModel = new UsersModel();
    }
    public function php()
    {
        return view('phpinfo');
    }

    public function index()
    {
        $db = \Config\Database::connect();

        $prestasiCount = $this->prestasiModel->countAllResults();
        $mahasiswaCount = (int) $db->table('prestasi')->select('COUNT(DISTINCT nim) as jml')->get()->getRow()->jml;
        $kategoriCount = (int) $db->table('prestasi')->select('COUNT(DISTINCT kategori) as jml')->get()->getRow()->jml;
        $kampusCount = (int) $db->table('prestasi')->select('COUNT(DISTINCT kampus) as jml')->get()->getRow()->jml;

        return view('Home/index', [
            'prestasiCount' => $prestasiCount,
            'mahasiswaCount' => $mahasiswaCount,
            'kategoriCount' => $kategoriCount,
            'kampusCount' => $kampusCount,
        ]);
    }

    public function contact()
    {
        return view('Home/contact');
    }

    public function prestasi()
    {
        $keyword = $this->request->getVar('keyword');
        $currentPage = $this->request->getVar('page_prestasi') ? (int) $this->request->getVar('page_prestasi') : 1;
        $perPage = 5;

        if ($keyword) {
            $prestasi = $this->prestasiModel
                ->like('nama', $keyword)
                ->orLike('nim', $keyword)
                ->orLike('prodi', $keyword)
                ->orLike('kampus', $keyword)
                ->orLike('prestasi', $keyword)
                ->orLike('kegiatan', $keyword)
                ->orLike('tahun', $keyword)
                ->orLike('kategori', $keyword)
                ->orLike('tingkat', $keyword)
                ->paginate($perPage, 'prestasi', $currentPage);
        } else {
            $prestasi = $this->prestasiModel->paginate($perPage, 'prestasi', $currentPage);
        }

        return view('Home/prestasi', [
            'prestasi' => $prestasi,
            'pager' => $this->prestasiModel->pager,
            'keyword' => $keyword,
            'currentPage' => $currentPage,
            'perPage' => $perPage
        ]);
    }

    public function blog(int $id)
    {
        $prestasiModel = new PrestasiModel();

        $data['prestasi'] = $prestasiModel->find($id);
        return view('Home/blog', $data);
    }
}
