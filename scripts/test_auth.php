<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;

$email = 'admin@gmail.com';
$password = 'admin123';

$result = Auth::attempt(['email' => $email, 'password' => $password]);
var_export($result);
echo PHP_EOL;

// Show user if authenticated via attempt
if ($result) {
    $user = Auth::user();
    echo 'User ID: ' . $user->id . ' Name: ' . $user->name . ' Email: ' . $user->email . PHP_EOL;
}
