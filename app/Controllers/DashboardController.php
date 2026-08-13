<?php
namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PelangganModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $statistik = [
            'total_hari_ini' => $db->query(
                "SELECT COUNT(*) as jumlah FROM data_transaksi WHERE DATE(tgl_masuk) = CURDATE()"
            )->getRowArray()['jumlah'] ?? 0,

            'antri' => $db->query(
                "SELECT COUNT(*) as jumlah FROM data_transaksi WHERE status = 'antri'"
            )->getRowArray()['jumlah'] ?? 0,

            'diproses' => $db->query(
                "SELECT COUNT(*) as jumlah FROM data_transaksi WHERE status = 'diproses'"
            )->getRowArray()['jumlah'] ?? 0,

            'selesai' => $db->query(
                "SELECT COUNT(*) as jumlah FROM data_transaksi WHERE status = 'selesai'"
            )->getRowArray()['jumlah'] ?? 0,

            'pendapatan_bulan' => $db->query(
                "SELECT SUM(total_harga) as total FROM data_transaksi 
                 WHERE MONTH(tgl_masuk) = MONTH(CURDATE()) 
                 AND YEAR(tgl_masuk) = YEAR(CURDATE())"
            )->getRowArray()['total'] ?? 0,
        ];

        $transaksiModel = new TransaksiModel();
        $pelangganModel = new PelangganModel();

        $data = [
            'title'             => 'Dashboard',
            'statistik'         => $statistik,
            'total_pelanggan'   => $pelangganModel->countAll(),
            'transaksi_terbaru' => $transaksiModel->getAllTransaksi(),
        ];

        // Tampilkan view berbeda berdasarkan role
        if (session('role') == 'pemilik') {
            return view('dashboard/pemilik', $data);
        } else {
            return view('dashboard/index', $data);
        }
    }
}