@extends('layouts.admin')
@section('title','Edit Skill')
@section('content')
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Edit Skill</h1>
    <form method="POST" action="{{ route('admin.skills.update', $skill) }}" class="space-y-4 max-w-md">
        @csrf @method('PUT')
        @include('admin.skills._form')
        <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold">Update</button>
    </form>
@endsection