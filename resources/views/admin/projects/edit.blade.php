@extends('layouts.admin')
@section('title','Edit Project')
@section('content')
    <h1 class="text-2xl font-bold text-white mb-8">Edit Project</h1>
    {{-- أضفنا enctype ليقبل النموذج رفع الملفات (الصور) --}}
    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="space-y-4 max-w-xl">
        @csrf @method('PUT')
        @include('admin.projects._form')
        <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 font-semibold">Update</button>
    </form>
@endsection