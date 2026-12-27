<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\PublicReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $ownMerchant = $isSuperAdmin ? null : $user->merchant;

        $search = trim((string) $request->query('q', ''));
        $syncType = trim((string) $request->query('sync_type', ''));
        $selectedId = trim((string) $request->query('report', ''));
        $filterMerchantId = $isSuperAdmin ? $request->integer('merchant_id') : 0;

        $baseQuery = PublicReport::query()->with('merchant');

        if (! $isSuperAdmin) {
            if ($ownMerchant) {
                $baseQuery->where('merchant_id', $ownMerchant->id);
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        } elseif ($filterMerchantId > 0) {
            $baseQuery->where('merchant_id', $filterMerchantId);
        }

        $totalReportsCount = (clone $baseQuery)->count();

        $listQuery = (clone $baseQuery)->latest('created_at');

        if ($search !== '') {
            $listQuery->where(function ($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                    ->orWhere('store_address', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        if (in_array($syncType, ['manual', 'auto'], true)) {
            $listQuery->where('sync_type', $syncType);
        }

        $reports = $listQuery->paginate(15)->withQueryString();

        $activeReport = null;
        if ($selectedId !== '') {
            $activeReport = (clone $baseQuery)->where('id', $selectedId)->first();
        } else {
            $activeReport = (clone $baseQuery)->latest('created_at')->first();
        }

        $merchants = $isSuperAdmin
            ? Merchant::query()->orderBy('name')->get()
            : collect();

        return view('admin.dashboard', [
            'isSuperAdmin' => $isSuperAdmin,
            'ownMerchant' => $ownMerchant,
            'merchants' => $merchants,
            'filterMerchantId' => $filterMerchantId,
            'reports' => $reports,
            'activeReport' => $activeReport,
            'search' => $search,
            'syncType' => $syncType,
            'totalReportsCount' => $totalReportsCount,
        ]);
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();
        $report = PublicReport::query()->findOrFail($id);

        if (! $user->isSuperAdmin()) {
            $ownMerchant = $user->merchant;
            abort_if(! $ownMerchant || $report->merchant_id !== $ownMerchant->id, 403);
        }

        $report->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Laporan berhasil dihapus.');
    }
}
