{{-- HERO --}}
<section class="relative md:min-h-screen flex items-center pt-28 pb-16 px-6 overflow-hidden grid-bg">
    <div class="absolute top-1/4 -end-40 w-[32rem] h-[32rem] bg-brand-500/20 rounded-full blur-[120px] animate-glow"></div>
    <div class="absolute bottom-0 -start-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-[120px] animate-glow"></div>

    <div class="max-w-6xl mx-auto relative grid md:grid-cols-5 gap-12 items-center w-full">
        {{-- Left: text --}}
        <div class="md:col-span-3">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-brand-500/30 bg-brand-500/5 dark:border-brand-400/30 dark:bg-brand-400/5 mono text-xs text-brand-600 dark:text-brand-400 mb-6">
                <span class="w-2 h-2 rounded-full bg-green-500 dark:bg-green-400 animate-pulse"></span>
                {{ \App\Models\Setting::get('hero_role', \App\Models\Setting::get('ui_role', __('site.role'))) }}
            </div>
            <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold leading-[1.1] text-slate-900 dark:text-white">
                {{ \App\Models\Setting::get('hero_title', \App\Models\Setting::get('ui_hero_title', __('site.hero_title'))) }}
            </h1>
            <p class="mt-6 text-lg text-slate-600 dark:text-slate-400 max-w-xl leading-relaxed">
                {{ \App\Models\Setting::get('hero_subtitle', \App\Models\Setting::get('ui_hero_subtitle', __('site.hero_subtitle'))) }}
            </p>
            @if (\App\Models\Setting::get('hero_availability'))
                <p class="mt-4 inline-flex items-center gap-2 mono text-xs text-brand-600 dark:text-brand-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 dark:bg-green-400"></span>
                    {{ \App\Models\Setting::get('hero_availability') }}
                </p>
            @endif

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="#contact" class="px-6 py-3 rounded-lg bg-brand-500 hover:bg-brand-400 text-white dark:text-slate-950 font-semibold transition">{{ \App\Models\Setting::get('ui_hero_cta_contact', __('site.hero_cta_contact')) }}</a>
                <a href="#projects" class="px-6 py-3 rounded-lg border border-slate-300 dark:border-white/10 hover:border-brand-500 dark:hover:border-brand-400/50 text-slate-700 dark:text-slate-200 font-semibold transition mono">{{ \App\Models\Setting::get('ui_hero_cta_projects', __('site.hero_cta_projects')) }}</a>
                {{-- زر تحميل السيرة الذاتية --}}
                <a href="{{ \App\Models\Setting::file('cv_file', asset('cv.pdf')) }}" download class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-slate-300 dark:border-white/10 hover:border-brand-500 dark:hover:border-brand-400/50 text-slate-700 dark:text-slate-200 font-semibold transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    {{ \App\Models\Setting::get('ui_hero_cta_cv', __('site.hero_cta_cv')) }}
                </a>
            </div>
        </div>

        {{-- Right: photo --}}
        <div class="md:col-span-2 flex justify-center md:justify-end">
            <div class="relative animate-float">
                <div class="absolute -inset-4 bg-gradient-to-tr from-brand-500/30 to-indigo-500/20 rounded-3xl blur-2xl"></div>
                <div class="relative rounded-3xl overflow-hidden border border-slate-200 dark:border-white/10 w-60 md:w-72 shadow-2xl">
                    <img src="{{ \App\Models\Setting::file('profile_image', asset('images/hasan.png')) }}" alt="{{ \App\Models\Setting::get('site_name', 'Hasan Abdulsalam Mohammed') }}" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-4 -end-4 mono text-xs bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/10 rounded-lg px-3 py-2 text-brand-600 dark:text-brand-400 shadow-xl">
                    {{ \App\Models\Setting::get('ui_dev_badge', '</developer>') }}
                </div>
            </div>
        </div>

        {{-- Terminal الحي تحت الهيرو --}}
        <div class="md:col-span-5 mt-6">
            @include('partials.terminal')
        </div>
    </div>
</section>
