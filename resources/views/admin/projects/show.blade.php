@extends('layouts.app')

@section('content')

<section class="pt-32 pb-20 px-6">
    <div class="max-w-4xl mx-auto">

        {{-- زر العودة --}}
        <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-2 mono text-sm text-slate-500 hover:text-brand-500 dark:hover:text-brand-400 transition mb-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            {{ __('site.projects_title') }}
        </a>

        {{-- العنوان والتقنيات --}}
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white">{{ $project->title }}</h1>
        @if ($project->tech_stack)
            <p class="mono text-sm text-brand-600 dark:text-brand-400 mt-3">{{ $project->tech_stack }}</p>
        @endif

        {{-- الصورة الكبيرة --}}
        @if ($project->image)
            <div class="mt-8 rounded-2xl overflow-hidden border border-slate-200 dark:border-white/10 shadow-xl">
                <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" class="w-full object-cover">
            </div>
        @endif

        {{-- الوصف --}}
        <div class="mt-10 text-slate-600 dark:text-slate-300 leading-relaxed text-lg whitespace-pre-line">{{ $project->description }}</div>

        {{-- رابط GitHub --}}
        @if ($project->link)
            <a href="{{ $project->link }}" target="_blank" class="inline-flex items-center gap-2 mt-8 px-6 py-3 rounded-lg bg-brand-500 hover:bg-brand-400 text-white dark:text-slate-950 font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-2c-3.2.69-3.88-1.54-3.88-1.54-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.71.08-.71 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.69 0-1.26.45-2.29 1.19-3.1-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.1 11.1 0 015.79 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.76.12 3.05.74.81 1.18 1.84 1.18 3.1 0 4.42-2.69 5.39-5.25 5.68.41.36.78 1.06.78 2.14v3.17c0 .31.21.68.8.56A11.51 11.51 0 0023.5 12C23.5 5.73 18.27.5 12 .5z"/></svg>
                {{ __('site.projects_view') }}
            </a>
        @endif

        {{-- مشاريع أخرى --}}
        @if ($otherProjects->count())
            <div class="mt-20 pt-12 border-t border-slate-200 dark:border-white/5">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-6">{{ __('site.projects_title') }}</h2>
                <div class="grid md:grid-cols-3 gap-5">
                    @foreach ($otherProjects as $other)
                        <a href="{{ route('projects.show', $other) }}" class="block p-5 rounded-xl bg-white dark:bg-[#0d1320] border border-slate-200 dark:border-white/5 hover:border-brand-400/40 transition shadow-sm dark:shadow-none">
                            @if ($other->image)
                                <div class="mb-3 -mx-5 -mt-5 rounded-t-xl overflow-hidden">
                                    <img src="{{ asset('storage/'.$other->image) }}" alt="{{ $other->title }}" class="w-full h-28 object-cover">
                                </div>
                            @endif
                            <h3 class="font-semibold text-slate-900 dark:text-white">{{ $other->title }}</h3>
                            @if ($other->tech_stack)
                                <p class="mono text-xs text-brand-600 dark:text-brand-400 mt-1">{{ $other->tech_stack }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

@endsection