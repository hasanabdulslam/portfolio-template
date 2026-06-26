{{-- LANGUAGES --}}
<section id="languages" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_languages_kicker', __('site.languages_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_languages_title', __('site.languages_title')) }}</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($languages as $lang)
                <div class="reveal p-5 rounded-2xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5 text-center">
                    <h3 class="font-semibold text-slate-900 dark:text-white">{{ $lang->name() }}</h3>
                    <p class="text-sm text-brand-600 dark:text-brand-400 mono mt-1">{{ $lang->level() }}</p>
                </div>
            @empty
                <p class="text-slate-500 text-sm">—</p>
            @endforelse
        </div>
    </div>
</section>
