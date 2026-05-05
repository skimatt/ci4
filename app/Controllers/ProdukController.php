<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\Controller;

class ProdukController extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        helper(['form', 'url', 'id']);
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['produk'] = $this->produkModel->findAll();
        return view('produk/index', $data);
    }

    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return view('produk/create');
    }

    public function store()
    {
        $rules = [
            'nama_produk' => 'required|min_length[3]|max_length[150]',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = $this->request->getVar('nama_produk');
        $slug = url_title($nama, '-', true);

        $this->produkModel->save([
            'nama_produk' => $nama,
            'slug'        => $slug,
            'harga'       => $this->request->getVar('harga'),
            'stok'        => $this->request->getVar('stok'),
            'deskripsi'   => $this->request->getVar('deskripsi'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($encoded_id)
    {
        $id = decode_id($encoded_id);
        if ($id === null) {
            return redirect()->to('/produk')->with('error', 'ID tidak valid.');
        }

        $data['produk'] = $this->produkModel->find($id);
        if (empty($data['produk'])) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        return view('produk/edit', $data);
    }

    public function update($encoded_id)
    {
        $id = decode_id($encoded_id);
        if ($id === null) {
            return redirect()->to('/produk')->with('error', 'ID tidak valid.');
        }

        $rules = [
            'nama_produk' => 'required|min_length[3]|max_length[150]',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = $this->request->getVar('nama_produk');
        $slug = url_title($nama, '-', true);

        $this->produkModel->update($id, [
            'nama_produk' => $nama,
            'slug'        => $slug,
            'harga'       => $this->request->getVar('harga'),
            'stok'        => $this->request->getVar('stok'),
            'deskripsi'   => $this->request->getVar('deskripsi'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($encoded_id)
    {
        $id = decode_id($encoded_id);
        if ($id === null) {
            return redirect()->to('/produk')->with('error', 'ID tidak valid.');
        }

        $this->produkModel->delete($id);
        return redirect()->to('/produk')->with('success', 'Produk berhasil dihapus.');
    }
}