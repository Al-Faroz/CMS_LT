<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ObjectAuditAtomicityContractTest extends CIUnitTestCase
{
    public function testAuditLoggerSupportsFailClosedWritesForTransactionalCallers(): void
    {
        $source = file_get_contents(APPPATH . 'Libraries/Identity/AuditLogger.php');

        $this->assertStringContainsString('bool $throwOnFailure = false', $source);
        $this->assertStringContainsString('?ConnectionInterface $connection = null', $source);
        $this->assertStringContainsString('$connection ??= db_connect();', $source);
        $insertStart = <<<'SOURCE'
$inserted = $connection->table('audit_logs')->insert([
SOURCE;
        $this->assertStringContainsString($insertStart, $source);
        $this->assertStringContainsString('if ($inserted === false)', $source);
        $this->assertStringContainsString('if ($throwOnFailure)', $source);
        $this->assertStringContainsString('throw $exception;', $source);
    }

    public function testObjectCreateAndCreateAuditShareOneTransaction(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $start = strpos($source, ' public function save(');
        $end = strpos($source, ' public function changeStatus(', $start + 1);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $method = substr($source, $start, $end - $start);

        $createStart = strpos($method, 'if($id===null)');
        $updateStart = strpos($method, '$impact=$this->affectedPages');
        $this->assertNotFalse($createStart);
        $this->assertNotFalse($updateStart);
        $create = substr($method, $createStart, $updateStart - $createStart);

        $this->assertStringContainsString('$db->transBegin()', $create);
        $insertCall = <<<'SOURCE'
->insert($data)
SOURCE;
        $this->assertStringContainsString($insertCall, $create);
        $this->assertStringContainsString("->record('object.created'", $create);
        $this->assertStringContainsString('throwOnFailure:true', $create);
        $this->assertStringContainsString('$db->transCommit()', $create);
        $this->assertStringContainsString('$db->transRollback()', $create);
        $this->assertStringContainsString('$db->transStatus()', $create);
    }

    public function testEveryObjectAuditEventUsesStrictTransactionalMode(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        preg_match_all('/->record\(/', $source, $records);
        preg_match_all('/throwOnFailure:true/', $source, $strictCalls);

        $this->assertCount(6, $records[0], 'All six Object write events must be audited.');
        $this->assertCount(6, $strictCalls[0], 'Every Object audit event must fail the transaction if audit storage fails.');
    }


    public function testEveryObjectWriteChecksTransactionStatusAndCommitResult(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        preg_match_all('/if\(!\$db->transStatus\(\)\)/', $source, $statusChecks);
        preg_match_all('/if\(!\$db->transCommit\(\)\)/', $source, $commitChecks);

        $this->assertCount(6, $statusChecks[0], 'Create, update, status, trash, restore, and purge must check transaction status.');
        $this->assertCount(6, $commitChecks[0], 'Every Object transaction must check the commit result.');
    }

    public function testAllObjectAuditWritesUseTheActiveTransactionConnection(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        preg_match_all('/throwOnFailure:true,connection:\\$db\\)/', $source, $boundCalls);

        $this->assertCount(6, $boundCalls[0], 'Every Object audit write must use the same connection as its business transaction.');
    }

    public function testEveryObjectWriteChecksTransactionBeginResult(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        preg_match_all('/if\\(!\\$db->transBegin\\(\\)\\)/', $source, $beginChecks);

        $this->assertCount(6, $beginChecks[0], 'Create, update, status, trash, restore, and purge must reject a failed transaction begin.');
    }

    public function testPermanentPurgeChecksTargetAndRollsBackWhenAuditFails(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Objects.php');
        $start = strpos($source, ' public function purge(');
        $end = strpos($source, ' private function affectedPages', $start + 1);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $method = substr($source, $start, $end - $start);

        $this->assertStringContainsString('$db->transBegin()', $method);
        $this->assertStringContainsString('$db->affectedRows()!==1', $method);
        $this->assertStringContainsString("->record('object.purged'", $method);
        $this->assertStringContainsString('throwOnFailure:true', $method);
        $this->assertStringContainsString('$db->transRollback()', $method);
    }
}
