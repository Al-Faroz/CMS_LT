<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectWorkspaceContractTest extends CIUnitTestCase
{
    public function testWorkspaceImplementsThreeOneStepAndElevenTwoStepTypes(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString("const twoStepTypes=['datatable','chart','statistic','calendar','google_drive_album','faq','document_library','video_gallery','announcement','testimonial','card_collection']", $view);
        $this->assertStringContainsString("['cta_button','internal_embed','html_embed']", $controller);
        $this->assertStringContainsString('Pengaturan Object', $view);
        $this->assertStringContainsString('Kelola Data', $view);
    }

    public function testExternalCollectionSchemaClosesOnlyItsDefinitionArray(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("['image_url','Thumbnail video (opsional)','url']]}};", $view);
        $this->assertStringNotContainsString("['image_url','Thumbnail video (opsional)','url']]}}};", $view);
    }

    public function testWorkspaceStepIsReadAndValidatedOnServer(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString('$this->request->getGet(\'step\')', $controller);
        $this->assertStringContainsString('$this->request->getPost(\'workspace_step\')', $controller);
        $this->assertStringContainsString('in_array($step,[\'settings\',\'data\'],true)', $controller);
    }

    public function testTwoStepCreationPersistsDraftThenRedirectsToDataWorkspace(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString('[\'status\'=>\'draft\',\'created_by\'=>$uid,\'config_version\'=>1]', $controller);
        $this->assertStringContainsString('site_url(\'admin/objects/\'.$id.\'/edit?step=data\')', $controller);
        $this->assertStringContainsString('Lanjutkan ke Kelola Data', $controller);
    }

    public function testWorkspaceMergesStepChangesAndRejectsStaleConfigVersions(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString('$config=array_replace($stored,$config);', $controller);
        $this->assertStringContainsString('where(\'config_version\',(int)$old[\'config_version\'])', $controller);
        $this->assertStringContainsString('Konfigurasi Object berubah bersamaan', $controller);
    }

    public function testFormHasUnsavedChangeGuardAndPreservesOtherWorkspaceStep(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('beforeunload', $view);
        $this->assertStringContainsString('Perubahan pada tahap ini belum disimpan', $view);
        $this->assertStringContainsString('const out={...(initialConfig||{})};', $view);
        $this->assertStringContainsString('name="config_version"', $view);
    }
}
