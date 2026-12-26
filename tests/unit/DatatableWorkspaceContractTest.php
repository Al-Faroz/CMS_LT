<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class DatatableWorkspaceContractTest extends CIUnitTestCase
{
    public function testDatatableSettingsUseStableKeyColumnDefinitions(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('Definisi kolom Datatable', $view);
        $this->assertStringContainsString('Stable key', $view);
        $this->assertStringContainsString('Tambah Kolom', $view);
        $this->assertStringContainsString("columns.push({key:keyify(label),label:label.trim()})", $view);
    }

    public function testDatatableDataWorkspaceUsesInlineGridAndRowCrud(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('datatable-edit-grid', $view);
        $this->assertStringContainsString('Tambah Baris', $view);
        $this->assertStringContainsString("input.setAttribute('aria-label'", $view);
        $this->assertStringContainsString('Pindahkan baris', $view);
        $this->assertStringContainsString('rows.splice(index,1)', $view);
    }

    public function testDeletingDatatableRowsRequiresExplicitConfirmation(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("if(!window.confirm('Hapus baris ini?", $view);
        $this->assertStringContainsString("rows.splice(index,1)", $view);
    }

    public function testChangingOrRemovingUsedColumnKeyRequiresConfirmationAndMovesOrRemovesValues(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('Ubah key', $view);
        $this->assertStringContainsString('Ubah key dan pindahkan seluruh nilainya', $view);
        $this->assertStringContainsString('delete copy[col.key]', $view);
        $this->assertStringContainsString('Hapus kolom dan seluruh nilai terkait', $view);
    }

    public function testDatatableSupportsAllElevenColumnTypesAndSelectOptions(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $this->assertStringContainsString("['long_text','Long Text']", $view);
        $this->assertStringContainsString("['integer','Integer']", $view);
        $this->assertStringContainsString("['decimal','Decimal']", $view);
        $this->assertStringContainsString("['currency','Currency']", $view);
        $this->assertStringContainsString("['datetime','DateTime']", $view);
        $this->assertStringContainsString("['boolean','Boolean']", $view);
        $this->assertStringContainsString("['select','Select']", $view);
        $this->assertStringContainsString('Pilihan Select (satu pilihan per baris)', $view);
        $this->assertStringContainsString("datetime:'datetime-local'", $view);
        $this->assertStringContainsString("input.type='checkbox'", $view);
        $this->assertStringContainsString("placeholder.textContent='Pilih...'", $view);
    }

    public function testGoogleDriveAlbumWorkspaceExposesViewerUrlField(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $this->assertStringContainsString("['viewer_url','URL Google Drive Viewer (opsional)','url']", $view);
        $this->assertStringContainsString('URL Google Drive Viewer opsional menentukan tujuan', $view);
    }

    public function testCardCollectionWorkspaceExposesOptionalImageAndDestinationFields(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("card_collection:{repeaters:", $view);
        $this->assertStringContainsString("['image_url','URL gambar (opsional)','url']", $view);
        $this->assertStringContainsString("['url','URL tujuan (opsional)','url']", $view);
    }

    public function testTestimonialWorkspaceExposesOptionalPhotoAndConsentGuidance(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("['image_url','URL foto (opsional)','url']", $view);
        $this->assertStringContainsString('Foto bersifat opsional dan hanya boleh dipublikasikan dengan izin.', $view);
    }

    public function testTestimonialWorkspaceExposesVisibilityControlAndConsentReminder(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $this->assertStringContainsString("['visible','Ditampilkan']", $view);
        $this->assertStringContainsString("['hidden','Disembunyikan']", $view);
        $this->assertStringContainsString('Pastikan izin publikasi identitas, foto, dan isi', $view);
    }

    public function testVideoGalleryWorkspaceExposesApprovedProvidersAndExplainsEmbedBehavior(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $this->assertStringContainsString("['youtube','YouTube']", $view);
        $this->assertStringContainsString("['google_drive','Google Drive']", $view);
        $this->assertStringContainsString("['external','URL eksternal']", $view);
        $this->assertStringContainsString('ditampilkan melalui embed provider', $view);
        $this->assertStringContainsString("d[0]==='provider'?'external':(d[0]==='visibility'?'visible':'')", $view);
    }

    public function testChartSettingsExposeTheFourApprovedVisualizationTypes(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $this->assertStringContainsString("['bar','Bar / Column']", $view);
        $this->assertStringContainsString("['line','Line']", $view);
        $this->assertStringContainsString("['pie','Pie']", $view);
        $this->assertStringContainsString("['doughnut','Doughnut']", $view);
    }

    public function testFrontendFeatureLibrariesAreLazyLoadedAndRespectReducedMotion(): void
    {
        $app = file_get_contents(ROOTPATH . 'resources/js/app.js');

        $this->assertStringContainsString("await import('chart.js/auto')", $app);
        $this->assertStringContainsString("await import('countup.js')", $app);
        $this->assertStringNotContainsString("import Chart from 'chart.js/auto'", $app);
        $this->assertStringNotContainsString("import { CountUp } from 'countup.js'", $app);
        $this->assertStringContainsString("prefers-reduced-motion: reduce", $app);
        $this->assertStringContainsString('data-countup-value', $app);
    }

    public function testDatatableRowsAreCollectedByStableKeyAndValidatedBeforeSubmit(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');
        $validator = file_get_contents(APPPATH . 'Libraries/Objects/ObjectConfigValidator.php');

        $this->assertStringContainsString('out.columns=state.columns;out.rows=state.rows', $view);
        $this->assertStringContainsString('Object.prototype.hasOwnProperty.call(row,key)', $view);
        $this->assertStringContainsString('Setiap baris harus memiliki nilai', $view);
        $this->assertStringContainsString('$columnByKey[(string) $key] ?? null', $validator);
        $this->assertStringContainsString('count(array_intersect_key($row, $keys)) !== count($keys)', $validator);
    }
}
