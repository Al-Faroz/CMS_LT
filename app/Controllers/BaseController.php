<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }
    /**
     * Render an authenticated management page inside the shared CMS shell.
     *
     * @param array<string, mixed> $data
     */
    protected function renderAdmin(string $viewName, array $data, string $title, string $active): string
    {
        $permission = new \App\Libraries\Identity\PermissionService();
        $userId = (int) session()->get('auth_user_id');
        $candidates = [
            ['label' => 'Dashboard', 'url' => 'admin', 'permission' => 'dashboard.view', 'key' => 'dashboard'],
            ['label' => 'Halaman', 'url' => 'admin/pages', 'permission' => 'pages.view', 'key' => 'pages'],
            ['label' => 'Navigasi', 'url' => 'admin/navigation', 'permission' => 'navigation.view', 'key' => 'navigation'],
            ['label' => 'Object Library', 'url' => 'admin/objects', 'permission' => 'objects.view', 'key' => 'objects'],
            ['label' => 'Pengguna', 'url' => 'admin/users', 'permission' => 'accounts.view', 'key' => 'users'],
            ['label' => 'Hak Akses', 'url' => 'admin/roles', 'permission' => 'roles.manage', 'key' => 'roles'],
            ['label' => 'Audit Log', 'url' => 'admin/audit', 'permission' => 'audit.view', 'key' => 'audit'],
            ['label' => 'Pengaturan Sistem', 'url' => 'admin/settings', 'permission' => 'settings.manage', 'key' => 'settings'],
        ];
        $navigation = [];
        foreach ($candidates as $item) {
            if ($permission->allows($userId, $item['permission'])) {
                $navigation[] = $item;
            }
        }

        $permissionCodes = array_values(array_filter(array_unique(array_merge(array_column($candidates, 'permission'), ['pages.create', 'navigation.create', 'navigation.update', 'navigation.delete', 'navigation.restore', 'navigation.reorder', 'objects.create', 'objects.update', 'objects.delete', 'objects.restore', 'objects.purge'])), static fn (string $code): bool => $permission->allows($userId, $code)));
        $contentData = array_merge($data, [
            'permissionCodes' => $permissionCodes,
        ]);

        return view('layouts/admin_shell', [
            'pageTitle' => $title,
            'activeNavigation' => $active,
            'navigationItems' => $navigation,
            'displayName' => (string) session()->get('auth_display_name'),
            'roleCode' => (string) session()->get('auth_role_code'),
            'permissionCodes' => $permissionCodes,
            'content' => view($viewName, $contentData),
        ]);
    }

}
