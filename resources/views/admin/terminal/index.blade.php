@extends('layouts.admin')
@section('title','Terminal')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Terminal Lines</h1>
        <a href="{{ route('admin.terminal.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold">+ New Line</a>
    </div>
    <p class="text-sm text-slate-500 mb-6">رتّب السطور بالرقم. الأنواع: <b>cmd</b> أمر يُكتب حرفاً حرفاً · <b>output</b> ناتج · <b>comment</b> تعليق · <b>gap</b> سطر فارغ.</p>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800">
        @forelse ($lines as $line)
            <div class="p-4 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <span class="mono text-xs px-2 py-0.5 rounded
                        {{ $line->type === 'cmd' ? 'bg-cyan-500/15 text-cyan-500' : ($line->type === 'output' ? 'bg-emerald-500/15 text-emerald-500' : ($line->type === 'comment' ? 'bg-slate-500/15 text-slate-500' : 'bg-slate-500/10 text-slate-400')) }}">
                        {{ $line->type }}
                    </span>
                    <span class="mono text-sm text-slate-700 dark:text-slate-300 ms-2">{{ $line->content ?: '—' }}</span>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="text-xs text-slate-400">#{{ $line->sort_order }}</span>
                    <a href="{{ route('admin.terminal.edit', $line) }}" class="text-sm text-violet-500 hover:text-violet-400">Edit</a>
                    <form method="POST" action="{{ route('admin.terminal.destroy', $line) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-500 hover:text-red-400">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No terminal lines yet.</p>
        @endforelse
    </div>
@endsection
