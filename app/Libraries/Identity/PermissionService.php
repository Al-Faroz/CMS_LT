<?php

namespace App\Libraries\Identity;

use CodeIgniter\Database\ConnectionInterface;

class PermissionService
{
    private ConnectionInterface $db;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public function allows(int $userId, string $permissionCode): bool
    {
        if ($userId < 1 || $permissionCode === '') {
            return false;
        }

        return $this->db->table('user_roles ur')
            ->join('role_permissions rp', 'rp.role_id = ur.role_id')
            ->join('permissions p', 'p.id = rp.permission_id')
            ->join('users u', 'u.id = ur.user_id')
            ->where('ur.user_id', $userId)
            ->where('u.is_active', 1)
            ->where('p.code', $permissionCode)
            ->countAllResults() > 0;
    }
}
