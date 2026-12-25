<?php

namespace App\\Controllers;

use App\\Libraries\\Identity\\PermissionService;

class Admin extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $userId = (int) session()->get('auth_user_id');
        $permissions = new PermissionService($db);
        $canViewPages = $permissions->allows($userId, 'pages.view');
        $canViewUsers = $permissions->allows($userId, 'accounts.view');
        $canViewAudit = $permissions->allows($userId, 'audit.view');

        $stats = [
            'pages_total' => null,
            'pages_draft' => null,
            'pages_published' => null,
            'users_active' => null,
        ];
        $recentPages = [];
        $recentActivity = [];

        if ($canViewPages && $db->tableExists('pages')) {
            $stats['pages_total'] = $db->table('pages')->where('deleted_at', null)->countAllResults();
            $stats['pages_draft'] = $db->table('pages')->where('deleted_at', null)->where('status', 'draft')->countAllResults();
            $stats['pages_published'] = $db->table('pages')->where('deleted_at', null)->where('status', 'published')->countAllResults();
            $recentPages = $db->table('pages')
                ->select('id, title, slug, status, updated_at')
                ->where('deleted_at', null)->orderBy('updated_at', 'DESC')->limit(5)->get()->getResultArray();
        }

        if ($canViewUsers && $db->tableExists('users')) {
            $stats['users_active'] = $db->table('users')->where('is_active', 1)->countAllResults();
        }

        if ($canViewAudit && $db->tableExists('audit_logs')) {
            $recentActivity = $db->table('audit_logs')
                ->select('actor_username, event_code, subject_type, subject_id, summary, created_at')
                ->orderBy('id', 'DESC')->limit(6)->get()->getResultArray();
        }

        return $this->renderAdmin('admin/dashboard_content', [
            'stats' => $stats,
            'recentPages' => $recentPages,
            'recentActivity' => $recentActivity,
            'canViewPages' => $canViewPages,
            'canViewUsers' => $canViewUsers,
            'canViewAudit' => $canViewAudit,
            'pagesTableReady' => $db->tableExists('pages'),
            'auditTableReady' => $db->tableExists('audit_logs'),
        ], 'Dashboard', 'dashboard');
    }
}
