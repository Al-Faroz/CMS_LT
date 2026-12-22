<?php

namespace App\Controllers;

use App\Libraries\Identity\AuthService;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form', 'url']);

        if (session()->has('auth_user_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('auth/login', ['error' => null]);
    }

    public function attempt(): RedirectResponse|string
    {
        helper(['form', 'url']);

        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        $bucket = 'cms-login-' . hash('sha256', strtolower($identity) . '|' . $this->request->getIPAddress());
        $throttler = service('throttler');

        if (! $throttler->check($bucket, 5, 900)) {
            return view('auth/login', [
                'error' => 'Terlalu banyak percobaan. Silakan coba kembali beberapa saat lagi.',
            ]);
        }

        $user = (new AuthService())->attempt($identity, $password);

        if ($user === null) {
            return view('auth/login', [
                'error' => 'Username/email atau kata sandi tidak sesuai.',
            ]);
        }

        session()->regenerate(true);
        session()->set('auth_user_id', $user['id']);

        return redirect()->to(site_url('admin'));
    }

    public function logout(): RedirectResponse
    {
        (new AuthService())->signOut();

        return redirect()->to(site_url('login'));
    }
}
