<?php

namespace App\Libraries\Identity;

use CodeIgniter\Database\ConnectionInterface;

class AuditLogger
{
    public function record(
        string $eventCode,
        string $subjectType,
        ?int $subjectId,
        string $summary,
        array $metadata = [],
        ?int $actorId = null,
        ?string $actorUsername = null,
        bool $throwOnFailure = false,
        ?ConnectionInterface $connection = null
    ): void {
        $connection ??= db_connect();
        $session = session();
        $actorId ??= $session->get('auth_user_id');
        if ($actorUsername === null) {
            $actorUsername = (string) ($session->get('auth_username') ?? 'system');
        }

        $agent = service('request')->getUserAgent();
        $userAgent = $agent ? substr((string) $agent->getAgentString(), 0, 500) : null;
        $json = $metadata === [] ? null : json_encode($metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        try {
            $inserted = $connection->table('audit_logs')->insert([
                'actor_user_id' => $actorId ? (int) $actorId : null,
                'actor_username' => substr($actorUsername, 0, 80),
                'event_code' => substr($eventCode, 0, 100),
                'subject_type' => substr($subjectType, 0, 80),
                'subject_id' => $subjectId,
                'summary' => substr($summary, 0, 255),
                'metadata_json' => $json === false ? null : $json,
                'ip_address' => service('request')->getIPAddress(),
                'user_agent' => $userAgent,
                'created_at' => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s.v'),
            ]);
            if ($inserted === false) {
                throw new \RuntimeException('Audit log insert failed.');
            }
        } catch (\Throwable $exception) {
            // Audit storage must never block authentication or account operations.
            log_message('error', 'Audit log write failed ({event}): {message}', [
                'event' => $eventCode,
                'message' => $exception->getMessage(),
            ]);
            if ($throwOnFailure) {
                throw $exception;
            }
        }
    }
}
