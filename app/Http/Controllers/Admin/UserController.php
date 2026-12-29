<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));

        $users = User::query()
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(fn ($sub) => $sub->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->latest('id')
            ->cursorPaginate(25)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function toggleActive(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'لا يمكنك إيقاف حسابك الشخصي.']);
        }

        $next = ! $user->is_active;
        $user->update([
            'is_active' => $next,
            'suspended_reason' => $next ? null : trim((string) $request->input('reason', 'مخالفة سياسات المنصة')),
        ]);

        $audit->log($next ? 'admin.user_activated' : 'admin.user_suspended', $request->user(), $user);

        return back()->with('status', $next ? 'تم تفعيل حساب المستخدم.' : 'تم إيقاف حساب المستخدم.');
    }

    public function toggleBadge(Request $request, User $user, string $badge, AuditLogger $audit): RedirectResponse
    {
        if (! in_array($badge, ['verified', 'top_rated'], true)) {
            abort(404);
        }

        $column = $badge === 'verified' ? 'is_verified' : 'is_top_rated';
        $next = ! (bool) $user->{$column};
        $user->update([$column => $next]);

        $audit->log('admin.user_badge_toggled', $request->user(), $user, [
            'badge' => $badge,
            'enabled' => $next,
        ]);

        return back()->with('status', 'تم تحديث شارات المستخدم.');
    }

    public function updateRole(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'لا يمكنك تغيير صلاحية حسابك الشخصي.']);
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['client', 'freelancer', 'admin'])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_merge(['*'], array_keys((array) config('shagalni.admin_permissions', []))))],
        ]);

        $newRole = UserRole::from((string) $validated['role']);
        $previousRole = $user->role->value;

        $permissions = $newRole === UserRole::Admin
            ? (empty($validated['permissions']) ? ['*'] : array_values(array_unique($validated['permissions'])))
            : null;

        $user->forceFill([
            'role' => $newRole,
            'admin_permissions' => $permissions,
        ])->save();

        $audit->log('admin.user_role_updated', $request->user(), $user, [
            'from' => $previousRole,
            'to' => $newRole->value,
            'permissions' => $permissions,
        ]);

        $message = $newRole === UserRole::Admin
            ? "تمت ترقية {$user->name} إلى مشرف (Admin) بنجاح."
            : "تم تحويل {$user->name} إلى دور {$newRole->label()}.";

        return back()->with('status', $message);
    }
}
