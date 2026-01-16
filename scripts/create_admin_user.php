<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

$email = 'admin@gmail.com';
$password = 'admin123';
$name = 'Admin';

$existing = DB::table('users')->where('email', $email)->first();
if ($existing) {
    echo "User with email {$email} already exists (ID: {$existing->id}). Updating password...\n";
    User::where('email', $email)->update([
        'password' => Hash::make($password),
    ]);
    echo "Password updated.\n";
} else {
    $user = User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'email_verified_at' => now(),
    ]);
    echo "Created user ID: {$user->id} | Email: {$user->email}\n";
}
