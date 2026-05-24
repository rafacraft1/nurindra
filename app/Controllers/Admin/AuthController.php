<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        // Jika sudah login, langsung ke dashboard
        if (session()->get('is_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/login');
    }

    public function process()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        // Validasi user dan hash password
        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'is_logged_in' => true,
                'user_id'      => $user['id'],
                'username'     => $user['username']
            ]);

            return redirect()->to('/admin/dashboard');
        }

        // Flash data untuk pesan error
        session()->setFlashdata('error', 'Username atau Password salah!');
        return redirect()->to('/admin/login');
    }

    public function logout()
    {
        // 1. Hapus spesifik key terlebih dahulu untuk menghindari file-locking delay
        session()->remove(['is_logged_in', 'user_id', 'username']);

        // 2. Hancurkan sisa session
        session()->destroy();

        // 3. Gunakan path relatif murni pada redirect untuk mempercepat routing CI4
        return redirect()->to('admin/login');
    }
}
