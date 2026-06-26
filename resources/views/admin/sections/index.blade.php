@extends('layouts.admin')
@section('title','Sections')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Sections — Show / Hide / Reorder</h1>
    </div>
    <p class="text-sm text-slate-500 mb-6">فعّل/ألغِ الصندوق لإظهار أو إخفاء القسم. غيّر الرقم لإعادة الترتيب (الأصغر يظهر أولاً).</p>

    <form method="POST" action="{{ route('admin.sections.update') }}" class="space-y-3 max-w-xl">
        @csrf @method('PUT')
        @foreach ($sections as $section)
            <div class="flex items-center justify-between gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-800">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="visible[]" value="{{ $section->key }}" {{ $section->is_visible ? 'checked' : '' }}
                           class="w-5 h-5 rounded accent-violet-600">
                    <span class="text-slate-900 dark:text-white font-medium">{{ $section->label }}</span>
                </label>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500">Order</span>
                    <input type="number" name="order[{{ $section->key }}]" value="{{ $section->sort_order }}"
                           class="w-20 px-3 py-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                </div>
            </div>
        @endforeach
        <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold mt-4">Save Sections</button>
    </form>
@endsection
