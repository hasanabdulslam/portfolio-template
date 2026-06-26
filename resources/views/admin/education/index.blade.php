@extends('layouts.admin')
@section('title','Education')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Education</h1>
        <a href="{{ route('admin.education.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold">+ New Education</a>
    </div>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800">
        @forelse ($education as $edu)
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-slate-500">{{ $edu->date_range }}</p>
                    <p class="text-slate-900 dark:text-white font-medium">{{ $edu->degree_en }}</p>
                    <p class="text-sm text-violet-500">{{ $edu->institution }}</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.education.edit', $edu) }}" class="text-sm text-violet-500 hover:text-violet-400">Edit</a>
                    <form method="POST" action="{{ route('admin.education.destroy', $edu) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-500 hover:text-red-400">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No education entries yet.</p>
        @endforelse
    </div>
@endsection
