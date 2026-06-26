{{-- ABOUT --}}
<section id="about" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5">
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-12 reveal">
        <div>
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_about_kicker', __('site.about_kicker')) }}</p>
            <h2 class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_about_title', __('site.about_title')) }}</h2>
        </div>
        <div class="md:col-span-2 text-slate-600 dark:text-slate-300 leading-relaxed space-y-4">
            <p>{{ \App\Models\Setting::get('about_p1', __('site.about_p1')) }}</p>
            <p>{{ \App\Models\Setting::get('about_p2', __('site.about_p2')) }}</p>
            <div class="flex flex-wrap gap-2 pt-3">
                @foreach ($skills as $skill)
                    <span class="mono px-3 py-1 rounded-md bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 text-xs">{{ $skill->name }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>
