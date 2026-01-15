<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function doLogin()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah');
        }

        if ($user['is_approved'] == 0) {
            return redirect()->back()->with('error', 'Akun belum disetujui admin');
        }

        // set session
        session()->set([
            'user_id' => $user['id'],
            'name'    => $user['name'],
            'role'    => $user['role'],
            'logged_in' => true,
        ]);

        return redirect()->to('/dashboard');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function doRegister()
    {
        $userModel = new UserModel();

        $role = $this->request->getPost('role');

        // whitelist role (AMAN)
        if (!in_array($role, ['guru', 'kepala_sekolah'])) {
            return redirect()->back()->with('error', 'Role tidak valid');
        }

        $data = [
            'name'         => $this->request->getPost('name'),
            'email'        => $this->request->getPost('email'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $role,
            'is_approved'  => 0, // WAJIB approval admin
            'created_at'   => date('Y-m-d H:i:s'),
        ];

        $userModel->insert($data);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil, tunggu persetujuan admin');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
