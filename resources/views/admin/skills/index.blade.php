@extends('layouts.admin')
@section('title','Skills')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Skills</h1>
        <a href="{{ route('admin.skills.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold">+ New Skill</a>
    </div>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800">
        @forelse ($skills as $skill)
            <div class="p-4 flex items-center justify-between gap-4">
                <p class="text-slate-900 dark:text-white font-medium">{{ $skill->name }}</p>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.skills.edit', $skill) }}" class="text-sm text-violet-500 hover:text-violet-400">Edit</a>
                    <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-500 hover:text-red-400">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No skills yet.</p>
        @endforelse
    </div>
@endsection