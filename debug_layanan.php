<?php

use App\Models\Layanan;
use App\Models\Mitra;

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$mitra = Mitra::first();
if (!$mitra) {
    echo "No Mitra found.\n";
    exit;
}

echo "Mitra: " . $mitra->nama . "\n";

$layanan = Layanan::where('mitra_id', $mitra->id)->latest()->first();

if ($layanan) {
    echo "Layanan ID: " . $layanan->id . "\n";
    echo "Detail Klasifikasi (Raw): \n";
    print_r($layanan->detail_klasifikasi);
    echo "\nJSON Encoded from Controller logic:\n";

    // Simulate controller logic
    $mapped = [
        'id' => $layanan->id,
        'nama_layanan' => $layanan->nama_layanan,
        'detail_klasifikasi' => $layanan->detail_klasifikasi,
    ];

    echo json_encode($mapped, JSON_PRETTY_PRINT);
} else {
    echo "No Layanan found for this Mitra.\n";
}
