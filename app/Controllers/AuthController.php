<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function login()
    {
        //cek request dari form login
        if ($this->request->getMethod() === 'POST') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            //cek user di database
            $modelUser = new \App\Models\UserModel();
            $user = $modelUser->where('username', $username)->first();

            if ($user && password_verify($password, $user->password)) {
                session()->set([
                    'login' => true,
                    'username' => $user->username,
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role,
                ]);

                return redirect()->to('/');
            }
            session()->setFlashdata('error', 'Invalid username or password');
            return redirect()->back();
        }
        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

}
