<?php

namespace App\Controllers;

use App\Models\LoginModel;

class Login extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function process()
    {
        $users = new LoginModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $dataUser = $users->where([
            'username' => $username,
        ])->first();

        if ($dataUser) {
            log_message('info', 'User found: ' . $username . ', Status: ' . $dataUser->status);

            // Cek status user apakah aktif (1) atau tidak aktif (2)
            if ($dataUser->status != 1) {
                log_message('info', 'Login blocked - User status is not active');
                session()->setFlashdata('error', 'Login Gagal ! Akun anda sedang dinonaktifkan!');
                return redirect()->back();
            }

            if (password_verify($password, $dataUser->password)) {
                log_message('info', 'Login successful for user: ' . $username);
                session()->set([
                    'user_id' => $dataUser->user_id,
                    'username' => $dataUser->username,
                    'name' => $dataUser->full_name,
                    'role' => $dataUser->role,
                    'logged_in' => TRUE
                ]);
                log_message('info', 'Session set successfully. Redirecting to dashboard...');
                log_message('info', 'Session data: ' . json_encode(session()->get()));
                return redirect()->to(base_url('dashboard'));
            } else {
                session()->setFlashdata('error', 'Username & Password Salah');
                return redirect()->back();
            }
        } else {
            session()->setFlashdata('error', 'Username & Password Salah');
            return redirect()->back();
        }
    }

    function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
