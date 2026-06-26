@extends('layouts.admin')
@section('title','Activities')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-white">Activities</h1>
        <a href="{{ route('admin.activities.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-sm font-semibold">+ New Activity</a>
    </div>
    <div class="rounded-xl border border-slate-800 divide-y divide-slate-800">
        @forelse ($activities as $activity)
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-slate-500 text-xs">{{ $activity->activity_date->format('M d, Y') }}</p>
                    <p class="text-white font-medium">{{ $activity->title }}</p>
                    <p class="text-slate-500 text-sm mt-1">{{ \Illuminate\Support\Str::limit($activity->body, 100) }}</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="text-sm text-violet-400 hover:text-violet-300">Edit</a>
                    <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" onsubmit="return confirm('Delete this activity?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-400 hover:text-red-300">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No activities yet.</p>
        @endforelse
    </div>
@endsection
