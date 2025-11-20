<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data =     [
            'username' => 'admin',
            'nama'     => 'Riski',
            'email'    => 'admin@admin.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ];

        $data = [
            'username' => 'user',
            'nama'     => 'User Biasa',
            'email'    => 'user@user.com',
            'password' => password_hash('user123', PASSWORD_DEFAULT),
        ];
        
        $data = [
            'username' => 'andi',
            'nama'     => 'Andi Santoso',
            'email'    => 'andi@gmail.com',
            'role'     => 'user',
            'password' => password_hash('andi123', PASSWORD_DEFAULT),
        ];
        // Using Query Builder
        $this->db->table('users')->insert($data);
    }
}
