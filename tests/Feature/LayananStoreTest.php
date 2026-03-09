<?php

namespace Tests\Feature;

use App\Models\Mitra;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Layanan;

class LayananStoreTest extends TestCase
{
    public function test_mitra_can_add_service_with_new_structure()
    {
        // 1. Create a Mitra user to act as
        $mitra = Mitra::factory()->create();

        // 2. Define payload matching the new frontend structure
        $payload = [
            'nama_layanan' => 'Jasa Desain Logo Premium',
            'klasifikasi' => 'berita', // Valid value
            'harga' => 500000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Desain logo profesional untuk bisnis Anda.',
            'thumbnail_url' => 'https://via.placeholder.com/150',
            // 'detail_klasifikasi' structure as sent by FormData
            'detail_klasifikasi' => [
                'info' => [
                    'platform_target' => ['Portal Berita Online', 'Blog / Website'],
                    'jenis_konten' => ['Artikel', 'Press Release']
                ],
                'tipe' => [
                    ['nama' => 'Basic', 'harga' => 500000],
                    ['nama' => 'Premium', 'harga' => 1000000]
                ],
                // Empty platform_pricing for 'berita' usually, but let's test empty
                'platform_pricing' => []
            ]
        ];

        // 3. Send POST request
        $response = $this->actingAs($mitra, 'mitra')
            ->postJson(route('mitra.layanan.store'), $payload);

        // 4. Dump response for debugging if it fails
        if ($response->status() !== 201) {
            dump('Status Code: ' . $response->status());
            dump('Response Body:', $response->json());
            if ($response->status() === 500) {
                dump('Exception:', $response->exception); // If available
            }
        }

        // 5. Assertions
        $response->assertStatus(201);
        $this->assertDatabaseHas('layanans', [
            'nama_layanan' => 'Jasa Desain Logo Premium',
            'klasifikasi' => 'berita',
        ]);
    }
}
