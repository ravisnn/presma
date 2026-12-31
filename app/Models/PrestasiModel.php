<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{

    protected $table = 'prestasi';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nama', 'nim', 'prodi', 'kampus', 'prestasi', 'kegiatan', 'tahun', 'kategori', 'tingkat', 'judul', 'isi', 'gambar', 'nomor'];

    protected $useTimestamps = false;

    public function editData(int|string $id, mixed $nama, mixed $nim, mixed $prodi, mixed $kampus, mixed $prestasi, mixed $kegiatan, mixed $tahun, mixed $kategori, mixed $tingkat, mixed $judul, mixed $isi, mixed $gambar): bool
    {
        // Lakukan update data berdasarkan ID
        $data = [
            'nama' => $nama,
            'nim' => $nim,
            'prodi' => $prodi,
            'kampus' => $kampus,
            'prestasi' => $prestasi,
            'kegiatan' => $kegiatan,
            'tahun' => $tahun,
            'kategori' => $kategori,
            'tingkat' => $tingkat,
            'judul' => $judul,
            'isi' => $isi,
            'gambar' => $gambar,
        ];

        // Jalankan query update
        $result = $this->db->table($this->table)
            ->where('id', $id)
            ->update($data);

        return (bool) $result;
    }

    public function deletePrestasi(int|string $id): bool
    {
        return (bool) $this->delete($id);
    }
}
