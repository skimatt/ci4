<?php

namespace App\Controllers;

use App\Models\StatistikModel;
use CodeIgniter\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;

class StatistikController extends BaseController
{
    protected $statistikModel;

    public function __construct()
    {
        $this->statistikModel = new StatistikModel();
        helper(['url', 'id']);
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['statistik']        = $this->statistikModel->orderBy('tanggal', 'DESC')->findAll();
        
        // Hitung total untuk Summary Card
        $data['total_pengguna']   = array_sum(array_column($data['statistik'], 'total_pengguna'));
        $data['total_produk']     = array_sum(array_column($data['statistik'], 'total_produk'));
        $data['total_transaksi']  = array_sum(array_column($data['statistik'], 'total_transaksi'));
        $data['total_pendapatan'] = array_sum(array_column($data['statistik'], 'total_pendapatan'));

        return view('statistik/index', $data);
    }

    public function generatePdf()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['statistik']        = $this->statistikModel->orderBy('tanggal', 'DESC')->findAll();
        $data['total_pengguna']   = array_sum(array_column($data['statistik'], 'total_pengguna'));
        $data['total_produk']     = array_sum(array_column($data['statistik'], 'total_produk'));
        $data['total_transaksi']  = array_sum(array_column($data['statistik'], 'total_transaksi'));
        $data['total_pendapatan'] = array_sum(array_column($data['statistik'], 'total_pendapatan'));

        // Render view ke dalam format HTML untuk PDF
        $html = view('statistik/pdf_view', $data);

        // Pengaturan Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        
        // Ukuran Kertas A4 dengan Orientasi Landscape agar lebar dan luas
        $dompdf->setPaper('A4', 'landscape');

        // Render PDF ke browser
        $dompdf->render();
        $dompdf->stream('Laporan-Statistik-' . date('Y-m-d') . '.pdf', [
            'Attachment' => false // false = Tampilkan di browser, true = Langsung download
        ]);
    }
}