@php
    $e = $education ?? null;
    $languages = ['en'=>'English','ar'=>'العربية','de'=>'Deutsch','ckb'=>'کوردیی ناوەندی','bad'=>'بادینی'];
@endphp
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Date range</label>
    <input type="text" name="date_range" value="{{ old('date_range', $e->date_range ?? '') }}" placeholder="2020 – 2024" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
    @error('date_range') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Institution</label>
    <input type="text" name="institution" value="{{ old('institution', $e->institution ?? '') }}" placeholder="Cihan University – Duhok, Iraq" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
    @error('institution') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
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
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Degree ({{ $label }}) @if($code==='en')<span class="text-red-500">*</span>@endif</label>
                <input type="text" name="degree_{{ $code }}" value="{{ old('degree_'.$code, $e->{'degree_'.$code} ?? '') }}"
                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                    placeholder="Bachelor of Science in Computer Science" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('degree_'.$code) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Description ({{ $label }})</label>
                <textarea name="desc_{{ $code }}" rows="4"
                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                    class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">{{ old('desc_'.$code, $e->{'desc_'.$code} ?? '') }}</textarea>
                @error('desc_'.$code) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $e->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
</div>
