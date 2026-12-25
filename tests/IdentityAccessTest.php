<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use App\Libraries\Identity\AuditLogger;

/**
 * @internal
 */
final class IdentityAccessTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testAuditStorageFailureDoesNotThrowIntoAuthenticationFlow(): void
    {
        // The isolated CI test database has no audit_logs table by default.
        try {
            (new AuditLogger())->record('auth.logout', 'user', 1, 'Logout test.');
        } catch (\Throwable $exception) {
            $this->fail('Audit storage failure escaped AuditLogger: ' . $exception->getMessage());
        }
        $this->assertTrue(true);
    }

    public function testLoginPageIsPublicAndRendersForm(): void
    {
        $result = $this->get('/login');
        $response = $result->response();

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('name="identity"', $response->getBody());
        $this->assertStringContainsString('name="password"', $response->getBody());
        $this->assertStringContainsString('csrf', strtolower($response->getBody()));
    }

    public function testManagementShellAndDashboardControllerArePresent(): void
    {
        $this->assertTrue(class_exists(\App\Controllers\Admin::class));
        $this->assertFileExists(ROOTPATH . 'app/Views/layouts/admin_shell.php');
        $this->assertFileExists(ROOTPATH . 'app/Views/admin/dashboard_content.php');
    }


    public function testManagementModuleViewsFollowSharedShellFragmentContract(): void
    {
        $views = [
            'admin/dashboard_content.php',
            'navigation/index.php',
            'objects/index.php',
            'objects/form.php',
            'navigation/form.php',
            'navigation/trash.php',
            'pages/index.php',
            'pages/form.php',
            'users/index.php',
            'users/form.php',
            'users/roles.php',
            'audit/index.php',
            'settings/index.php',
        ];

        foreach ($views as $view) {
            $path = ROOTPATH . 'app/Views/' . $view;
            $this->assertFileExists($path, $view);
            $content = file_get_contents($path);
            $this->assertIsString($content, $view);
            $this->assertStringContainsString('class="admin-module', $content, $view);
            $this->assertDoesNotMatchRegularExpression('/<!doctype|<html(?:\\s|>)|<head(?:\\s|>)|<body(?:\\s|>)/i', $content, $view);
        }

        $this->assertFileDoesNotExist(ROOTPATH . 'app/Views/admin/index.php');
    }

    public function testAdminEntryRedirectsUnauthenticatedVisitorToLogin(): void
    {
        $result = $this->get('/admin');
        $response = $result->response();

        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('/login', $response->getHeaderLine('Location'));
    }


    public function testUserManagementRedirectsUnauthenticatedVisitorToLogin(): void
    {
        foreach (['/admin/users', '/admin/users/new', '/admin/roles', '/admin/audit', '/admin/pages', '/admin/pages/new', '/admin/pages/trash', '/admin/pages/1/editor', '/admin/navigation', '/admin/navigation/trash', '/admin/navigation/new/menu', '/admin/objects', '/admin/objects/trash', '/admin/objects/new'] as $uri) {
            $response = $this->get($uri)->response();

            $this->assertSame(302, $response->getStatusCode(), $uri);
            $this->assertStringContainsString('/login', $response->getHeaderLine('Location'), $uri);
        }
    }
    
    public function testNavigationDragDropAndPublicRendererAreWired(): void
    {
        $navigationView = file_get_contents(ROOTPATH . 'app/Views/navigation/index.php');
        $this->assertStringContainsString('sortablejs@1.15.6', $navigationView);
        $this->assertStringContainsString("site_url('admin/navigation/tree')", $navigationView);
        $this->assertStringContainsString('tree_payload', $navigationView);
        $this->assertStringNotContainsString('id="save-tree" disabled', $navigationView);
        $this->assertTrue(class_exists('App\Controllers\PublicPages'));
        $this->assertFileExists(ROOTPATH . 'app/Views/public/page.php');
        $routes = file_get_contents(ROOTPATH . 'app/Config/Routes.php');
        $this->assertStringContainsString("PublicPages::home", $routes);
        $this->assertStringContainsString("PublicPages::show/$1", $routes);
    }

    public function testPageEditorObjectPlacementAndPublicRendererAreWired(): void
    {
        $controller = file_get_contents(ROOTPATH . 'app/Controllers/PageEditor.php');
        $editor = file_get_contents(ROOTPATH . 'app/Views/pages/editor.php');
        $renderer = file_get_contents(ROOTPATH . 'app/Controllers/PublicPages.php');
        $objectRenderer = file_get_contents(ROOTPATH . 'app/Libraries/Pages/PublicObjectRenderer.php');
        $sql = file_get_contents(ROOTPATH . 'database/sql/008_page_object_placement.sql');

        $this->assertStringContainsString('objectReference', $controller);
        $this->assertStringContainsString('page_block_object_refs', $controller);
        $this->assertStringContainsString('id="add-object"', $editor);
        $this->assertStringContainsString('ObjectReferenceTool', $editor);
        $this->assertStringContainsString('PublicObjectRenderer', $renderer);
        $this->assertStringContainsString("->where('oi.status', 'active')", $controller);
        $this->assertStringContainsString('html_embed', $objectRenderer);
        $this->assertStringContainsString('objectReference', $sql);
    }

}
