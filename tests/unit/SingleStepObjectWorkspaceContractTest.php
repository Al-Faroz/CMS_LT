<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class SingleStepObjectWorkspaceContractTest extends CIUnitTestCase
{
    public function testCtaButtonHasDedicatedOneStepFieldsAndGuidance(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("cta_button:{title:'Pengaturan tombol CTA'", $view);
        $this->assertStringContainsString("fields:[['label','Label tombol'],['url','URL tujuan','url']]", $view);
        $this->assertStringContainsString('Label tombol dan URL tujuan wajib diisi.', $view);
    }

    public function testInternalEmbedExplainsSameOriginAndHttpsUrlContract(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("internal_embed:{title:'Pengaturan Embed Internal'", $view);
        $this->assertStringContainsString('URL protocol-relative dan skema selain HTTPS', $view);
        $this->assertStringContainsString('URL atau path internal wajib diisi.', $view);
    }

    public function testHtmlEmbedExplainsServerSanitizationAndRequiresContent(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString("html_embed:{title:'Konten Embed HTML'", $view);
        $this->assertStringContainsString('HTML akan disanitasi di server sebelum disimpan.', $view);
        $this->assertStringContainsString('Konten HTML wajib memiliki teks sebelum disimpan atau diaktifkan.', $view);
        $this->assertStringContainsString("new RichTextSanitizer()", $controller);
    }

    public function testSingleStepTypesDoNotEnterTwoStepWorkspaceNavigation(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString("const twoStepTypes=['datatable','chart','statistic','calendar','google_drive_album','faq','document_library','video_gallery','announcement','testimonial','card_collection']", $view);
        $this->assertStringContainsString("['cta_button','internal_embed','html_embed']", $controller);
        $this->assertStringContainsString("if(!twoStep||workspaceStep==='settings')", $view);
    }
}
