{{-- CERTIFICATIONS --}}
<section id="certifications" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_certifications_kicker', __('site.certifications_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_certifications_title', __('site.certifications_title')) }}</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            @forelse ($certifications as $cert)
                <div class="reveal flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5 hover:border-brand-400/40 transition shadow-sm dark:shadow-none">
                    @if ($cert->image)
                        <img src="{{ asset('storage/'.$cert->image) }}" alt="{{ $cert->name() }}" class="w-16 h-16 rounded-lg object-cover shrink-0">
                    @else
                        <div class="w-16 h-16 rounded-lg bg-brand-500/10 flex items-center justify-center shrink-0 text-brand-500 dark:text-brand-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="font-semibold text-slate-900 dark:text-white">{{ $cert->name() }}</h3>
                        <p class="text-sm text-brand-600 dark:text-brand-400 mono">{{ $cert->issuer }}@if($cert->year) · {{ $cert->year }}@endif</p>
                        @if ($cert->link)
                            <a href="{{ $cert->link }}" target="_blank" class="mono text-xs text-slate-500 hover:text-brand-500 dark:hover:text-brand-400 hover:underline mt-1 inline-block">{{ \App\Models\Setting::get('ui_certifications_view', __('site.certifications_view')) }} →</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-slate-500 text-sm">—</p>
            @endforelse
        </div>
    </div>
</section>
