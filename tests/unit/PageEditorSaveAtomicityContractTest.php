<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PageEditorSaveAtomicityContractTest extends CIUnitTestCase
{
    public function testPageContentAndAuditShareOneCheckedTransaction(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/PageEditor.php');
        $start = strpos($source, '    public function save(');
        $this->assertNotFalse($start);
        $method = substr($source, $start);

        $begin = strpos($method, 'if (! $db->transBegin())');
        $delete = strpos($method, '->where(\'page_id\', $pageId)->delete()');
        $audit = strpos($method, "->record('page.content_saved'");
        $status = strpos($method, '$db->transStatus()');
        $commit = strpos($method, '$db->transCommit()');
        $rollback = strpos($method, '$db->transRollback()');

        $this->assertNotFalse($begin);
        $this->assertNotFalse($delete);
        $this->assertNotFalse($audit);
        $this->assertNotFalse($status);
        $this->assertNotFalse($commit);
        $this->assertNotFalse($rollback);
        $lock = strpos($method, 'FOR UPDATE');
        $this->assertNotFalse($lock);
        $this->assertTrue($begin < $lock);
        $this->assertTrue($lock < $delete);
        $this->assertTrue($delete < $audit);
        $this->assertStringContainsString('Object placement target is no longer active.', $method);
        $this->assertStringContainsString('ksort($objectIdsToLock, SORT_NUMERIC)', $method);
        $this->assertTrue($audit < $status);
        $this->assertTrue($status < $commit);
        $this->assertStringContainsString('throwOnFailure: true, connection: $db', $method);
        $this->assertStringContainsString('if (! $db->transCommit())', $method);
    }
}
