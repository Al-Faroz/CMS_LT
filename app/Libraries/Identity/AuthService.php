<?php

namespace App\Libraries\Identity;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\HTTP\IncomingRequest;

class AuthService
{
    private ConnectionInterface $db;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Authenticate an account and return its safe identity details.
     *
     * @return array{id:int,username:string,display_name:string,role_code:string,role_name:string}|null
     */
    public function attempt(string $identity, string $password): ?array
    {
        $identity = trim($identity);

        if ($identity === '' || $password === '') {
            return null;
        }

        $row = $this->db->table('users u')
            ->select('u.id, u.username, u.display_name, u.password_hash, u.is_active, r.code AS role_code, r.name AS role_name')
            ->join('user_roles ur', 'ur.user_id = u.id')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('u.is_active', 1)
            ->groupStart()
                ->where('u.username', $identity)
                ->orWhere('u.email', $identity)
            ->groupEnd()
            ->get()
            ->getResultArray();

        // Exactly one role is required for the V1 account model.
        if (count($row) !== 1) {
            return null;
        }

        $account = $row[0];

        if (! password_verify($password, $account['password_hash'])) {
            return null;
        }

        if (password_needs_rehash($account['password_hash'], PASSWORD_DEFAULT)) {
            $this->db->table('users')
                ->where('id', $account['id'])
                ->update(['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        $this->db->table('users')
            ->where('id', $account['id'])
            ->update(['last_login_at' => gmdate('Y-m-d H:i:s')]);

        return [
            'id'           => (int) $account['id'],
            'username'     => (string) $account['username'],
            'display_name' => (string) $account['display_name'],
            'role_code'    => (string) $account['role_code'],
            'role_name'    => (string) $account['role_name'],
        ];
    }

    /**
     * Resolve the current active account from the server-side session.
     *
     * @return array{id:int,username:string,display_name:string,role_code:string,role_name:string}|null
     */
    public function currentUser(): ?array
    {
        $userId = session()->get('auth_user_id');

        if (! is_numeric($userId) || (int) $userId < 1) {
            return null;
        }

        $rows = $this->db->table('users u')
            ->select('u.id, u.username, u.display_name, r.code AS role_code, r.name AS role_name')
            ->join('user_roles ur', 'ur.user_id = u.id')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('u.id', (int) $userId)
            ->where('u.is_active', 1)
            ->get()
            ->getResultArray();

        if (count($rows) !== 1) {
            session()->remove('auth_user_id');
            return null;
        }

        $account = $rows[0];

        return [
            'id'           => (int) $account['id'],
            'username'     => (string) $account['username'],
            'display_name' => (string) $account['display_name'],
            'role_code'    => (string) $account['role_code'],
            'role_name'    => (string) $account['role_name'],
        ];
    }

    public function signOut(): void
    {
        session()->remove('auth_user_id');
        session()->regenerate(true);
    }
}
