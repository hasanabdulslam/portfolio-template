@extends('layouts.admin')
@section('title','My Account')
@section('content')
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">My Account</h1>
    <p class="text-sm text-slate-500 mb-8">عدّل بيانات تسجيل الدخول: الاسم، الإيميل، وكلمة المرور.</p>

    @if (session('status'))
        <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-sm">
            {{ session('status') }}
        </div>
    @endif

    {{-- بيانات الحساب: الاسم + الإيميل --}}
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-6 mb-8 max-w-xl">
        <h2 class="text-lg font-bold text-violet-500 mb-5">Account details</h2>
        <form method="POST" action="{{ route('admin.account.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Email (login)</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr"
                       class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold">Save details</button>
        </form>
    </div>

    {{-- كلمة المرور --}}
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-6 max-w-xl">
        <h2 class="text-lg font-bold text-violet-500 mb-5">Change password</h2>
        <form method="POST" action="{{ route('admin.account.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Current password</label>
                <input type="password" name="current_password" dir="ltr"
                       class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">New password</label>
                <input type="password" name="password" dir="ltr"
                       class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Confirm new password</label>
                <input type="password" name="password_confirmation" dir="ltr"
                       class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
            </div>
            <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold">Change password</button>
        </form>
    </div>
@endsection
