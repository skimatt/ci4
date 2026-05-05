<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $detailTransaksiModel;
    protected $produkModel;
    protected $userModel;

    public function __construct()
    {
        $this->transaksiModel       = new TransaksiModel();
        $this->detailTransaksiModel = new DetailTransaksiModel();
        $this->produkModel          = new ProdukModel();
        $this->userModel            = new UserModel();
        
        helper(['form', 'url', 'id']);
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Ambil relasi data transaksi dengan user
        $db = \Config\Database::connect();
        $data['transaksi'] = $db->table('transaksi')
            ->select('transaksi.*, users.username')
            ->join('users', 'users.id = transaksi.user_id')
            ->orderBy('transaksi.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('transaksi/index', $data);
    }

    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['users'] = $this->userModel->where('is_active', 1)->findAll();
        $data['produk']= $this->produkModel->findAll();

        return view('transaksi/create', $data);
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $rules = [
            'user_id'    => 'required|numeric',
            'produk_id'  => 'required|numeric',
            'jumlah'     => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $user_id   = $this->request->getVar('user_id');
            $produk_id = $this->request->getVar('produk_id');
            $jumlah    = $this->request->getVar('jumlah');

            // Ambil data harga produk
            $produk = $this->produkModel->find($produk_id);
            if (!$produk || $produk['stok'] < $jumlah) {
                throw new \Exception('Stok produk tidak mencukupi atau produk tidak ditemukan.');
            }

            $harga_satuan = $produk['harga'];
            $total_harga  = $harga_satuan * $jumlah;
            $kode_trx     = 'TRX-' . time() . rand(100, 999);

            // Simpan Header Transaksi
            $this->transaksiModel->save([
                'user_id'        => $user_id,
                'kode_transaksi' => $kode_trx,
                'total_harga'    => $total_harga,
                'status'         => 'pending'
            ]);

            $transaksi_id = $this->transaksiModel->insertID();

            // Simpan Detail Transaksi
            $this->detailTransaksiModel->save([
                'transaksi_id' => $transaksi_id,
                'produk_id'    => $produk_id,
                'jumlah'       => $jumlah,
                'harga_satuan' => $harga_satuan,
                'subtotal'     => $total_harga
            ]);

            // Kurangi Stok Produk
            $sisa_stok = $produk['stok'] - $jumlah;
            $this->produkModel->update($produk_id, ['stok' => $sisa_stok]);

            $db->transCommit();
            return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil dibuat.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($encoded_id)
    {
        $id = decode_id($encoded_id);
        if ($id === null) {
            return redirect()->to('/transaksi')->with('error', 'ID tidak valid.');
        }

        $db = \Config\Database::connect();
        
        $data['transaksi'] = $db->table('transaksi')
            ->select('transaksi.*, users.username, users.email')
            ->join('users', 'users.id = transaksi.user_id')
            ->where('transaksi.id', $id)
            ->get()
            ->getRowArray();

        if (empty($data['transaksi'])) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        $data['detail'] = $db->table('detail_transaksi')
            ->select('detail_transaksi.*, produk.nama_produk')
            ->join('produk', 'produk.id = detail_transaksi.produk_id')
            ->where('detail_transaksi.transaksi_id', $id)
            ->get()
            ->getResultArray();

        return view('transaksi/show', $data);
    }

    public function delete($encoded_id)
    {
        $id = decode_id($encoded_id);
        if ($id === null) {
            return redirect()->to('/transaksi')->with('error', 'ID tidak valid.');
        }

        $this->transaksiModel->delete($id);
        return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil dihapus.');
    }
}