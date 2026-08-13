<?php
namespace App\Controllers;

class RakController extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            header('Location: /login'); exit;
        }
        if (session()->get('role') !== 'admin') {
            header('Location: /dashboard'); exit;
        }
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $data = [
            'title' => 'Penempatan Rak',
            'rak'   => $db->table('penempatan_rak r')
                ->select('r.*, t.kode_transaksi, t.status, p.nama_pelanggan')
                ->join('data_transaksi t', 't.id_transaksi = r.id_transaksi')
                ->join('data_pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
                ->whereNotIn('t.status', ['diambil'])
                ->orderBy('r.id_rak', 'DESC')
                ->get()->getResultArray(),
            'transaksi_aktif' => $db->table('data_transaksi t')
                ->select('t.id_transaksi, t.kode_transaksi, p.nama_pelanggan, t.status')
                ->join('data_pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
                ->whereIn('t.status', ['antri', 'diproses', 'selesai'])
                ->whereNotIn('t.id_transaksi', function($builder) {
                    return $builder->select('id_transaksi')->from('penempatan_rak');
                })
                ->get()->getResultArray(),
        ];
        return view('rak/index', $data);
    }

    public function simpan()
    {
        $db = \Config\Database::connect();

        $cek = $db->table('penempatan_rak')
            ->where('id_transaksi', $this->request->getPost('id_transaksi'))
            ->countAllResults();

        if ($cek > 0) {
            return redirect()->to('/rak')->with('error', 'Transaksi ini sudah punya rak!');
        }

        $db->table('penempatan_rak')->insert([
            'id_transaksi' => $this->request->getPost('id_transaksi'),
            'nomor_rak'    => $this->request->getPost('nomor_rak'),
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/rak')->with('sukses', 'Penempatan rak berhasil disimpan!');
    }

    public function hapus($id)
    {
        $db = \Config\Database::connect();
        $db->table('penempatan_rak')->where('id_rak', $id)->delete();
        return redirect()->to('/rak')->with('sukses', 'Data rak berhasil dihapus!');
    }
}