@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
    <h1 class="text-2xl font-bold text-white mb-8">Dashboard</h1>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
        <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
            <p class="text-slate-500 text-sm">Services</p>
            <p class="text-3xl font-bold text-white mt-2">{{ $servicesCount }}</p>
        </div>
        <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
            <p class="text-slate-500 text-sm">Projects</p>
            <p class="text-3xl font-bold text-white mt-2">{{ $projectsCount }}</p>
        </div>
        <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
            <p class="text-slate-500 text-sm">Activities</p>
            <p class="text-3xl font-bold text-white mt-2">{{ $activitiesCount }}</p>
        </div>
        <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
            <p class="text-slate-500 text-sm">Unread Messages</p>
            <p class="text-3xl font-bold text-white mt-2">{{ $unreadMessages }}</p>
        </div>
    </div>

    <h2 class="text-lg font-semibold text-white mb-4">Recent Messages</h2>
    <div class="rounded-xl border border-slate-800 divide-y divide-slate-800">
        @forelse ($recentMessages as $message)
            <a href="{{ route('admin.messages.show', $message) }}" class="block p-4 hover:bg-slate-900">
                <p class="text-white font-medium">{{ $message->name }} <span class="text-slate-500 text-sm">— {{ $message->email }}</span></p>
                <p class="text-slate-400 text-sm mt-1">{{ \Illuminate\Support\Str::limit($message->message, 100) }}</p>
            </a>
        @empty
            <p class="p-4 text-slate-500 text-sm">No messages yet.</p>
        @endforelse
    </div>
@endsection
