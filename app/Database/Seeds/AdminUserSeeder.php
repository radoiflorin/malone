<?php

namespace App\Database\Seeds;

use App\Models\AdminUserModel;
use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = (string) env('admin.defaultEmail', 'admin@ruraldetailing.ro');
        $password = (string) env('admin.defaultPassword', 'Admin123!');
        $name = 'Administrator';

        $model = new AdminUserModel();
        $existing = $model->where('email', $email)->first();

        $data = [
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active'     => 1,
        ];

        if (is_array($existing)) {
            $model->update((int) $existing['id'], $data);

            return;
        }

        $model->insert($data);
    }
}
