<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // 1. Data Admin Default
        $userData = [
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->table('users')->ignore(true)->insert($userData);

        // 2. Data Pengaturan Web Default
        $settingsData = [
            [
                'key'        => 'company_name',
                'value'      => 'My Digital Studio',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key'        => 'contact_email',
                'value'      => 'hello@mystudio.com',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('site_settings')->ignore(true)->insertBatch($settingsData);
    }
}
