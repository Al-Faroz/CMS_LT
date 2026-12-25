<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectsAffectedPagesQueryTest extends CIUnitTestCase
{
    public function testAffectedPagesUsesQueryBuilderDistinctInsteadOfEmbeddingKeywordInSelect(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Objects.php');

        $this->assertStringContainsString("->distinct()->select('p.id, p.title, p.slug, p.status')", $controller);
        $this->assertStringNotContainsString("->select('DISTINCT p.id", $controller);
        $this->assertStringContainsString("->join('page_blocks b','b.id=r.page_block_id')", $controller);
        $this->assertStringContainsString("->join('pages p','p.id=b.page_id')", $controller);
        $this->assertStringContainsString('->where(\'r.object_instance_id\',$id)', $controller);
        $this->assertStringContainsString("->where('p.deleted_at',null)", $controller);
    }
}
