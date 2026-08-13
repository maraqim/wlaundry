<?php
// app/Controllers/AuthController.php
namespace App\Controllers;

use App\Models\AdminModel;

class AuthController extends BaseController
{
    // Tampilkan halaman login
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    // Proses form login
    public function prosesLogin()
    {
        $model    = new AdminModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input tidak boleh kosong
        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username dan password wajib diisi!');
        }

        // Cari user di database
        $user = $model->cekLogin($username);

        // Cek apakah user ditemukan & password cocok
        if ($user && password_verify($password, $user['password'])) {
            // Simpan data ke session
            session()->set([
                'logged_in'  => true,
                'id_admin'   => $user['id_admin'],
                'nama_admin' => $user['nama_admin'],
                'role'       => $user['role'],
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau password salah!');
    }

    // Logout: hapus session
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
