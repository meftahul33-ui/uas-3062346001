<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
$users = DB::table('users')->select('id','name','email','created_at')->where('email','like','%@gmail.com')->get();
foreach ($users as $u) {
    echo "ID: {$u->id} | Name: {$u->name} | Email: {$u->email} | Created: {$u->created_at}\n";
}
if (count($users) === 0) {
    echo "(no gmail users found)\n";
}
