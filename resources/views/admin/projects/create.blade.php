@extends('layouts.admin')
@section('title','New Project')
@section('content')
    <h1 class="text-2xl font-bold text-white mb-8">New Project</h1>
    {{-- أضفنا enctype ليقبل النموذج رفع الملفات (الصور) --}}
    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="space-y-4 max-w-xl">
        @csrf
        @include('admin.projects._form')
        <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 font-semibold">Create</button>
    </form>
@endsection