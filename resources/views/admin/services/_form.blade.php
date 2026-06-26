@php
    $s = $service ?? null;
    $languages = [
        'en' => 'English',
        'ar' => 'العربية',
        'de' => 'Deutsch',
        'ckb' => 'کوردیی ناوەندی',
        'bad' => 'بادینی',
    ];
@endphp

{{-- [1] تبويبات اللغات — Alpine.js يتحكم بأي لغة معروضة --}}
<div x-data="{ lang: 'en' }">
    <div class="flex flex-wrap gap-2 mb-4 border-b border-slate-700 pb-3">
        @foreach ($languages as $code => $label)
            <button type="button" @click="lang = '{{ $code }}'"
                    :class="lang === '{{ $code }}' ? 'bg-violet-600 text-white' : 'bg-slate-800 text-slate-400'"
                    class="px-3 py-1.5 rounded-lg text-sm transition">{{ $label }}</button>
        @endforeach
    </div>

    {{-- [2] حقول كل لغة — تظهر فقط عند اختيار تبويبها --}}
    @foreach ($languages as $code => $label)
        <div x-show="lang === '{{ $code }}'" class="space-y-4">
            <div>
                <label class="block text-sm text-slate-400 mb-1">
                    Title ({{ $label }})
                    @if ($code === 'en') <span class="text-red-400">*</span> @endif
                </label>
                <input type="text" name="title_{{ $code }}"
                    value="{{ old('title_'.$code, $s->{'title_'.$code} ?? '') }}"
                    @if(in_array($code, ['ar','ckb','bad'])) dir="rtl" @endif
                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
                @error('title_'.$code) <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">
                    Description ({{ $label }})
                    @if ($code === 'en') <span class="text-red-400">*</span> @endif
                </label>
                <textarea name="description_{{ $code }}" rows="4"
                    @if(in_array($code, ['ar','ckb','bad'])) dir="rtl" @endif
                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">{{ old('description_'.$code, $s->{'description_'.$code} ?? '') }}</textarea>
                @error('description_'.$code) <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>

{{-- [3] الأيقونة وترتيب العرض (مشتركة لكل اللغات) --}}
<div>
    <label class="block text-sm text-slate-400 mb-1">Icon (emoji)</label>
    <input type="text" name="icon" value="{{ old('icon', $s->icon ?? '') }}" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
</div>
<div>
    <label class="block text-sm text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $s->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
</div>