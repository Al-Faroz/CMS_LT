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
        $this->assertStringContainsString("series.forEach(x=>x.data.push(''))", $view);
        $this->assertStringContainsString("data:labels.map(()=> '')", $view);
    }

    public function testCollectionTypesHaveDedicatedItemEditorsAndReordering(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        foreach (['statistic','calendar','faq','announcement','testimonial','card_collection'] as $type) {
            $this->assertStringContainsString($type, $view);
        }
        $this->assertStringContainsString("calendar:{title:'Agenda kalender'", $view);
        $this->assertStringContainsString("faq:{title:'Pertanyaan dan jawaban'", $view);
        $this->assertStringContainsString("announcement:{title:'Pengumuman'", $view);
        $this->assertStringContainsString("testimonial:{title:'Testimoni'", $view);
        $this->assertStringContainsString("card_collection:{title:'Kartu konten'", $view);
        $this->assertStringContainsString("['Naik',i>0", $view);
        $this->assertStringContainsString("['Turun',i<items.length-1", $view);
        $this->assertStringContainsString("if(!confirm('Hapus item ini?'))return", $view);
    }

    public function testStatisticAndCalendarHaveStructuredSettingsAndExpandedItemFields(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString("statistic:{fields:[['number_format','Format angka']]", $view);
        $this->assertStringContainsString("['unit','Satuan']", $view);
        $this->assertStringContainsString("['source','Definisi / sumber metrik','textarea']", $view);
        $this->assertStringContainsString("calendar:{fields:[['timezone','Zona waktu (ID IANA)'],['date_format','Format tanggal']]", $view);
        $this->assertStringContainsString("['end','Tanggal/waktu selesai (opsional)','date']", $view);
    }

    public function testCollectionPayloadIsCollectedWithoutReplacingOtherConfiguration(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        $this->assertStringContainsString('out.items=host._collectionGet()', $view);
        $this->assertStringContainsString('JSON.parse(JSON.stringify(initialConfig||{}))', $view);
        $this->assertStringContainsString('out.labels=st.labels;out.series=st.series', $view);
    }
}
