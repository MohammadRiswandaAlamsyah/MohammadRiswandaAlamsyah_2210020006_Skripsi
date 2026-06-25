<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserSistemModel;
use CodeIgniter\HTTP\ResponseInterface;

class UserSistem extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function auth()
    {
        $model = new UserSistemModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model
            ->where('username', $username)
            ->where('password', $password)
            ->first();

        if ($user) {

            session()->set([
                'logged_in' => true,
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'jabatan' => $user['jabatan']
            ]);

            return redirect()->to('/home');
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
