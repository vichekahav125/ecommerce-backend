<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'seylasok@gmail.com';
        $password = 'admin123';

        Admin::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Seyla Admin',
                'password' => Hash::make($password),
                'api_token' => hash('sha256', (string) Str::random(60)),
            ]
        );

        echo "ADMIN_SEEDED\n";
    }
}
