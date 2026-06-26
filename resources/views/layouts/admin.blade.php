<!doctype html>
{{-- [1] نفس نظام الوضع التلقائي الذي بنيناه للموقع العام --}}
<html lang="en" class="scroll-smooth"
      x-data="{ dark: localStorage.getItem('theme') ? localStorage.getItem('theme') === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches }"
      x-bind:class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Dashboard</title>

    {{-- [2] سكربت منع وميض الألوان --}}
    <script>
        const saved = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (saved === 'dark' || (!saved && prefersDark)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = { darkMode: 'class' };   {{-- [3] تفعيل وضع dark بالكلاس --}}
    </script>
    <style>[x-cloak]{display:none!important}</style>
</head>
{{-- [4] الجسم: فاتح افتراضياً، داكن في الوضع الداكن --}}
<body class="bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 min-h-screen transition-colors duration-300">
    <div class="flex">
        {{-- [5] الشريط الجانبي --}}
        <aside class="w-60 min-h-screen border-e border-slate-200 dark:border-slate-800 px-4 py-6 hidden md:block bg-white dark:bg-slate-950 transition-colors">
            <a href="/" class="font-extrabold text-lg text-slate-900 dark:text-white block mb-8">Hasan<span class="text-violet-500">.</span> Admin</a>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Dashboard</a>
                <a href="{{ route('admin.services.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Services</a>
                <a href="{{ route('admin.projects.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.projects.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Projects</a>
                <a href="{{ route('admin.activities.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.activities.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Activities</a>
                <a href="{{ route('admin.experiences.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.experiences.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Experience</a>
                <a href="{{ route('admin.skills.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.skills.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Skills</a>
                <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Site Settings</a>
                <a href="{{ route('admin.sections.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.sections.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Sections (show/hide)</a>
                <a href="{{ route('admin.ui_labels.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.ui_labels.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">UI Labels</a>
                <a href="{{ route('admin.account.edit') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.account.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">My Account</a>
                <a href="{{ route('admin.terminal.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.terminal.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Terminal</a>
                <a href="{{ route('admin.education.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.education.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Education</a>
                <a href="{{ route('admin.certifications.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.certifications.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Certifications</a>
                <a href="{{ route('admin.achievements.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.achievements.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Achievements</a>
                <a href="{{ route('admin.languages.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.languages.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Languages</a>
                <a href="{{ route('admin.messages.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.messages.*') ? 'bg-violet-600 text-white' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900' }}">Messages</a>
            </nav>

            {{-- [6] زر تبديل الوضع + زر الخروج --}}
            <div class="mt-8 space-y-3">
                <button @click="dark = !dark; localStorage.setItem('theme', dark ? 'dark' : 'light')"
                        class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200">
                    <span x-text="dark ? '☀️ Light mode' : '🌙 Dark mode'"></span>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">Log out</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            @if (session('status'))
                <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-sm">
                    {{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>