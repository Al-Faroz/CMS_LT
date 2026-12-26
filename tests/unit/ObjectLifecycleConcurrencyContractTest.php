<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectLifecycleConcurrencyContractTest extends CIUnitTestCase
{
    private function controllerMethod(string $name, string $next): string
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $start = strpos($source, ' public function ' . $name);
        $this->assertNotFalse($start, $name . ' method must exist');

        $end = strpos($source, ' public function ' . $next, $start + 1);
        $this->assertNotFalse($end, $next . ' method boundary must exist');

        return substr($source, $start, $end - $start);
    }

    public function testStatusTransitionUsesOptimisticVersionAndAtomicAudit(): void
    {
        $method = $this->controllerMethod('changeStatus', 'delete');
        $statusCondition = <<<'SOURCE'
->where('status',$o['status'])
SOURCE;
        $versionCondition = <<<'SOURCE'
->where('config_version',(int)$o['config_version'])
SOURCE;
        $versionIncrement = <<<'SOURCE'
'config_version'=>(int)$o['config_version']+1
SOURCE;

        $this->assertStringContainsString("->where('deleted_at',null)", $method);
        $this->assertStringContainsString($statusCondition, $method);
        $this->assertStringContainsString($versionCondition, $method);
        $this->assertStringContainsString($versionIncrement, $method);
        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->transCommit()', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
        $this->assertStringContainsString("->record('object.status_changed'", $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testTrashTransitionUsesOptimisticVersionAndAtomicAudit(): void
    {
        $method = $this->controllerMethod('delete', 'restore');
        $statusCondition = <<<'SOURCE'
->where('status',$o['status'])
SOURCE;
        $versionCondition = <<<'SOURCE'
->where('config_version',(int)$o['config_version'])
SOURCE;
        $versionIncrement = <<<'SOURCE'
'config_version'=>(int)$o['config_version']+1
SOURCE;

        $this->assertStringContainsString("->where('deleted_at',null)", $method);
        $this->assertStringContainsString($statusCondition, $method);
        $this->assertStringContainsString($versionCondition, $method);
        $this->assertStringContainsString($versionIncrement, $method);
        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->transCommit()', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
        $this->assertStringContainsString("->record('object.trashed'", $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testRestoreTransitionUsesOptimisticVersionAndAtomicAudit(): void
    {
        $method = $this->controllerMethod('restore', 'purge');
        $statusCondition = <<<'SOURCE'
->where('status',$o['status'])
SOURCE;
        $versionCondition = <<<'SOURCE'
->where('config_version',(int)$o['config_version'])
SOURCE;
        $versionIncrement = <<<'SOURCE'
'config_version'=>(int)$o['config_version']+1
SOURCE;

        $this->assertStringContainsString("where('deleted_at IS NOT NULL',null,false)", $method);
        $this->assertStringContainsString($statusCondition, $method);
        $this->assertStringContainsString($versionCondition, $method);
        $this->assertStringContainsString($versionIncrement, $method);
        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->transCommit()', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
        $this->assertStringContainsString("->record('object.restored'", $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testPurgeUsesOptimisticVersionAndTrashState(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $start = strpos($source, ' public function purge(');
        $end = strpos($source, ' private function affectedPages', $start + 1);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $method = substr($source, $start, $end - $start);

        $statusCondition = <<<'SOURCE'
->where('status',$o['status'])
SOURCE;
        $versionCondition = <<<'SOURCE'
->where('config_version',(int)$o['config_version'])
SOURCE;

        $this->assertStringContainsString("->where('deleted_at IS NOT NULL',null,false)", $method);
        $this->assertStringContainsString($statusCondition, $method);
        $this->assertStringContainsString($versionCondition, $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testEditSaveCannotUpdateAnObjectAlreadyMovedToTrash(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $expected = <<<'SOURCE'
->where('id',$id)->where('deleted_at',null)->where('config_version',(int)$old['config_version'])
SOURCE;
        $this->assertStringContainsString($expected, $source);
    }
}
