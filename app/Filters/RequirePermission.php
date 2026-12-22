<?php

namespace App\Filters;

use App\Libraries\Identity\AuthService;
use App\Libraries\Identity\PermissionService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RequirePermission implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = (new AuthService())->currentUser();

        if ($user === null) {
            return redirect()->to(site_url('login'));
        }

        $permission = $arguments[0] ?? '';

        if ($permission === '' || ! (new PermissionService())->allows($user['id'], $permission)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
