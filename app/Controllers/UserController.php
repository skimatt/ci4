<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['users'] = $this->userModel->findAll();
        return view('users/index', $data);
    }

    public function create()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        return view('users/create');
    }

    public function store()
    {
        $validation =  \Config\Services::validation();
        
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,customer,staff]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getVar('role'),
            'is_active'=> $this->request->getVar('is_active') ?? 1,
        ]);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($encoded_id)
{
    $id = decode_id($encoded_id);
    
    if ($id === null) {
        return redirect()->to('/users')->with('error', 'ID tidak valid.');
    }

    $data['user'] = $this->userModel->find($id);
    if (empty($data['user'])) {
        return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
    }
    
    return view('users/edit', $data);
}

    public function update($encoded_id)
{
    $id = decode_id($encoded_id);

    if ($id === null) {
        return redirect()->to('/users')->with('error', 'ID tidak valid.');
    }
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email',
            'role'     => 'required|in_list[admin,customer,staff]',
        ];

        // Jika password diisi, lakukan validasi password
        if ($this->request->getVar('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
            'role'     => $this->request->getVar('role'),
            'is_active'=> $this->request->getVar('is_active') ?? 0,
        ];

        if ($this->request->getVar('password')) {
            $data['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($encoded_id)
{
    $id = decode_id($encoded_id);

    if ($id === null) {
        return redirect()->to('/users')->with('error', 'ID tidak valid.');
    }

    $this->userModel->delete($id);
    return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus.');
}
}