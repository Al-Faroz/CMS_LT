<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index(): string
    {
        return view('admin/index', [
            'displayName' => (string) session()->get('auth_display_name'),
            'roleCode' => (string) session()->get('auth_role_code'),
        ]);
    }
}
