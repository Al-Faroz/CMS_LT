<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ExternalCollectionsWorkspaceContractTest extends CIUnitTestCase
{

    public function testNewObjectWorkspaceStartsWithJsonObjectNotEmptyArray(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('const initialConfigValue=', $view);
        $this->assertStringContainsString('!Array.isArray(initialConfigValue)', $view);
        $this->assertStringContainsString('const out={...(initialConfig||{})};', $view);
    }

    public function testGoogleDriveAlbumUsesManualPhotoEntriesAndExplainsProviderBoundary(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("google_drive_album:{title:'Daftar foto manual'", $view);
        $this->assertStringContainsString("URL folder Google Drive hanya disimpan sebagai referensi", $view);
        $this->assertStringContainsString("fields:[['image_url','URL gambar','url'],['caption','Keterangan foto']]", $view);
        $this->assertStringContainsString("folder_url','URL folder Google Drive','url'", $view);
    }

    public function testDocumentLibraryHasStructuredDocumentMetadataAndLinks(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("document_library:{title:'Daftar dokumen'", $view);
        $this->assertStringContainsString("fields:[['title','Nama dokumen'],['description','Keterangan','textarea'],['url','URL dokumen','url']]", $view);
        $this->assertStringContainsString("File tidak diunggah atau disalin ke Media Library", $view);
    }

    public function testVideoGalleryStoresVideoLinksWithoutClaimingEmbedIntegration(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("video_gallery:{title:'Daftar video'", $view);
        $this->assertStringContainsString("fields:[['title','Judul video'],['description','Keterangan','textarea'],['video_url','URL video','url']]", $view);
        $this->assertStringContainsString("belum memvalidasi provider atau membuat embed player otomatis", $view);
    }

    public function testExternalCollectionsUseSharedCrudOrderingAndPersistItems(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("'google_drive_album','document_library','video_gallery'].includes(type)", $view);
        $this->assertStringContainsString("['Naik',i>0", $view);
        $this->assertStringContainsString("['Turun',i<items.length-1", $view);
        $this->assertStringContainsString("out.items=host._collectionGet()", $view);
        $this->assertStringContainsString("if(!confirm('Hapus item ini?'))return", $view);
    }
}
