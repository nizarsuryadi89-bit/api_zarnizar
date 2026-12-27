<?php

use App\Models\Merchant;
use App\Models\PublicReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function sampleReportPayload(string $storeName = 'Warung Bu Siti'): array
{
    return [
        'store_name' => $storeName,
        'store_address' => 'Jl. Merdeka No. 10',
        'store_phone' => '08123456789',
        'timezone' => 'WIB',
        'sync_type' => 'auto',
        'snapshot_at' => now()->toIso8601String(),
        'summary' => [
            'today_revenue' => 450000,
            'today_count' => 12,
            'week_revenue' => 2800000,
            'month_revenue' => 9500000,
            'today_profit' => 180000,
            'week_profit' => 1100000,
            'month_profit' => 3900000,
            'today_purchase' => 120000,
            'month_purchase' => 2400000,
        ],
        'top_products' => [
            ['product_name' => 'Paket Hemat Ayam', 'qty' => 25, 'revenue' => 625000],
        ],
        'revenue_by_day' => [
            ['day' => '2026-12-27', 'revenue' => 450000, 'count' => 12],
        ],
        'payment_method_stats' => [
            ['payment_method' => 'QRIS', 'count' => 8, 'revenue' => 300000],
        ],
        'purchase_month_label' => 'Desember 2026',
        'purchase_items_monthly' => [
            [
                'item_name' => 'Sunlight',
                'category_name' => 'Kebersihan',
                'unit' => 'pcs',
                'total_quantity' => 10,
                'total_amount' => 120000,
                'purchase_count' => 3,
            ],
        ],
        'schema_version' => 2,
    ];
}

test('API rejects missing, invalid, or inactive merchant API keys and accepts valid keys', function () {
    $this->postJson('/api/public-reports', sampleReportPayload())
        ->assertUnauthorized();

    $this->withHeader('Authorization', 'Bearer kp_invalid_token')
        ->postJson('/api/public-reports', sampleReportPayload())
        ->assertUnauthorized();

    $owner = User::factory()->create(['role' => 'merchant']);
    $merchant = Merchant::query()->create([
        'user_id' => $owner->id,
        'name' => 'Warung Bu Siti',
        'api_key' => Merchant::generateApiKey(),
        'is_active' => false,
    ]);

    $this->withHeader('Authorization', 'Bearer ' . $merchant->api_key)
        ->postJson('/api/public-reports', sampleReportPayload())
        ->assertForbidden();

    $merchant->update(['is_active' => true]);

    $postRes = $this->withHeader('Authorization', 'Bearer ' . $merchant->api_key)
        ->postJson('/api/public-reports', sampleReportPayload());

    $postRes->assertCreated()
        ->assertJsonStructure(['id', 'merchant', 'url'])
        ->assertJsonPath('merchant', 'Warung Bu Siti');

    $id = $postRes->json('id');

    $this->getJson("/api/public-reports/{$id}")
        ->assertOk()
        ->assertJsonPath('merchant_id', $merchant->id)
        ->assertJsonPath('purchase_items_monthly.0.item_name', 'Sunlight');

    $this->get("/r/{$id}")
        ->assertOk()
        ->assertSee('Warung Bu Siti')
        ->assertSee('Sunlight')
        ->assertSee('10 pcs');
});

test('super admin can manage merchants and merchant accounts are strictly isolated', function () {
    $superAdmin = User::factory()->create([
        'email' => 'admin@kulapos.com',
        'password' => 'admin123',
        'role' => 'super_admin',
    ]);

    // Super admin mendaftarkan Merchant A dan Merchant B
    $this->actingAs($superAdmin)
        ->post('/admin/merchants', [
            'merchant_name' => 'Toko Kopi A',
            'owner_name' => 'Owner A',
            'email' => 'a@merchant.com',
            'password' => 'secret123',
        ])
        ->assertRedirect('/admin/merchants');

    $this->actingAs($superAdmin)
        ->post('/admin/merchants', [
            'merchant_name' => 'Resto Bakso B',
            'owner_name' => 'Owner B',
            'email' => 'b@merchant.com',
            'password' => 'secret123',
        ])
        ->assertRedirect('/admin/merchants');

    $merchantA = Merchant::query()->where('name', 'Toko Kopi A')->firstOrFail();
    $merchantB = Merchant::query()->where('name', 'Resto Bakso B')->firstOrFail();

    // Kirim laporan masing-masing merchant via API Key
    $idA = $this->withHeader('X-Merchant-Key', $merchantA->api_key)
        ->postJson('/api/public-reports', sampleReportPayload('Toko Kopi A'))
        ->assertCreated()
        ->json('id');

    $idB = $this->withHeader('X-Merchant-Key', $merchantB->api_key)
        ->postJson('/api/public-reports', sampleReportPayload('Resto Bakso B'))
        ->assertCreated()
        ->json('id');

    // Flush session Super Admin sebelum simulasi login Merchant A
    $this->flushSession();

    // Merchant A login -> hanya melihat Toko Kopi A, tidak melihat Resto Bakso B
    $this->actingAs($merchantA->user)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Toko Kopi A')
        ->assertSee($merchantA->api_key)
        ->assertDontSee('Resto Bakso B');

    // Merchant A tidak boleh mengakses kelola merchant
    $this->actingAs($merchantA->user)
        ->get('/admin/merchants')
        ->assertForbidden();

    // Merchant A tidak boleh menghapus laporan Merchant B
    $this->actingAs($merchantA->user)
        ->delete("/admin/reports/{$idB}")
        ->assertForbidden();

    expect(PublicReport::query()->find($idB))->not->toBeNull();

    // Merchant A boleh menghapus laporannya sendiri
    $this->actingAs($merchantA->user)
        ->delete("/admin/reports/{$idA}")
        ->assertRedirect('/admin');

    expect(PublicReport::query()->find($idA))->toBeNull();

    // Super admin dapat melihat laporan Merchant B dan menonaktifkan Merchant B
    $this->actingAs($superAdmin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Resto Bakso B');

    $this->actingAs($superAdmin)
        ->post("/admin/merchants/{$merchantB->id}/toggle")
        ->assertRedirect('/admin/merchants');

    expect($merchantB->fresh()->is_active)->toBeFalse();
});
