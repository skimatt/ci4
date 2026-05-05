<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();
        
        // Proteksi route jika belum login
        if (!$session->get('logged_in')) {
            return redirect()->to('/login')->with('msg', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
        }

        $data = [
            'user_name' => $session->get('username'),
            'user_role' => $session->get('role')
        ];

        return view('dashboard/index', $data);
    }
}