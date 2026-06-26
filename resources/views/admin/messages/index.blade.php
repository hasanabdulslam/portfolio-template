@extends('layouts.admin')
@section('title','Messages')
@section('content')
    <h1 class="text-2xl font-bold text-white mb-8">Messages</h1>
    <div class="rounded-xl border border-slate-800 divide-y divide-slate-800">
        @forelse ($messages as $message)
            <div class="p-4 flex items-center justify-between gap-4 {{ $message->is_read ? '' : 'bg-violet-500/5' }}">
                <a href="{{ route('admin.messages.show', $message) }}" class="flex-1">
                    <p class="text-white font-medium">{{ $message->name }} <span class="text-slate-500 text-sm">— {{ $message->email }}</span></p>
                    <p class="text-slate-500 text-sm mt-1">{{ \Illuminate\Support\Str::limit($message->message, 100) }}</p>
                </a>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                    @csrf @method('DELETE')
                    <button class="text-sm text-red-400 hover:text-red-300">Delete</button>
                </form>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No messages yet.</p>
        @endforelse
    </div>
@endsection
