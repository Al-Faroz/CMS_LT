<?php

namespace App\Controllers;

class Audit extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $event = trim((string) $this->request->getGet('event'));
        $actor = trim((string) $this->request->getGet('actor'));

        // SQL 002 is an explicit owner-run database step. Keep the admin UI
        // available and explain the missing prerequisite instead of throwing 1146.
        if (! $db->tableExists('audit_logs')) {
            return $this->renderAdmin('audit/index', [
                'logs' => [],
                'event' => $event,
                'actor' => $actor,
                'tableReady' => false,
            ], 'Audit Log', 'audit');
        }

        $builder = $db->table('audit_logs');
        if ($event !== '') {
            $builder->like('event_code', $event);
        }
        if ($actor !== '') {
            $builder->like('actor_username', $actor);
        }

        $logs = $builder->orderBy('id', 'DESC')->limit(200)->get()->getResultArray();

        return $this->renderAdmin('audit/index', [
            'logs' => $logs,
            'event' => $event,
            'actor' => $actor,
            'tableReady' => true,
        ], 'Audit Log', 'audit');
    }
}
