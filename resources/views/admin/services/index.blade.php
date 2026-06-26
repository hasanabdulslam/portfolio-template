@extends('layouts.admin')
@section('title','Services')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-white">Services</h1>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-sm font-semibold">+ New Service</a>
    </div>
    <div class="rounded-xl border border-slate-800 divide-y divide-slate-800">
        @forelse ($services as $service)
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-white font-medium">{{ $service->icon }} {{ $service->title }}</p>
                    <p class="text-slate-500 text-sm mt-1">{{ \Illuminate\Support\Str::limit($service->description, 100) }}</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.services.edit', $service) }}" class="text-sm text-violet-400 hover:text-violet-300">Edit</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-400 hover:text-red-300">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No services yet.</p>
        @endforelse
    </div>
@endsection
