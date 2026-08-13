<?php
namespace App\Controllers;

use App\Models\PelangganModel;

class PelangganController extends BaseController
{
    private $model;

    public function __construct()
    {
        if (!session()->get('logged_in')) {
            header('Location: /login'); exit;
        }
        if (session()->get('role') !== 'admin') {
            header('Location: /dashboard'); exit;
        }
        $this->model = new PelangganModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('cari');
        $data = [
            'title'     => 'Data Pelanggan',
            'pelanggan' => $keyword
                ? $this->model->cariPelanggan($keyword)
                : $this->model->getAllPelanggan(),
            'keyword'   => $keyword,
        ];
        return view('pelanggan/index', $data);
    }

    public function tambah()
    {
        return view('pelanggan/form', ['title' => 'Tambah Pelanggan', 'pelanggan' => null]);
    }

    public function simpan()
    {
        $rules = [
            'nama_pelanggan' => 'required|min_length[3]',
            'no_telp'        => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat'         => $this->request->getPost('alamat'),
            'no_telp'        => $this->request->getPost('no_telp'),
        ]);

        return redirect()->to('/pelanggan')->with('sukses', 'Pelanggan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Pelanggan',
            'pelanggan' => $this->model->find($id),
        ];
        return view('pelanggan/form', $data);
    }

    public function update($id)
    {
        $this->model->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat'         => $this->request->getPost('alamat'),
            'no_telp'        => $this->request->getPost('no_telp'),
        ]);
        return redirect()->to('/pelanggan')->with('sukses', 'Data pelanggan berhasil diupdate!');
    }

    public function hapus($id)
    {
        $db = \Config\Database::connect();

        $cekAktif = $db->table('data_transaksi')
            ->whereIn('status', ['antri', 'diproses', 'selesai'])
            ->where('id_pelanggan', $id)
            ->countAllResults();

        if ($cekAktif > 0) {
            return redirect()->to('/pelanggan')
                ->with('error', 'Pelanggan tidak bisa dihapus karena masih ada ' . $cekAktif . ' transaksi aktif!');
        }

        $transaksiIds = $db->table('data_transaksi')
            ->select('id_transaksi')
            ->where('id_pelanggan', $id)
            ->get()->getResultArray();

        foreach ($transaksiIds as $t) {
            $db->table('detail_laundry')->where('id_transaksi', $t['id_transaksi'])->delete();
            $db->table('penempatan_rak')->where('id_transaksi', $t['id_transaksi'])->delete();
        }

        $db->table('data_transaksi')->where('id_pelanggan', $id)->delete();
        $this->model->delete($id);

        return redirect()->to('/pelanggan')->with('sukses', 'Pelanggan dan riwayat transaksinya berhasil dihapus!');
    }
}