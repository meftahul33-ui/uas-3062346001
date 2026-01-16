<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pendaftaran;

$p = Pendaftaran::create([
    'nama_depan' => 'muthia rahma',
    'nama_belakang' => 'halizah',
    'alamat' => 'banjarmasin',
    'tempat_lahir' => 'kalteng',
    'tanggal_lahir' => '2026-01-16',
    'jenis_kelamin' => 'Perempuan',
    'no_hp' => '083141348532',
    'alamat_web' => 'https://filamentphp.com/docs/4.x/resources/overview',
    'email' => 'admin@example.com',
    'kecamatan' => 'Balikpapan Utara',
    'latitude' => -3.4126092,
    'longitude' => 114.651011717,
]);

echo "Created Pendaftaran ID: {$p->id}\n";
