@extends('layouts.admin')
@section('title','Edit Activity')
@section('content')
    <h1 class="text-2xl font-bold text-white mb-8">Edit Activity</h1>
    <form method="POST" action="{{ route('admin.activities.update', $activity) }}" class="space-y-4 max-w-xl">
        @csrf @method('PUT')
        @include('admin.activities._form')
        <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 font-semibold">Update</button>
    </form>
@endsection
