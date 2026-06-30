<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::first();

if (!$user) {
    echo "NO_USER\n";
    exit;
}

echo json_encode([
    'user_exists' => true,
    'user_id' => $user->id,
    'email' => $user->email,
]) . PHP_EOL;
