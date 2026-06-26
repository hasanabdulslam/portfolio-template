@extends('layouts.admin')
@section('title','UI Labels')
@section('content')
@php
    use App\Http\Controllers\Admin\UiLabelController;
    use App\Models\Setting;
    $languages = ['en'=>'English','ar'=>'العربية','de'=>'Deutsch','ckb'=>'کوردیی ناوەندی','bad'=>'بادینی'];
    $groups = UiLabelController::groups();
@endphp

<h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">UI Labels</h1>
<p class="text-sm text-slate-500 mb-8">كل تسميات الواجهة (عناوين الأقسام، الأزرار، التنقّل) — قابلة للتعديل بكل اللغات. اضغط اسم المجموعة لطيّها/فتحها.</p>

<form method="POST" action="{{ route('admin.ui_labels.update') }}" class="space-y-4 max-w-2xl">
    @csrf @method('PUT')

    @foreach ($groups as $group => $keys)
        <div x-data="{ open: false }" class="rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <button type="button" @click="open = !open"
                    class="w-full flex items-center justify-between px-5 py-4 bg-slate-50 dark:bg-slate-900/50 text-start">
                <span class="font-bold text-violet-500">{{ $group }}</span>
                <span class="text-slate-400 text-sm" x-text="open ? '−' : '+'"></span>
            </button>
            <div x-show="open" x-cloak class="p-5 space-y-5">
                @foreach ($keys as $key)
                    @php $tr = Setting::translations($key); @endphp
                    <div x-data="{ lang: 'en' }">
                        <label class="block text-xs font-mono text-slate-400 mb-2">{{ $key }}</label>
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            @foreach ($languages as $code => $label)
                                <button type="button" @click="lang = '{{ $code }}'"
                                        :class="lang === '{{ $code }}' ? 'bg-violet-600 text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400'"
                                        class="px-2.5 py-1 rounded text-xs transition">{{ $label }}</button>
                            @endforeach
                        </div>
                        @foreach ($languages as $code => $label)
                            <div x-show="lang === '{{ $code }}'">
                                <input type="text" name="{{ $key }}_{{ $code }}" value="{{ old($key.'_'.$code, $tr[$code] ?? '') }}"
                                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                                    class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold mt-4">Save UI Labels</button>
</form>
@endsection
