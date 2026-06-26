{{-- PROJECTS --}}
<section id="projects" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5">
    <div class="max-w-6xl mx-auto">
        <div class="reveal mb-14">
            <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_projects_kicker', __('site.projects_kicker')) }}</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ \App\Models\Setting::get('ui_projects_title', __('site.projects_title')) }}</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            @forelse ($projects as $project)
                <div class="tilt reveal group p-6 rounded-2xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5 hover:border-brand-400/40 transition-all duration-200 shadow-sm dark:shadow-none">
                    {{-- عرض صورة المشروع إن وُجدت --}}
                    @if ($project->image)
                        <div class="mb-4 -mx-6 -mt-6 rounded-t-2xl overflow-hidden">
                            <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title() }}" class="w-full h-44 object-cover">
                        </div>
                    @endif
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="font-semibold text-lg text-slate-900 dark:text-white group-hover:text-brand-500 dark:group-hover:text-brand-400 transition">{{ $project->title() }}</h3>
                        @if ($project->link)
                            <a href="{{ $project->link }}" target="_blank" class="shrink-0 text-slate-400 dark:text-slate-500 hover:text-brand-500 dark:hover:text-brand-400 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-2c-3.2.69-3.88-1.54-3.88-1.54-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.71.08-.71 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.69 0-1.26.45-2.29 1.19-3.1-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.1 11.1 0 015.79 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.76.12 3.05.74.81 1.18 1.84 1.18 3.1 0 4.42-2.69 5.39-5.25 5.68.41.36.78 1.06.78 2.14v3.17c0 .31.21.68.8.56A11.51 11.51 0 0023.5 12C23.5 5.73 18.27.5 12 .5z"/></svg>
                            </a>
                        @endif
                    </div>
                    @if ($project->tech_stack)
                        <p class="mono text-xs text-brand-600 dark:text-brand-400 mt-1.5">{{ $project->tech_stack }}</p>
                    @endif
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mt-3">{{ $project->description() }}</p>
                    <div class="flex items-center gap-4 mt-4">
                        {{-- رابط لصفحة تفاصيل المشروع --}}
                        <a href="{{ route('projects.show', $project) }}" class="mono text-xs text-brand-600 dark:text-brand-400 hover:underline">{{ \App\Models\Setting::get('ui_projects_details', __('site.projects_details')) }} →</a>
                        @if ($project->link)
                            <a href="{{ $project->link }}" target="_blank" class="mono text-xs text-slate-500 hover:text-brand-500 dark:hover:text-brand-400 hover:underline">{{ \App\Models\Setting::get('ui_github', 'GitHub') }} →</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-slate-500">—</p>
            @endforelse
        </div>
    </div>
</section>
