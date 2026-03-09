<?php

namespace Tests\Feature;

use App\Models\Mitra;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LayananIntegrationTest extends TestCase
{
    use RefreshDatabase; // Use appropriate trait based on your setup

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function mitra_can_create_service_with_complex_classification_data()
    {
        // 1. Arrange: Create Mitra and Login
        $mitra = Mitra::factory()->create();
        $this->actingAs($mitra, 'mitra');

        // 2. Prepare Payload (mimicking FormData from Alpine.js)
        // Note: FormData handles nested arrays slightly differently than pure JSON, 
        // but Laravel's validation handles both. We'll simulate array structure.

        $payload = [
            'nama_layanan' => 'Jasa Kelola Instagram Premium',
            'klasifikasi' => 'sosmed',
            'estimasi_hari' => 7,
            'deskripsi' => 'Layanan lengkap manajemen akun Instagram.',
            'harga' => 1500000,
            'thumbnail' => UploadedFile::fake()->image('service.jpg'),

            // Complex nested data
            'detail_klasifikasi' => [
                'info' => [
                    'platform' => ['Instagram'],
                    'jenis_layanan' => ['Manajemen Akun', 'Content Strategy']
                ],
                'tipe' => [ // regular types if any
                    ['nama' => 'Basic Package', 'harga' => 1500000],
                ],
                'platform_pricing' => [] // empty for this test case
            ]
        ];

        // 3. Act: Send POST request
        $response = $this->post(route('mitra.layanan.store'), $payload);

        // 4. Assert: Check Response
        if ($response->status() !== 201) {
            // Debug info if fails
            dump($response->json());
        }

        $response->assertStatus(201);
        $response->assertJson(['message' => 'Layanan berhasil ditambahkan']);

        // 5. Assert: Check Database
        $this->assertDatabaseHas('layanans', [
            'nama_layanan' => 'Jasa Kelola Instagram Premium',
            'klasifikasi' => 'sosmed',
            'mitra_id' => $mitra->id,
        ]);

        $layanan = Layanan::where('nama_layanan', 'Jasa Kelola Instagram Premium')->first();

        // Check JSON column content
        $this->assertNotNull($layanan->detail_klasifikasi);
        $this->assertIsArray($layanan->detail_klasifikasi);
        $this->assertEquals(['Instagram'], $layanan->detail_klasifikasi['info']['platform']);
        $this->assertEquals('Basic Package', $layanan->detail_klasifikasi['tipe'][0]['nama']);
    }

    /** @test */
    public function mitra_can_create_service_with_platform_specific_pricing()
    {
        $mitra = Mitra::factory()->create();
        $this->actingAs($mitra, 'mitra');

        $payload = [
            'nama_layanan' => 'Iklan Multi Platform',
            'klasifikasi' => 'ads_digital',
            'estimasi_hari' => 3,
            'deskripsi' => 'Setup iklan di berbagai platform.',
            'harga' => 500000,
            'thumbnail_url' => 'https://example.com/image.jpg',

            'detail_klasifikasi' => [
                'info' => [
                    'platform_iklan' => ['Google Ads', 'Meta Ads'],
                    'jenis_campaign' => ['Conversion']
                ],
                'tipe' => [], // empty regular types
                'platform_pricing' => [
                    'Google Ads' => [
                        ['nama' => 'Search Only', 'harga' => 500000],
                        ['nama' => 'Display + Search', 'harga' => 1000000]
                    ],
                    'Meta Ads' => [
                        ['nama' => 'Feed & Story', 'harga' => 750000]
                    ]
                ]
            ]
        ];

        $response = $this->post(route('mitra.layanan.store'), $payload);

        $response->assertStatus(201);

        $layanan = Layanan::where('nama_layanan', 'Iklan Multi Platform')->first();

        // Verify platform pricing structure
        $this->assertCount(2, $layanan->detail_klasifikasi['platform_pricing']['Google Ads']);
        $this->assertEquals(500000, $layanan->detail_klasifikasi['platform_pricing']['Google Ads'][0]['harga']);

        // Also verify PaketLayanan were created (backward compatibility/readability)
        // Note: logic in controller creates PaketLayanan from these details
        $this->assertGreaterThan(0, $layanan->paket()->count());
    }
}
