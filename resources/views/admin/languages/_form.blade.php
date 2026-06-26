@php
    $l = $language ?? null;
    $languages = ['en'=>'English','ar'=>'العربية','de'=>'Deutsch','ckb'=>'کوردیی ناوەندی','bad'=>'بادینی'];
@endphp
<div x-data="{ lang: 'en' }">
    <div class="flex flex-wrap gap-2 mb-4 border-b border-slate-200 dark:border-slate-700 pb-3">
        @foreach ($languages as $code => $label)
            <button type="button" @click="lang = '{{ $code }}'"
                    :class="lang === '{{ $code }}' ? 'bg-violet-600 text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400'"
                    class="px-3 py-1.5 rounded-lg text-sm transition">{{ $label }}</button>
        @endforeach
    </div>
    @foreach ($languages as $code => $label)
        <div x-show="lang === '{{ $code }}'" class="space-y-4">
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Language name ({{ $label }}) @if($code==='en')<span class="text-red-500">*</span>@endif</label>
                <input type="text" name="name_{{ $code }}" value="{{ old('name_'.$code, $l->{'name_'.$code} ?? '') }}"
                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                    placeholder="e.g. Kurdish / الكردية" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('name_'.$code) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Level ({{ $label }}) @if($code==='en')<span class="text-red-500">*</span>@endif</label>
                <input type="text" name="level_{{ $code }}" value="{{ old('level_'.$code, $l->{'level_'.$code} ?? '') }}"
                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                    placeholder="e.g. Native / Fluent / B1-B2" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('level_'.$code) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $l->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
</div>
