<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\PublicReport;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicReportController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $apiKey = trim((string) (
            $request->bearerToken()
            ?: $request->header('X-Merchant-Key')
            ?: $request->input('api_key', '')
        ));

        if ($apiKey === '') {
            return response()->json([
                'error' => 'API Key merchant wajib diisi di KulaPOS (Pengaturan → Toko → Laporan Online).',
            ], 401);
        }

        $merchant = Merchant::query()->where('api_key', $apiKey)->first();
        if (! $merchant) {
            return response()->json([
                'error' => 'API Key merchant tidak valid.',
            ], 401);
        }

        if (! $merchant->is_active) {
            return response()->json([
                'error' => 'Akun merchant sedang dinonaktifkan oleh Super Admin.',
            ], 403);
        }

        $validated = $request->validate([
            'store_name' => ['nullable', 'string', 'max:255'],
            'store_address' => ['nullable', 'string', 'max:500'],
            'store_phone' => ['nullable', 'string', 'max:64'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'sync_type' => ['nullable', 'string', 'in:manual,auto'],
            'snapshot_at' => ['nullable', 'string'],
            'summary' => ['required', 'array'],
            'top_products' => ['nullable', 'array'],
            'revenue_by_day' => ['nullable', 'array'],
            'payment_method_stats' => ['nullable', 'array'],
            'purchase_month_label' => ['nullable', 'string', 'max:100'],
            'purchase_items_monthly' => ['nullable', 'array'],
            'schema_version' => ['nullable', 'integer'],
        ]);

        $summary = $validated['summary'];
        $snapshotAt = now();
        if (! empty($validated['snapshot_at'])) {
            try {
                $snapshotAt = Carbon::parse($validated['snapshot_at']);
            } catch (\Throwable) {
                $snapshotAt = now();
            }
        }

        $report = new PublicReport([
            'merchant_id' => $merchant->id,
            'store_name' => $validated['store_name'] ?: $merchant->name,
            'store_address' => $validated['store_address'] ?? $merchant->address,
            'store_phone' => $validated['store_phone'] ?? $merchant->phone,
            'timezone' => $validated['timezone'] ?? 'WIB',
            'sync_type' => $validated['sync_type'] ?? 'manual',
            'snapshot_at' => $snapshotAt,
            'today_revenue' => (float) ($summary['today_revenue'] ?? 0),
            'today_count' => (int) ($summary['today_count'] ?? 0),
            'month_revenue' => (float) ($summary['month_revenue'] ?? 0),
            'month_profit' => (float) ($summary['month_profit'] ?? 0),
            'month_purchase' => (float) ($summary['month_purchase'] ?? 0),
            'payload' => $validated,
        ]);
        $report->save();

        // Simpan ID & nama merchant pada payload agar konsisten saat dibaca via API
        $payload = $report->payload;
        $payload['id'] = $report->id;
        $payload['merchant_id'] = $merchant->id;
        $payload['merchant_name'] = $merchant->name;
        $report->payload = $payload;
        $report->save();

        return response()->json([
            'id' => $report->id,
            'merchant' => $merchant->name,
            'url' => url("/r/{$report->id}"),
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $report = PublicReport::query()->find($id);

        if (! $report) {
            return response()->json(['error' => 'Laporan tidak ditemukan.'], 404);
        }

        $payload = is_array($report->payload) ? $report->payload : [];
        $payload['id'] = $report->id;

        return response()->json($payload, 200);
    }
}
