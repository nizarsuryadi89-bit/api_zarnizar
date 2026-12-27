<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminMerchantController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $search = trim((string) $request->query('q', ''));

        $query = Merchant::query()
            ->with('user')
            ->withCount('reports')
            ->latest('created_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('email', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $merchants = $query->paginate(20)->withQueryString();

        return view('admin.merchants', [
            'merchants' => $merchants,
            'search' => $search,
            'totalMerchants' => Merchant::query()->count(),
            'activeMerchants' => Merchant::query()->where('is_active', true)->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $validated = $request->validate([
            'merchant_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'phone' => ['nullable', 'string', 'max:64'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $merchant = DB::transaction(function () use ($validated) {
            $user = User::query()->create([
                'name' => $validated['owner_name'],
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'role' => 'merchant',
            ]);

            return Merchant::query()->create([
                'user_id' => $user->id,
                'name' => trim($validated['merchant_name']),
                'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
                'address' => ! empty($validated['address']) ? trim($validated['address']) : null,
                'api_key' => Merchant::generateApiKey(),
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('admin.merchants.index')
            ->with('status', "Merchant \"{$merchant->name}\" berhasil didaftarkan.")
            ->with('created_merchant', [
                'name' => $merchant->name,
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'api_key' => $merchant->api_key,
            ]);
    }

    public function update(Request $request, Merchant $merchant): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $validated = $request->validate([
            'merchant_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($merchant->user_id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'max:100'],
            'phone' => ['nullable', 'string', 'max:64'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($merchant, $validated) {
            $merchant->update([
                'name' => trim($validated['merchant_name']),
                'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
                'address' => ! empty($validated['address']) ? trim($validated['address']) : null,
            ]);

            $userData = [
                'name' => trim($validated['owner_name']),
                'email' => strtolower(trim($validated['email'])),
            ];
            if (! empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }
            $merchant->user()->update($userData);
        });

        return redirect()
            ->route('admin.merchants.index')
            ->with('status', "Data merchant \"{$merchant->name}\" berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, Merchant $merchant): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $merchant->update(['is_active' => ! $merchant->is_active]);
        $label = $merchant->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.merchants.index')
            ->with('status', "Merchant \"{$merchant->name}\" berhasil {$label}.");
    }

    public function regenerateKey(Request $request, Merchant $merchant): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $merchant->update(['api_key' => Merchant::generateApiKey()]);

        return redirect()
            ->route('admin.merchants.index')
            ->with('status', "API Key baru untuk \"{$merchant->name}\" telah dibuat.");
    }

    public function destroy(Request $request, Merchant $merchant): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $name = $merchant->name;
        DB::transaction(function () use ($merchant) {
            $merchant->reports()->delete();
            $user = $merchant->user;
            $merchant->delete();
            if ($user && ! $user->isSuperAdmin()) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.merchants.index')
            ->with('status', "Merchant \"{$name}\" beserta akunnya telah dihapus.");
    }
}
