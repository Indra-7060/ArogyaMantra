<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** Staff accounts (super_admin only, via can.access:users). */
class UserController extends AdminController
{
    public const STAFF_ROLES = ['editor', 'admin', 'super_admin'];

    public const MODULES = [
        'dashboard' => 'Dashboard', 'products' => 'Products', 'categories' => 'Categories', 'inventory' => 'Inventory',
        'orders' => 'Orders', 'customers' => 'Customers', 'coupons' => 'Coupons', 'enquiries' => 'Enquiries',
        'content' => 'Website content', 'services' => 'Treatments & services', 'faqs' => 'FAQs', 'blog' => 'Blog',
        'testimonials' => 'Testimonials', 'gallery' => 'Gallery', 'banners' => 'Banners', 'settings' => 'Settings', 'users' => 'Admin users',
    ];

    public function index()
    {
        $users = User::where('role', '!=', 'customer')->orderByRaw("FIELD(role, 'super_admin', 'admin', 'editor')")->orderBy('name')->get();

        return view('admin.users.index', ['users' => $users, 'modules' => self::MODULES]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User, 'roles' => $this->roleOptions()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(self::STAFF_ROLES)],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user = new User;
        $user->fill(['name' => $data['name'], 'email' => strtolower($data['email']), 'phone' => $data['phone'] ?? null, 'password' => $data['password']]);
        $user->forceFill(['role' => $data['role'], 'is_active' => true, 'email_verified_at' => now()])->save();

        return redirect()->route('admin.users.index')->with('success', "{$user->name} can now sign in as {$user->role_label}.");
    }

    public function edit(User $user)
    {
        abort_if($user->role === 'customer', 404);

        return view('admin.users.form', ['user' => $user, 'roles' => $this->roleOptions()]);
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->role === 'customer', 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(self::STAFF_ROLES)],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);
        $active = $request->boolean('is_active');

        DB::transaction(function () use ($request, $user, $data, $active) {
            $losesSuperAdmin = $user->role === 'super_admin' && $user->is_active && ($data['role'] !== 'super_admin' || ! $active);
            if ($user->is($request->user()) && ($data['role'] !== $user->role || ! $active)) {
                throw ValidationException::withMessages(['role' => 'You cannot change your own role or deactivate your own account. Ask another super administrator.']);
            }
            if ($losesSuperAdmin && ! $this->hasOtherActiveSuperAdmin($user)) {
                throw ValidationException::withMessages(['role' => 'This is the last active super administrator — at least one must remain.']);
            }

            $user->fill(['name' => $data['name'], 'email' => strtolower($data['email']), 'phone' => $data['phone'] ?? null]);
            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->forceFill(['role' => $data['role'], 'is_active' => $active])->save();
        });

        return redirect()->route('admin.users.index')->with('success', "{$user->name}'s account saved.");
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->role === 'customer', 404);
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($user->role === 'super_admin' && $user->is_active && ! $this->hasOtherActiveSuperAdmin($user)) {
            return back()->with('error', 'This is the last active super administrator and cannot be deleted.');
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "{$user->name}'s admin account was removed.");
    }

    protected function hasOtherActiveSuperAdmin(User $user): bool
    {
        return User::where('role', 'super_admin')->where('is_active', true)->whereKeyNot($user->id)->lockForUpdate()->exists();
    }

    protected function roleOptions(): array
    {
        return collect(self::STAFF_ROLES)->mapWithKeys(fn ($r) => [$r => User::ROLES[$r]])->all();
    }
}
