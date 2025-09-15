<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LoginSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'pigeon',
            'password' => password_hash('pigeon@123!', PASSWORD_DEFAULT)
        ];
        $this->db->table('logins')->insert($data);
    }
}
