{{-- SERVICES --}}
<section id="services" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5 bg-slate-50 dark:bg-white/[0.015]">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_services_kicker', __('site.services_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_services_title', __('site.services_title')) }}</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @forelse ($services as $service)
                <div class="tilt reveal group p-6 rounded-2xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5 hover:border-brand-400/40 transition-all duration-200 shadow-sm dark:shadow-none">
                    <div class="text-3xl mb-4">{{ $service->icon }}</div>
                    <h3 class="font-semibold text-lg text-slate-900 dark:text-white mb-2 group-hover:text-brand-500 dark:group-hover:text-brand-400 transition">{{ $service->title() }}</h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">{{ $service->description() }}</p>
                </div>
            @empty
                <p class="text-slate-500">—</p>
            @endforelse
        </div>
    </div>
</section>
