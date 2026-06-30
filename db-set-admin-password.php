<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if ($argc < 3) {
    echo "Usage: php db-set-admin-password.php <email> <password>\n";
    exit(1);
}

$email = $argv[1];
$password = $argv[2];

$admin = \App\Models\Admin::where('email', $email)->first();

if (!$admin) {
    echo "ADMIN_NOT_FOUND\n";
    exit(1);
}

$admin->password = \Illuminate\Support\Facades\Hash::make($password);
$admin->save();

echo "ADMIN_PASSWORD_RESET\n";
