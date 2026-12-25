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
        $this->assertTrue(class_exists(\\App\\Controllers\\Admin::class));
        $this->assertFileExists(ROOTPATH . 'app/Views/layouts/admin_shell.php');
        $this->assertFileExists(ROOTPATH . 'app/Views/admin/dashboard_content.php');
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
        foreach (['/admin/users', '/admin/users/new', '/admin/roles', '/admin/audit', '/admin/pages', '/admin/pages/new', '/admin/pages/trash', '/admin/pages/1/editor'] as $uri) {
            $response = $this->get($uri)->response();

            $this->assertSame(302, $response->getStatusCode(), $uri);
            $this->assertStringContainsString('/login', $response->getHeaderLine('Location'), $uri);
        }
    }
}
