@php
    $a = $activity ?? null;
    $languages = [
        'en' => 'English',
        'ar' => 'العربية',
        'de' => 'Deutsch',
        'ckb' => 'کوردیی ناوەندی',
        'bad' => 'بادینی',
    ];
@endphp

{{-- تبويبات اللغات للعنوان والمحتوى --}}
<div x-data="{ lang: 'en' }">
    <div class="flex flex-wrap gap-2 mb-4 border-b border-slate-700 pb-3">
        @foreach ($languages as $code => $label)
            <button type="button" @click="lang = '{{ $code }}'"
                    :class="lang === '{{ $code }}' ? 'bg-violet-600 text-white' : 'bg-slate-800 text-slate-400'"
                    class="px-3 py-1.5 rounded-lg text-sm transition">{{ $label }}</button>
        @endforeach
    </div>

    @foreach ($languages as $code => $label)
        <div x-show="lang === '{{ $code }}'" class="space-y-4">
            <div>
                <label class="block text-sm text-slate-400 mb-1">
                    Title ({{ $label }})
                    @if ($code === 'en') <span class="text-red-400">*</span> @endif
                </label>
                <input type="text" name="title_{{ $code }}"
                    value="{{ old('title_'.$code, $a->{'title_'.$code} ?? '') }}"
                    @if(in_array($code, ['ar','ckb','bad'])) dir="rtl" @endif
                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
                @error('title_'.$code) <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">
                    Content ({{ $label }})
                    @if ($code === 'en') <span class="text-red-400">*</span> @endif
                </label>
                <textarea name="body_{{ $code }}" rows="5"
                    @if(in_array($code, ['ar','ckb','bad'])) dir="rtl" @endif
                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">{{ old('body_'.$code, $a->{'body_'.$code} ?? '') }}</textarea>
                @error('body_'.$code) <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>

{{-- التاريخ (مشترك، لا يُترجم) --}}
<div>
    <label class="block text-sm text-slate-400 mb-1">Date</label>
    <input type="date" name="activity_date" value="{{ old('activity_date', isset($a) ? $a->activity_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="w-48 px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
    @error('activity_date') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
</div>