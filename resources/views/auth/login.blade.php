<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center px-6">
    <div class="w-full max-w-sm">
        <h1 class="text-2xl font-bold text-white mb-1">Admin Login</h1>
        <p class="text-slate-500 text-sm mb-8">Sign in to manage your site content.</p>

        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-400 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-400">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 font-semibold transition">Sign in</button>
        </form>
        <a href="/" class="block text-center text-sm text-slate-500 hover:text-slate-300 mt-6">← Back to site</a>
    </div>
</body>
</html>
