@extends('admin.layouts.app')

@section('title', 'Admin users')
@section('subtitle', 'Staff who can sign in to this admin panel. Customers are managed under Shop → Customers.')
@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add admin user</a>
@endsection

@section('content')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last sign in</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @foreach ($users as $user)
                        <tr>
                            <td class="min-w-[14rem]"><span class="font-medium">{{ $user->name }}</span>
                                @if ($user->is(auth()->user()))<span class="badge ml-1 bg-cream text-ink-soft">You</span>@endif
                                <span class="block text-xs text-ink-muted">{{ $user->email }}</span></td>
                            <td class="whitespace-nowrap">{{ $user->role_label }}</td>
                            <td>@include('admin.partials.badge', ['status' => $user->is_active ? 'active' : 'cancelled', 'label' => $user->is_active ? 'Active' : 'Disabled'])</td>
                            <td class="whitespace-nowrap text-ink-soft">{{ $user->last_login_at?->format('d M Y, h:i a') ?? 'Never' }}</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                @unless ($user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Remove this admin account? They will no longer be able to sign in.')">
                                        @csrf @method('DELETE')
                                        <button class="btn-ghost btn-sm text-ink-muted" title="Remove"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Remove</span></button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <section class="mt-10">
        <h2 class="mb-1 text-2xl">What each role can access</h2>
        <p class="mb-3 text-sm text-ink-muted">Roles are fixed in the application. Super administrators can access everything, including this page.</p>
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th>Section</th>@foreach (['editor', 'admin', 'super_admin'] as $role)<th class="text-center">{{ \App\Models\User::ROLES[$role] }}</th>@endforeach</tr></thead>
                    <tbody class="divide-y divide-beige/60">
                        @foreach ($modules as $module => $label)
                            <tr>
                                <td>{{ $label }}</td>
                                @foreach (['editor', 'admin', 'super_admin'] as $role)
                                    @php $allowed = $role === 'super_admin' || in_array($module, \App\Models\User::PERMISSIONS[$role] ?? [], true); @endphp
                                    <td class="text-center">
                                        @if ($allowed)
                                            <i data-lucide="check" class="mx-auto h-4 w-4 text-leaf-600"></i><span class="sr-only">Yes</span>
                                        @else
                                            <i data-lucide="x" class="mx-auto h-4 w-4 text-ink-muted/50"></i><span class="sr-only">No</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
