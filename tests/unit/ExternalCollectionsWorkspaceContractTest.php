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

        $this->assertStringContainsString('json_encode((object) $configData', $view);
        $this->assertStringContainsString('const initialConfig=', $view);
        $this->assertStringContainsString('const out={...(initialConfig||{})};', $view);
    }

    public function testGoogleDriveAlbumUsesManualPhotoEntriesAndExplainsProviderBoundary(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("google_drive_album:{title:'Daftar foto manual'", $view);
        $this->assertStringContainsString("Isi URL Google Drive Viewer agar klik foto membuka viewer Drive", $view);
        $this->assertStringContainsString("fields:[['image_url','URL gambar','url'],['viewer_url','URL Google Drive Viewer (opsional)','url'],['caption','Keterangan foto']]", $view);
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
        $this->assertStringContainsString("fields:[['title','Judul video'],['description','Keterangan','textarea'],['provider','Provider','select',[['youtube','YouTube'],['google_drive','Google Drive'],['external','URL eksternal']]],['video_url','URL video','url'],['image_url','Thumbnail video (opsional)','url']]", $view);
        $this->assertStringContainsString("memvalidasi host provider, tetapi menyimpan tautan saja; belum membuat embed player otomatis", $view);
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
