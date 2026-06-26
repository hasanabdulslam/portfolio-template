{{-- ACTIVITIES --}}
<section id="activities" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_activities_kicker', __('site.activities_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_activities_title', __('site.activities_title')) }}</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            @forelse ($activities as $activity)
                <div class="reveal p-6 rounded-2xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5 hover:border-brand-400/40 transition shadow-sm dark:shadow-none">
                    <p class="mono text-xs text-slate-500">{{ $activity->activity_date->format('M Y') }}</p>
                    <h3 class="font-semibold text-slate-900 dark:text-white mt-1">{{ $activity->title() }}</h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm mt-2 leading-relaxed">{{ $activity->body() }}</p>
                </div>
            @empty
                <p class="text-slate-500 text-sm">{{ \App\Models\Setting::get('ui_activities_empty', __('site.activities_empty')) }}</p>
            @endforelse
        </div>
    </div>
</section>
