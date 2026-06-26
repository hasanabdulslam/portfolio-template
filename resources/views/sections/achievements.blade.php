{{-- ACHIEVEMENTS --}}
<section id="achievements" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5 bg-slate-50 dark:bg-white/[0.015]">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_achievements_kicker', __('site.achievements_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_achievements_title', __('site.achievements_title')) }}</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            @forelse ($achievements as $ach)
                <div class="reveal flex items-start gap-3 p-5 rounded-2xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5">
                    <span class="mt-1 text-brand-500 dark:text-brand-400 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.562.562 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                    </span>
                    <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed">{{ $ach->text() }}</p>
                </div>
            @empty
                <p class="text-slate-500 text-sm">—</p>
            @endforelse
        </div>
    </div>
</section>
