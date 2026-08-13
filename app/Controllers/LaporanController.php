<?php
namespace App\Controllers;

class LaporanController extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            header('Location: /login'); exit;
        }
        if (session()->get('role') !== 'pemilik') {
            header('Location: /dashboard'); exit;
        }
    }

    public function index()
    {
        $bulan = date('m');
        $tahun = date('Y');
        $data  = [
            'title'     => 'Laporan Operasional',
            'bulan'     => $bulan,
            'tahun'     => $tahun,
            'laporan'   => $this->getLaporan($bulan, $tahun),
            'ringkasan' => $this->getRingkasan($bulan, $tahun),
        ];
        return view('laporan/index', $data);
    }

    public function filter()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');
        $data  = [
            'title'     => 'Laporan Operasional',
            'bulan'     => $bulan,
            'tahun'     => $tahun,
            'laporan'   => $this->getLaporan($bulan, $tahun),
            'ringkasan' => $this->getRingkasan($bulan, $tahun),
        ];
        return view('laporan/index', $data);
    }

    private function getLaporan($bulan, $tahun)
    {
        $db = \Config\Database::connect();
        return $db->table('data_transaksi t')
            ->select('t.*, p.nama_pelanggan, p.no_telp')
            ->join('data_pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
            ->where('MONTH(t.tgl_masuk)', $bulan)
            ->where('YEAR(t.tgl_masuk)', $tahun)
            ->orderBy('t.tgl_masuk', 'DESC')
            ->get()->getResultArray();
    }

    private function getRingkasan($bulan, $tahun)
    {
        $db     = \Config\Database::connect();
        $result = $db->table('data_transaksi')
            ->selectCount('id_transaksi', 'total_transaksi')
            ->selectSum('total_harga', 'total_pendapatan')
            ->where('MONTH(tgl_masuk)', $bulan)
            ->where('YEAR(tgl_masuk)', $tahun)
            ->get()->getRowArray();

        return [
            'total_transaksi'  => $result['total_transaksi'] ?? 0,
            'total_pendapatan' => $result['total_pendapatan'] ?? 0,
            'sudah_diambil'    => $db->table('data_transaksi')
                ->where('status', 'diambil')
                ->where('MONTH(tgl_masuk)', $bulan)
                ->where('YEAR(tgl_masuk)', $tahun)
                ->countAllResults(),
            'belum_diambil'    => $db->table('data_transaksi')
                ->whereIn('status', ['antri','diproses','selesai'])
                ->where('MONTH(tgl_masuk)', $bulan)
                ->where('YEAR(tgl_masuk)', $tahun)
                ->countAllResults(),
        ];
    }
}