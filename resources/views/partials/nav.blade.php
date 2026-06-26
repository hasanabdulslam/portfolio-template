@php
    $languages = [
        'en'  => 'EN · English',
        'ar'  => 'AR · العربية',
        'de'  => 'DE · Deutsch',
        'ckb' => 'KU · کوردیی ناوەندی',
        'bad' => 'KU · بادینی',
    ];
    $current = app()->getLocale();
    $logo = \App\Models\Setting::get('site_logo', '~/hasan');
@endphp
{{-- [1] الهيدر: خلفية بيضاء شفافة في الوضع الفاتح، وداكنة في الداكن (dark:) + حدود تتكيّف --}}
<header x-data="{ open: false, lang: false }" class="fixed top-0 inset-x-0 z-50 backdrop-blur-xl bg-white/80 dark:bg-[#070b14]/80 border-b border-slate-200 dark:border-white/5 transition-colors duration-300">
    <nav class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        {{-- [2] الشعار: نص داكن في الفاتح، أبيض في الداكن --}}
        <a href="/" class="mono font-bold text-lg tracking-tight text-slate-900 dark:text-white">
            {{ $logo }}
        </a>

        {{-- [3] روابط القائمة: لون رمادي متوسط، يتحول لداكن/أبيض عند المرور --}}
        <div class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-600 dark:text-slate-400">
            <a href="#about" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_about', __('site.nav_about')) }}</a>
            <a href="#services" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_services', __('site.nav_services')) }}</a>
            <a href="#projects" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_projects', __('site.nav_projects')) }}</a>
            <a href="#experience" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_experience', __('site.nav_experience')) }}</a>
            <a href="#education" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_education', __('site.nav_education')) }}</a>
            <a href="#certifications" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_certifications', __('site.nav_certifications')) }}</a>
            <a href="#activities" class="hover:text-slate-900 dark:hover:text-white transition">{{ \App\Models\Setting::get('ui_nav_activities', __('site.nav_activities')) }}</a>

            {{-- [4] زر تبديل الوضع: يقلب المتغيّر dark ويحفظه في localStorage --}}
            <button @click="dark = !dark; localStorage.setItem('theme', dark ? 'dark' : 'light')"
                    class="p-2 rounded-lg border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 hover:border-brand-500 dark:hover:border-brand-400/50 transition"
                    aria-label="Toggle theme">
                {{-- أيقونة الشمس: تظهر في الوضع الداكن (للتبديل نحو الفاتح) --}}
                <svg x-show="dark" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                {{-- أيقونة القمر: تظهر في الوضع الفاتح (للتبديل نحو الداكن) --}}
                <svg x-show="!dark" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </button>

            {{-- Language dropdown --}}
            <div class="relative" @click.outside="lang=false">
                {{-- [5] زر اللغة: حدود وألوان تتكيّف مع الوضعين --}}
                <button @click="lang=!lang" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-white/10 hover:border-brand-500 dark:hover:border-brand-400/50 text-slate-600 dark:text-slate-300 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                    <span class="mono text-xs uppercase">{{ $current }}</span>
                </button>
                {{-- [6] قائمة اللغات المنسدلة: خلفية بيضاء/داكنة حسب الوضع --}}
                <div x-show="lang" x-cloak x-transition class="absolute end-0 mt-2 w-56 rounded-xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/10 shadow-2xl overflow-hidden py-1">
                    @foreach ($languages as $code => $label)
                        <a href="{{ url('/lang/'.$code) }}" class="block px-4 py-2.5 text-sm {{ $current === $code ? 'text-brand-600 dark:text-brand-400 bg-slate-100 dark:bg-white/5' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            {{-- زر التواصل: لونه ثابت في الوضعين (لون العلامة) --}}
            <a href="#contact" class="inline-flex items-center px-4 py-2 rounded-lg bg-brand-500 text-white dark:text-slate-950 font-semibold hover:bg-brand-400 transition">{{ \App\Models\Setting::get('ui_nav_contact', __('site.nav_contact')) }}</a>
        </div>

        {{-- [7] زر القائمة للموبايل: لونه يتكيّف --}}
        <button @click="open=!open" class="lg:hidden text-slate-700 dark:text-slate-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </nav>

    {{-- [8] قائمة الموبايل: ألوان وحدود تتكيّف --}}
    <div x-show="open" x-cloak class="lg:hidden border-t border-slate-200 dark:border-white/5 px-6 py-4 flex flex-col gap-4 text-sm font-medium text-slate-700 dark:text-slate-300">
        <a @click="open=false" href="#about">{{ \App\Models\Setting::get('ui_nav_about', __('site.nav_about')) }}</a>
        <a @click="open=false" href="#services">{{ \App\Models\Setting::get('ui_nav_services', __('site.nav_services')) }}</a>
        <a @click="open=false" href="#projects">{{ \App\Models\Setting::get('ui_nav_projects', __('site.nav_projects')) }}</a>
        <a @click="open=false" href="#experience">{{ \App\Models\Setting::get('ui_nav_experience', __('site.nav_experience')) }}</a>
        <a @click="open=false" href="#education">{{ \App\Models\Setting::get('ui_nav_education', __('site.nav_education')) }}</a>
        <a @click="open=false" href="#certifications">{{ \App\Models\Setting::get('ui_nav_certifications', __('site.nav_certifications')) }}</a>
        <a @click="open=false" href="#achievements">{{ \App\Models\Setting::get('ui_nav_achievements', __('site.nav_achievements')) }}</a>
        <a @click="open=false" href="#languages">{{ \App\Models\Setting::get('ui_nav_languages', __('site.nav_languages')) }}</a>
        <a @click="open=false" href="#activities">{{ \App\Models\Setting::get('ui_nav_activities', __('site.nav_activities')) }}</a>

        {{-- [9] زر تبديل الوضع في الموبايل أيضاً --}}
        <button @click="dark = !dark; localStorage.setItem('theme', dark ? 'dark' : 'light')"
                class="flex items-center gap-2 text-start">
            <span x-text="dark ? '☀️ الوضع الفاتح' : '🌙 الوضع الداكن'"></span>
        </button>

        <div class="pt-3 border-t border-slate-200 dark:border-white/5 flex flex-wrap gap-2">
            @foreach ($languages as $code => $label)
                <a href="{{ url('/lang/'.$code) }}" class="px-2.5 py-1 rounded-md text-xs {{ $current === $code ? 'bg-brand-500 text-white dark:text-slate-950' : 'bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-300' }}">{{ strtoupper($code) }}</a>
            @endforeach
        </div>
    </div>
</header>