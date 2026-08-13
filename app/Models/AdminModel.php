<?php
// app/Models/AdminModel.php
namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table      = 'data_admin';
    protected $primaryKey = 'id_admin';

    // Kolom yang boleh diisi (mass assignment)
    protected $allowedFields = ['nama_admin', 'username', 'password', 'role'];

    // Cek login: cari user berdasarkan username
    public function cekLogin($username)
    {
        return $this->where('username', $username)->first();
    }
}
