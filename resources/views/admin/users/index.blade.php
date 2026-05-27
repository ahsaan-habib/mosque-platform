@php($title = 'Admins')
@extends('admin.layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="section-kicker">Admins</p>
            <h1 class="section-title">Manage admin access</h1>
            <p class="section-copy">Create additional admin users and change your own password from one place.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
            <section class="glass-card p-6">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="section-kicker">Current Admins</p>
                        <h2 class="section-title text-2xl">Admin user list</h2>
                    </div>
                    <p class="text-sm text-slate-500">{{ $admins->count() }} admin account{{ $admins->count() === 1 ? '' : 's' }}</p>
                </div>

                <div class="mt-5 grid gap-4">
                    @foreach ($admins as $admin)
                        <article class="rounded-[1.4rem] border border-emerald-900/10 bg-white px-5 py-4">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-900">{{ $admin->name }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ $admin->email }}</p>
                                </div>
                                @if ($currentAdmin->is($admin))
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-800">You</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-600">Admin</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <div class="space-y-6">
                <section class="glass-card p-6">
                    <p class="section-kicker">Password</p>
                    <h2 class="section-title text-2xl">Change your password</h2>
                    <form method="POST" action="{{ route('admin.users.password') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="form-label">Current password</label>
                            <input class="form-input" type="password" name="current_password" required>
                        </div>
                        <div>
                            <label class="form-label">New password</label>
                            <input class="form-input" type="password" name="password" required>
                        </div>
                        <div>
                            <label class="form-label">Confirm new password</label>
                            <input class="form-input" type="password" name="password_confirmation" required>
                        </div>
                        <button class="admin-button">Update password</button>
                    </form>
                </section>

                <section class="glass-card p-6">
                    <p class="section-kicker">New Admin</p>
                    <h2 class="section-title text-2xl">Create another admin user</h2>
                    <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="form-label">Name</label>
                            <input class="form-input" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input class="form-input" type="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Temporary password</label>
                            <input class="form-input" type="password" name="password" required>
                        </div>
                        <div>
                            <label class="form-label">Confirm password</label>
                            <input class="form-input" type="password" name="password_confirmation" required>
                        </div>
                        <button class="admin-button">Create admin</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
