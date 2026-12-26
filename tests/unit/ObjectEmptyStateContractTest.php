<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectEmptyStateContractTest extends CIUnitTestCase
{
    public function testObjectLibraryAndTrashHaveDistinctHonestEmptyStates(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/index.php');

        $this->assertStringContainsString('Schema belum tersedia.', $view);
        $this->assertStringContainsString('$trash?\'Trash kosong.\':\'Belum ada Object Instance.\'', $view);
        $this->assertStringNotContainsString('Contoh Object', $view);
        $this->assertStringNotContainsString('Data simulasi', $view);
    }

    public function testCollectionWorkspaceShowsEmptyStateInsteadOfExampleItems(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("p.textContent='Belum ada item.'", $view);
        $this->assertStringContainsString("p.textContent='Belum ada label kategori.'", $view);
        $this->assertStringContainsString("p.textContent='Belum ada seri grafik.'", $view);
        $this->assertStringNotContainsString("items=[{title:'Contoh'", $view);
    }

    public function testDatatableWorkspaceDistinguishesMissingColumnsFromMissingRows(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("td.textContent='Belum ada baris data.'", $view);
        $this->assertStringContainsString('Belum ada kolom. Kembali ke Pengaturan Object untuk menambahkan kolom.', $view);
    }
}
