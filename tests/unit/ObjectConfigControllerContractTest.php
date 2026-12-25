<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectConfigControllerContractTest extends CIUnitTestCase
{
    public function testSaveAndActivationUseServerSideObjectConfigValidator(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString('validate($type[\'code\'],$config,$old!==null&&$old[\'status\']===\'active\')', $controller);
        $this->assertStringContainsString('validate((string)$type[\'code\'],$config,true)', $controller);
        $this->assertStringContainsString("config_version", $controller);
    }

    public function testHtmlEmbedIsSanitizedBeforePersistenceAndActivation(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString('new RichTextSanitizer()', $controller);
        $this->assertStringContainsString('if($type[\'code\']===\'html_embed\')', $controller);
        $this->assertStringContainsString('Konten HTML tidak valid setelah sanitasi', $controller);
    }

    public function testObjectFormRestoresSubmittedConfigAfterValidationFailure(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("old('config_json')", $view);
        $this->assertStringContainsString('$configData = $decodedOldConfig;', $view);
    }
}
