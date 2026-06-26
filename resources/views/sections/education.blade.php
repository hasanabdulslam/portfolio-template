{{-- EDUCATION --}}
<section id="education" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5 bg-slate-50 dark:bg-white/[0.015]">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_education_kicker', __('site.education_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_education_title', __('site.education_title')) }}</h2>
        </div>
        <div class="space-y-8 border-s border-slate-200 dark:border-white/10 ms-2">
            @forelse ($education as $edu)
                <div class="reveal ps-8 relative">
                    <span class="absolute -start-[5px] top-1.5 w-2.5 h-2.5 rounded-full bg-brand-500 dark:bg-brand-400 ring-4 ring-brand-500/15 dark:ring-brand-400/15"></span>
                    <p class="mono text-xs text-slate-500">{{ $edu->date_range }}</p>
                    <h3 class="font-semibold text-slate-900 dark:text-white mt-1">{{ $edu->degree() }}</h3>
                    <p class="text-sm text-brand-600 dark:text-brand-400">{{ $edu->institution }}</p>
                    @if ($edu->desc())
                        <p class="text-slate-600 dark:text-slate-400 text-sm mt-2 leading-relaxed max-w-2xl">{{ $edu->desc() }}</p>
                    @endif
                </div>
            @empty
                <p class="text-slate-500 text-sm">—</p>
            @endforelse
        </div>
    </div>
</section>
