@extends('layouts.admin')
@section('title','Message')
@section('content')
    <a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 hover:text-slate-300">← Back to messages</a>
    <div class="mt-6 max-w-2xl p-6 rounded-xl bg-slate-900 border border-slate-800">
        <p class="text-white font-semibold text-lg">{{ $message->subject ?: '(No subject)' }}</p>
        <p class="text-slate-500 text-sm mt-1">From {{ $message->name }} &lt;{{ $message->email }}&gt;</p>
        <p class="text-slate-500 text-xs mt-1">{{ $message->created_at->format('M d, Y H:i') }}</p>
        <hr class="border-slate-800 my-4">
        <p class="text-slate-300 whitespace-pre-line">{{ $message->message }}</p>
        <a href="mailto:{{ $message->email }}" class="inline-block mt-6 px-5 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-sm font-semibold">Reply by email</a>
    </div>
@endsection
