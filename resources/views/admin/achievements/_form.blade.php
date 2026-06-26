@php
    $a = $achievement ?? null;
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
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Achievement text ({{ $label }}) @if($code==='en')<span class="text-red-500">*</span>@endif</label>
                <textarea name="text_{{ $code }}" rows="3"
                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                    class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">{{ old('text_'.$code, $a->{'text_'.$code} ?? '') }}</textarea>
                @error('text_'.$code) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $a->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
</div>
