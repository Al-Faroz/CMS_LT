<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectPreviewContractTest extends CIUnitTestCase
{
    public function testObjectPreviewIsReadOnlyAndUsesThePublicRenderer(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/PageEditor.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');

        $this->assertStringContainsString('public function objectPreview(int $objectId)', $controller);
        $this->assertStringContainsString("->where('oi.status', 'active')", $controller);
        $this->assertStringContainsString("->where('oi.deleted_at', null)", $controller);
        $this->assertStringContainsString("->where('ot.is_enabled', 1)", $controller);
        $this->assertStringContainsString("new \\App\\Libraries\\Pages\\PublicObjectRenderer()", $controller);
        $this->assertStringContainsString("'html' => $html", $controller);
        $this->assertStringContainsString("'empty' => $html === ''", $controller);
        $this->assertStringContainsString("PageEditor::objectPreview/$1", $routes);
        $this->assertStringContainsString("permission:page_blocks.view", $routes);
    }

    public function testObjectPreviewDoesNotMutateObjectOrPageData(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/PageEditor.php');
        $start = strpos($controller, 'public function objectPreview(int $objectId)');
        $end = strpos($controller, 'public function save(int $pageId)', $start);
        $preview = substr($controller, $start, $end - $start);

        $this->assertStringNotContainsString('->insert(', $preview);
        $this->assertStringNotContainsString('->update(', $preview);
        $this->assertStringNotContainsString('->delete(', $preview);
        $this->assertStringContainsString('setJSON(', $preview);
    }
}
