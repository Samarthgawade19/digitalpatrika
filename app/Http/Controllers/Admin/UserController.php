<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $users = User::query()
            ->withCount(['invitations', 'orders'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->when($request->query('role'), fn ($query, $role) => $query->where('role', $role))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function show(User $user): View
    {
        $user->load([
            'invitations' => fn ($q) => $q->with('template:id,name,name_mr', 'plan:id,name,name_mr')->latest(),
            'orders' => fn ($q) => $q->with('plan:id,name')->latest(),
        ]);

        return view('admin.users.show', compact('user'));
    }

    public function toggleActive(Request $request, User $user, ActivityLogger $activity): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', __('admin.users.self_deactivate'));
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();
        $activity->log($user->is_active ? 'admin.user_activated' : 'admin.user_deactivated', $user, ['email' => $user->email]);

        return back()->with('success', $user->is_active ? __('admin.users.activated') : __('admin.users.deactivated'));
    }
}
