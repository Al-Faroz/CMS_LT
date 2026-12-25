<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectConfigFormContractTest extends CIUnitTestCase
{
    public function testConfigurationEditorProvidesDedicatedSchemaForAllRegisteredTypes(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        foreach ([
            'cta_button', 'datatable', 'chart', 'statistic', 'calendar',
            'google_drive_album', 'internal_embed', 'html_embed', 'faq',
            'document_library', 'video_gallery', 'announcement', 'testimonial',
            'card_collection',
        ] as $type) {
            $this->assertStringContainsString($type . ':{', $view, $type);
        }

        $this->assertStringContainsString('data-repeater', $view);
        $this->assertStringContainsString('JSON.stringify(config)', $view);
        $this->assertStringNotContainsString('for="config_json"', $view);
    }

    public function testConfigurationEditorKeepsRendererFieldNames(): void
    {
        $view = file_get_contents(APPPATH . 'Views/objects/form.php');

        foreach ([
            'folder_url', 'image_url', 'question', 'answer', 'video_url',
            'labels', 'series', 'columns', 'rows', 'description',
        ] as $field) {
            $this->assertStringContainsString($field, $view);
        }
    }
}
