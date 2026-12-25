<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class DataCollectionsWorkspaceContractTest extends CIUnitTestCase
{
    public function testChartWorkspaceManagesLabelsAndNumericSeriesByCategory(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("type==='chart'&&typeof host._chartGet", $view);
        $this->assertStringContainsString('Tambah Label', $view);
        $this->assertStringContainsString('Tambah Seri', $view);
        $this->assertStringContainsString('Satu angka per label kategori', $view);
        $this->assertStringContainsString('series.forEach(x=>x.data.splice(i,1))', $view);
    }

    public function testCollectionTypesHaveDedicatedItemEditorsAndReordering(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        foreach (['statistic','calendar','faq','announcement','testimonial','card_collection'] as $type) {
            $this->assertStringContainsString($type, $view);
        }
        $this->assertStringContainsString("type==='calendar'", $view);
        $this->assertStringContainsString("type==='faq'", $view);
        $this->assertStringContainsString("type==='announcement'", $view);
        $this->assertStringContainsString("type==='testimonial'", $view);
        $this->assertStringContainsString("type==='card_collection'", $view);
        $this->assertStringContainsString("['Naik',i>0", $view);
        $this->assertStringContainsString("['Turun',i<items.length-1", $view);
        $this->assertStringContainsString("if(!confirm('Hapus item ini?'))return", $view);
    }

    public function testCollectionPayloadIsCollectedWithoutReplacingOtherConfiguration(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('out.items=host._collectionGet()', $view);
        $this->assertStringContainsString('JSON.parse(JSON.stringify(initialConfig||{}))', $view);
        $this->assertStringContainsString('out.labels=st.labels;out.series=st.series', $view);
    }
}
