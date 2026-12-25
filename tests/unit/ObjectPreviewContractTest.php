<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectPreviewContractTest extends CIUnitTestCase
{
    public function testPreviewIsPermissionProtectedActiveOnlyAndUsesPublicRenderer(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/PageEditor.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');

        $this->assertStringContainsString('public function objectPreview(int $objectId)', $controller);
        $this->assertStringContainsString("->where('oi.status', 'active')", $controller);
        $this->assertStringContainsString("new \\App\\Libraries\\Pages\\PublicObjectRenderer()", $controller);
        $this->assertStringContainsString("'html' => \$html", $controller);
        $this->assertStringContainsString('object-preview/(:num)', $routes);
        $this->assertStringContainsString('permission:page_blocks.view', $routes);
    }
}
