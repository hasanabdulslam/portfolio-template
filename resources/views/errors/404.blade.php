@extends('layouts.app')

@section('content')
@php use App\Models\Setting; @endphp
<section class="min-h-[70vh] flex items-center justify-center px-6">
    <div class="text-center max-w-lg">
        <p class="mono text-7xl md:text-8xl font-extrabold text-brand-600 dark:text-brand-400">404</p>
        <h1 class="mt-4 text-2xl md:text-3xl font-bold text-slate-900 dark:text-white">
            {{ Setting::get('ui_error_404_title', 'Page not found') }}
        </h1>
        <p class="mt-3 text-slate-600 dark:text-slate-400">
            {{ Setting::get('ui_error_404_text', 'The page you are looking for does not exist or has been moved.') }}
        </p>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 mt-8 px-6 py-3 rounded-lg bg-brand-600 hover:bg-brand-500 text-white font-semibold transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            {{ Setting::get('ui_error_404_home', 'Back to home') }}
        </a>
    </div>
</section>
@endsection
