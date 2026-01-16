<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
$rows = DB::table('pendaftarans')->get();
if (count($rows) === 0) {
    echo "(no pendaftarans rows found)\n";
} else {
    foreach ($rows as $r) {
        echo "ID: {$r->id} | nama_depan: {$r->nama_depan} | nama_belakang: {$r->nama_belakang} | email: {$r->email} | created_at: {$r->created_at}\n";
    }
}
