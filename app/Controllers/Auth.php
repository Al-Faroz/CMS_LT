<?php

namespace App\Controllers;

use App\Libraries\Identity\AuditLogger;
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

        return view('auth/login', ['error' => null, 'identity' => '']);
    }

    public function attempt(): RedirectResponse|string
    {
        helper(['form', 'url']);

        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        $throttler = service('throttler');
        $identityBucket = 'cms-login-identity-' . hash('sha256', strtolower($identity));
        $addressBucket = 'cms-login-address-' . hash('sha256', $this->request->getIPAddress());

        $identityAllowed = $throttler->check($identityBucket, 5, 900);
        $addressAllowed = $throttler->check($addressBucket, 20, 900);

        if (! $identityAllowed || ! $addressAllowed) {
            return view('auth/login', [
                'error' => 'Terlalu banyak percobaan. Silakan coba kembali beberapa saat lagi.',
                'identity' => $identity,
            ]);
        }

        $user = (new AuthService())->attempt($identity, $password);

        if ($user === null) {
            (new AuditLogger())->record('auth.login_failed', 'session', null, 'Percobaan login gagal.', ['identity' => mb_substr($identity, 0, 190)], null, $identity !== '' ? $identity : 'unknown');
            return view('auth/login', [
                'error' => 'Username/email atau kata sandi tidak sesuai.',
                'identity' => $identity,
            ]);
        }

        session()->regenerate(true);
        session()->set(['auth_user_id' => $user['id'], 'auth_username' => $user['username']]);
        (new AuditLogger())->record('auth.login_success', 'user', (int) $user['id'], 'Login berhasil.', [], (int) $user['id'], $user['username']);

        return redirect()->to(site_url('admin'));
    }

    public function logout(): RedirectResponse
    {
        $userId = (int) session()->get('auth_user_id');
        $username = (string) (session()->get('auth_username') ?? 'unknown');
        (new AuditLogger())->record('auth.logout', 'user', $userId ?: null, 'Logout berhasil.', [], $userId ?: null, $username);
        (new AuthService())->signOut();

        return redirect()->to(site_url('login'));
    }
}
