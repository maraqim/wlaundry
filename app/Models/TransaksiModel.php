<?php
// app/Models/TransaksiModel.php
namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table      = 'data_transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $allowedFields = [
        'kode_transaksi', 'id_pelanggan', 'tgl_masuk',
        'tgl_ambil', 'total_harga', 'status', 'id_admin'
    ];

    // Ambil semua transaksi beserta nama pelanggan (JOIN)
    public function getAllTransaksi()
    {
        return $this->db->table('data_transaksi t')
            ->select('t.*, p.nama_pelanggan, p.no_telp')
            ->join('data_pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
            ->orderBy('t.created_at', 'DESC')
            ->get()->getResultArray();
    }

    // Ambil detail 1 transaksi + pelanggan + detail_laundry
    public function getDetailTransaksi($id)
    {
        $transaksi = $this->db->table('data_transaksi t')
            ->select('t.*, p.nama_pelanggan, p.alamat, p.no_telp')
            ->join('data_pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
            ->where('t.id_transaksi', $id)
            ->get()->getRowArray();

        if ($transaksi) {
            $transaksi['detail'] = $this->db->table('detail_laundry')
                ->where('id_transaksi', $id)
                ->get()->getResultArray();
        }
        return $transaksi;
    }

    // Generate kode transaksi otomatis: TRX-YYYYXXXX
    public function generateKode()
    {
        $tahun = date('Y');
        $last  = $this->db->table('data_transaksi')
            ->like('kode_transaksi', "TRX-{$tahun}", 'after')
            ->orderBy('id_transaksi', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if ($last) {
            $lastNum = (int) substr($last['kode_transaksi'], -4);
            $newNum  = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNum = '0001';
        }
        return "TRX-{$tahun}{$newNum}";
    }

    // Hitung statistik untuk dashboard
    public function getStatistik()
    {
        return [
            'total_hari_ini'  => $this->where('tgl_masuk', date('Y-m-d'))->countAllResults(false),
            'antri'           => $this->where('status', 'antri')->countAllResults(false),
            'diproses'        => $this->where('status', 'diproses')->countAllResults(false),
            'selesai'         => $this->where('status', 'selesai')->countAllResults(false),
            'pendapatan_bulan'=> $this->db->table('data_transaksi')
                                    ->selectSum('total_harga')
                                    ->where('MONTH(tgl_masuk)', date('m'))
                                    ->where('YEAR(tgl_masuk)', date('Y'))
                                    ->get()->getRowArray()['total_harga'] ?? 0,
        ];
    }
}
