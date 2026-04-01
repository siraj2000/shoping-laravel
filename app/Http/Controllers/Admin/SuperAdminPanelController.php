<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Support\PasswordRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SuperAdminPanelController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLog
    ) {
    }

    public function index(): View
    {
        $this->authorize('manageAdmins', User::class);

        $stats = [
            'users' => User::query()->count(),
            'admins' => User::query()->whereIn('role', ['admin', 'super_admin'])->count(),
            'products' => Product::query()->count(),
            'variants' => ProductVariant::query()->count(),
            'categories' => Category::query()->count(),
            'attributes' => Attribute::query()->count(),
            'orders' => Order::query()->count(),
            'revenue' => (float) Order::query()->where('status', 'completed')->sum('total_price'),
        ];

        $users = User::query()
            ->where('role', '!=', 'super_admin')
            ->latest()
            ->paginate(20);
        $settings = $this->settingsPayload();

        return view('admin.super-dashboard', [
            'stats' => $stats,
            'users' => $users,
            'settings' => $settings,
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageAdmins', User::class);

        $before = $user->only(['role', 'is_active', 'blocked_at', 'block_reason']);
        $validated = $request->validate([
            'role' => 'required|in:user,admin,super_admin',
            'is_active' => 'nullable|boolean',
            'block_reason' => 'nullable|string|max:255',
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'super_admin') {
            return redirect()->route('super-admin.dashboard')->with('error', __('shop.admin.super_admin_self_downgrade_blocked'));
        }

        $user->update([
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'blocked_at' => $request->boolean('is_active', true) ? null : now(),
            'block_reason' => $request->boolean('is_active', true) ? null : ($validated['block_reason'] ?? null),
        ]);
        $this->activityLog->logModelChange($request, 'user.role_changed', $user, $before, $user->fresh()->only(['role', 'is_active', 'blocked_at', 'block_reason']));

        return redirect()->route('super-admin.dashboard')->with('success', __('shop.admin.super_admin_role_updated'));
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $this->authorize('manageAdmins', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', PasswordRules::defaults()],
            'role' => 'required|in:admin,super_admin',
        ]);

        $admin = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);
        $this->activityLog->logModelChange($request, 'admin.created', $admin, null, $admin->toArray());

        return redirect()->route('super-admin.dashboard')->with('success', __('shop.admin.super_admin_created'));
    }

    public function destroyAdmin(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageAdmins', User::class);

        if ($user->id === $request->user()->id) {
            return redirect()->route('super-admin.dashboard')->with('error', __('shop.admin.super_admin_delete_self_blocked'));
        }

        if (! in_array($user->role, ['admin', 'super_admin'], true)) {
            return redirect()->route('super-admin.dashboard')->with('error', __('shop.admin.super_admin_delete_only_admins'));
        }

        if ($user->isSuperAdmin()) {
            $superAdminsCount = User::query()->where('role', 'super_admin')->count();

            if ($superAdminsCount <= 1) {
                return redirect()->route('super-admin.dashboard')->with('error', __('shop.admin.super_admin_last_super_blocked'));
            }
        }

        $before = $user->toArray();
        $user->delete();
        $this->activityLog->logModelChange($request, 'admin.deleted', $user, $before, null);

        return redirect()->route('super-admin.dashboard')->with('success', __('shop.admin.super_admin_deleted'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->authorize('update', StoreSetting::make());

        $before = $this->settingsPayload();
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'nullable|email|max:255',
            'store_phone' => 'nullable|string|max:50',
            'store_address' => 'nullable|string|max:500',
            'footer_tagline' => 'nullable|string|max:1000',
            'facebook_url' => 'nullable|url|max:2048',
            'instagram_url' => 'nullable|url|max:2048',
            'twitter_url' => 'nullable|url|max:2048',
        ]);

        foreach ($validated as $key => $value) {
            StoreSetting::setValue($key, $value);
        }
        $this->activityLog->log($request, 'settings.updated', StoreSetting::class, null, $before, $validated);

        return redirect()->route('super-admin.dashboard')->with('success', __('shop.admin.super_admin_settings_updated'));
    }

    private function settingsPayload(): array
    {
        return [
            'store_name' => StoreSetting::getValue('store_name', __('shop.brand')),
            'store_email' => StoreSetting::getValue('store_email'),
            'store_phone' => StoreSetting::getValue('store_phone'),
            'store_address' => StoreSetting::getValue('store_address'),
            'footer_tagline' => StoreSetting::getValue('footer_tagline', __('shop.footer.tagline')),
            'facebook_url' => StoreSetting::getValue('facebook_url'),
            'instagram_url' => StoreSetting::getValue('instagram_url'),
            'twitter_url' => StoreSetting::getValue('twitter_url'),
        ];
    }
}
