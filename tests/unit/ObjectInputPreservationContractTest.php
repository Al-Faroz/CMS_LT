<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectInputPreservationContractTest extends CIUnitTestCase
{
    public function testEveryBackRedirectInObjectSavePreservesSubmittedInput(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $start = strpos($source, ' public function save(');
        $end = strpos($source, ' public function changeStatus(', $start + 1);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $method = substr($source, $start, $end - $start);

        preg_match_all('/redirect\(\)->back\(\)/', $method, $redirects);
        preg_match_all('/redirect\(\)->back\(\)->withInput\(\)/', $method, $preserved);

        $this->assertCount(14, $redirects[0], 'All form-return paths in Object save must be counted.');
        $this->assertCount(14, $preserved[0], 'Every validation, conflict, and write-failure return must preserve submitted input.');
    }

    public function testFormRestoresSubmittedConfigurationAfterValidationFailure(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("\$oldConfigJson = old('config_json');", $view);
        $this->assertStringContainsString('json_decode($oldConfigJson, true)', $view);
        $this->assertStringContainsString('$decodedOldConfig === [] || ! array_is_list($decodedOldConfig)', $view);
        $this->assertStringContainsString('$configData = $decodedOldConfig;', $view);
    }

    public function testFormPreservesSubmittedIdentityAndWorkspaceStep(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("old('name', \$object['name'] ?? '')", $view);
        $this->assertStringContainsString("old('object_type_id', \$object['object_type_id'] ?? '')", $view);
        $this->assertStringContainsString("old('workspace_step', 'settings')", $view);
        $this->assertStringContainsString('name="config_json"', $view);
    }
}
