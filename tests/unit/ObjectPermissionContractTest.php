<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectPermissionContractTest extends CIUnitTestCase
{
    public function testEveryObjectEndpointDeclaresItsServerSidePermission(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');

        $expected = [
            "'objects', 'Objects::index', ['filter' => 'permission:objects.view']",
            "'objects/trash', 'Objects::trash', ['filter' => 'permission:objects.view']",
            "'objects/new', 'Objects::createForm', ['filter' => 'permission:objects.create']",
            "'objects', 'Objects::save', ['filter' => 'permission:objects.create']",
            "'objects/(:num)/edit', 'Objects::edit/$1', ['filter' => 'permission:objects.update']",
            "'objects/(:num)', 'Objects::save/$1', ['filter' => 'permission:objects.update']",
            "'objects/(:num)/status', 'Objects::changeStatus/$1', ['filter' => 'permission:objects.update']",
            "'objects/(:num)/delete', 'Objects::delete/$1', ['filter' => 'permission:objects.delete']",
            "'objects/(:num)/restore', 'Objects::restore/$1', ['filter' => 'permission:objects.restore']",
            "'objects/(:num)/purge', 'Objects::purge/$1', ['filter' => 'permission:objects.purge']",
        ];

        foreach ($expected as $route) {
            $this->assertStringContainsString($route, $routes);
        }
    }

    public function testPermissionFilterRejectsMissingPermissionAndReturnsForbidden(): void
    {
        $source = file_get_contents(APPPATH . 'Filters/RequirePermission.php');

        $this->assertStringContainsString("(new AuthService())->currentUser()", $source);
        $this->assertStringContainsString("\$permission === ''", $source);
        $this->assertStringContainsString("(new PermissionService())->allows(\$user['id'], \$permission)", $source);
        $this->assertStringContainsString("->setStatusCode(403)", $source);
    }

    public function testPermissionServiceRequiresActiveUserAndMatchingPermissionCode(): void
    {
        $source = file_get_contents(APPPATH . 'Libraries/Identity/PermissionService.php');

        $this->assertStringContainsString("->join('role_permissions rp'", $source);
        $this->assertStringContainsString("->join('permissions p'", $source);
        $this->assertStringContainsString("->where('u.is_active', 1)", $source);
        $this->assertStringContainsString("->where('p.code', \$permissionCode)", $source);
        $this->assertStringContainsString('->countAllResults() > 0', $source);
    }
}
