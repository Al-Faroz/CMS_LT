<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function health(): ResponseInterface
    {
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'status' => 'ok',
                'app'    => 'CMS LT',
            ]);
    }
}
