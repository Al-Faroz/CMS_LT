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

        $this->assertStringContainsString("->where('deleted_at',null)", $method);
        $this->assertStringContainsString("->where('status',\$o['status'])", $method);
        $this->assertStringContainsString("->where('config_version',(int)\$o['config_version'])", $method);
        $this->assertStringContainsString("'config_version'=>(int)\$o['config_version']+1", $method);
        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->transCommit()', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
        $this->assertStringContainsString("->record('object.status_changed'", $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testTrashTransitionUsesOptimisticVersionAndAtomicAudit(): void
    {
        $method = $this->controllerMethod('delete', 'restore');

        $this->assertStringContainsString("->where('deleted_at',null)", $method);
        $this->assertStringContainsString("->where('status',\$o['status'])", $method);
        $this->assertStringContainsString("->where('config_version',(int)\$o['config_version'])", $method);
        $this->assertStringContainsString("'config_version'=>(int)\$o['config_version']+1", $method);
        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->transCommit()', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
        $this->assertStringContainsString("->record('object.trashed'", $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testRestoreTransitionUsesOptimisticVersionAndAtomicAudit(): void
    {
        $method = $this->controllerMethod('restore', 'purge');

        $this->assertStringContainsString("where('deleted_at IS NOT NULL',null,false)", $method);
        $this->assertStringContainsString("->where('status',\$o['status'])", $method);
        $this->assertStringContainsString("->where('config_version',(int)\$o['config_version'])", $method);
        $this->assertStringContainsString("'config_version'=>(int)\$o['config_version']+1", $method);
        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->transCommit()', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
        $this->assertStringContainsString("->record('object.restored'", $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
    }

    public function testEditSaveCannotUpdateAnObjectAlreadyMovedToTrash(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $this->assertStringContainsString("->where('id',\$id)->where('deleted_at',null)->where('config_version',(int)\$old['config_version'])", $source);
    }
}
