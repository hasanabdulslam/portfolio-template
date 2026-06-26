@extends('layouts.admin')
@section('title','Site Settings')
@section('content')
@php
    use App\Http\Controllers\Admin\SettingController;
    use App\Models\Setting;
    $languages = ['en'=>'English','ar'=>'العربية','de'=>'Deutsch','ckb'=>'کوردیی ناوەندی','bad'=>'بادینی'];
    $groups = SettingController::definitions();
@endphp

<h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Site Settings</h1>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-10 max-w-2xl">
    @csrf
    @method('PUT')

    @foreach ($groups as $group => $items)
        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-6 space-y-6">
            <h2 class="text-lg font-bold text-violet-500">{{ $group }}</h2>

            @foreach ($items as $key => $meta)
                @if ($meta['translatable'])
                    {{-- حقل مترجَم: تبويبات لغات --}}
                    @php $tr = Setting::translations($key); @endphp
                    <div x-data="{ lang: 'en' }">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">{{ $meta['label'] }}</label>
                        <div class="flex flex-wrap gap-2 mb-3">
                            @foreach ($languages as $code => $label)
                                <button type="button" @click="lang = '{{ $code }}'"
                                        :class="lang === '{{ $code }}' ? 'bg-violet-600 text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400'"
                                        class="px-3 py-1 rounded-lg text-xs transition">{{ $label }}</button>
                            @endforeach
                        </div>
                        @foreach ($languages as $code => $label)
                            <div x-show="lang === '{{ $code }}'">
                                @if ($meta['type'] === 'textarea')
                                    <textarea name="{{ $key }}_{{ $code }}" rows="3"
                                        @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                                        class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">{{ old($key.'_'.$code, $tr[$code] ?? '') }}</textarea>
                                @else
                                    <input type="text" name="{{ $key }}_{{ $code }}" value="{{ old($key.'_'.$code, $tr[$code] ?? '') }}"
                                        @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                                        class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- حقل عادي بدون ترجمة --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">{{ $meta['label'] }}</label>
                        <input type="text" name="{{ $key }}" value="{{ old($key, Setting::get($key)) }}"
                            class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                    </div>
                @endif
            @endforeach
        </div>
    @endforeach

    {{-- Media: Profile image + CV (رفع ملفات) --}}
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-6 space-y-6">
        <h2 class="text-lg font-bold text-violet-500">Media (Image & CV)</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Profile image (also used for favicon & social preview)</label>
            @php $img = Setting::file('profile_image', asset('images/hasan.png')); @endphp
            <img src="{{ $img }}" alt="" class="w-28 h-28 rounded-xl object-cover mb-3 border border-slate-200 dark:border-slate-700">
            <input type="file" name="profile_image" accept="image/*" class="w-full text-sm text-slate-500 dark:text-slate-400">
            @error('profile_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">CV file (PDF)</label>
            @php $cv = Setting::file('cv_file', asset('cv.pdf')); @endphp
            <a href="{{ $cv }}" target="_blank" class="text-sm text-violet-500 hover:text-violet-400 mb-2 inline-block">Current CV ↗</a>
            <input type="file" name="cv_file" accept="application/pdf" class="w-full text-sm text-slate-500 dark:text-slate-400">
            @error('cv_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <button class="px-6 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold">Save Settings</button>
</form>
@endsection
