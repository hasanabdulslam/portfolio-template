@extends('layouts.admin')
@section('title','New Achievement')
@section('content')
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">New Achievement</h1>
    <form method="POST" action="{{ route('admin.achievements.store') }}" class="space-y-4 max-w-xl">
        @csrf
        @include('admin.achievements._form')
        <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold">Create</button>
    </form>
@endsection
