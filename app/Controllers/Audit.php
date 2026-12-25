<?php

namespace App\Controllers;

class Audit extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $builder = $db->table('audit_logs');

        $event = trim((string) $this->request->getGet('event'));
        $actor = trim((string) $this->request->getGet('actor'));
        if ($event !== '') {
            $builder->like('event_code', $event);
        }
        if ($actor !== '') {
            $builder->like('actor_username', $actor);
        }

        $logs = $builder->orderBy('id', 'DESC')->limit(200)->get()->getResultArray();

        return view('audit/index', [
            'logs' => $logs,
            'event' => $event,
            'actor' => $actor,
        ]);
    }
}
