<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $exists = $this->db->table('users')
            ->where('email', 'demo@campus.local')
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $this->db->table('users')->insert([
            'username'      => 'demo',
            'email'         => 'demo@campus.local',
            'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
