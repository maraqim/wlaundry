<?php
// app/Models/PelangganModel.php
namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table      = 'data_pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $allowedFields = ['nama_pelanggan', 'alamat', 'no_telp'];

    // Ambil semua pelanggan, urutkan dari terbaru
    public function getAllPelanggan()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    // Cari pelanggan berdasarkan nama atau no_telp
    public function cariPelanggan($keyword)
    {
        return $this->like('nama_pelanggan', $keyword)
                    ->orLike('no_telp', $keyword)
                    ->findAll();
    }
}
