<?php
namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PelangganModel;

class TransaksiController extends BaseController
{
    private $model;
    private $pelangganModel;

    public function __construct()
    {
        if (!session()->get('logged_in')) {
            header('Location: /login'); exit;
        }
        if (session()->get('role') !== 'admin') {
            header('Location: /dashboard'); exit;
        }
        $this->model          = new TransaksiModel();
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $db     = \Config\Database::connect();
        $status = $this->request->getGet('status');

        $builder = $db->table('data_transaksi t')
            ->select('t.*, p.nama_pelanggan, p.no_telp')
            ->join('data_pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
            ->orderBy('t.created_at', 'DESC');

        if (!empty($status)) {
            $builder->where('t.status', $status);
        }

        $data = [
            'title'        => 'Data Transaksi',
            'transaksi'    => $builder->get()->getResultArray(),
            'status_aktif' => $status,
        ];
        return view('transaksi/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title'     => 'Input Barang Masuk',
            'pelanggan' => $this->pelangganModel->getAllPelanggan(),
            'kode_baru' => $this->model->generateKode(),
        ];
        return view('transaksi/form', $data);
    }

    public function simpan()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $jenisArr = $this->request->getPost('jenis_laundry');
        $beratArr = $this->request->getPost('berat');
        $hargaArr = $this->request->getPost('harga_per_kg');
        $total    = 0;

        foreach ($beratArr as $i => $berat) {
            $total += (float)$berat * (float)$hargaArr[$i];
        }

        $idTransaksi = $this->model->insert([
            'kode_transaksi' => $this->request->getPost('kode_transaksi'),
            'id_pelanggan'   => $this->request->getPost('id_pelanggan'),
            'tgl_masuk'      => $this->request->getPost('tgl_masuk'),
            'total_harga'    => $total,
            'status'         => 'antri',
            'id_admin'       => session()->get('id_admin'),
        ]);

        foreach ($jenisArr as $i => $jenis) {
            $subtotal = (float)$beratArr[$i] * (float)$hargaArr[$i];
            $db->table('detail_laundry')->insert([
                'id_transaksi'  => $idTransaksi,
                'jenis_laundry' => $jenis,
                'berat'         => $beratArr[$i],
                'harga_per_kg'  => $hargaArr[$i],
                'subtotal'      => $subtotal,
            ]);
        }

        $db->transComplete();
        return redirect()->to('/transaksi')->with('sukses', 'Barang masuk berhasil dicatat!');
    }

    public function detail($id)
    {
        $data = [
            'title'     => 'Detail Transaksi',
            'transaksi' => $this->model->getDetailTransaksi($id),
        ];
        return view('transaksi/detail', $data);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $this->model->update($id, ['status' => $status]);
        return redirect()->back()->with('sukses', 'Status berhasil diupdate!');
    }

    public function konfirmasi($id)
    {
        $this->model->update($id, [
            'status'    => 'diambil',
            'tgl_ambil' => date('Y-m-d'),
        ]);
        return redirect()->to('/transaksi')->with('sukses', 'Barang berhasil dikonfirmasi diambil!');
    }

    public function cetak($id)
    {
        $data = [
            'title'     => 'Nota Transaksi',
            'transaksi' => $this->model->getDetailTransaksi($id),
        ];
        return view('transaksi/nota', $data);
    }
}