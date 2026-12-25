<?php

namespace App\Filters;

use App\Libraries\Identity\AuthService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RequireAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = (new AuthService())->currentUser();

        if ($user === null) {
            return redirect()->to(site_url('login'));
        }

        session()->set([
            'auth_role_code' => $user['role_code'],
            'auth_display_name' => $user['display_name'],
            'auth_username' => $user['username'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
