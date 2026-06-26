@php
    $c = $certification ?? null;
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
                <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Certificate name ({{ $label }}) @if($code==='en')<span class="text-red-500">*</span>@endif</label>
                <input type="text" name="name_{{ $code }}" value="{{ old('name_'.$code, $c->{'name_'.$code} ?? '') }}"
                    @if(in_array($code,['ar','ckb','bad'])) dir="rtl" @endif
                    placeholder="Windows Server 2025 Administration" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
                @error('name_'.$code) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Issuer</label>
        <input type="text" name="issuer" value="{{ old('issuer', $c->issuer ?? '') }}" placeholder="Udemy / Goethe" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
    </div>
    <div>
        <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Year</label>
        <input type="text" name="year" value="{{ old('year', $c->year ?? '') }}" placeholder="2026" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
    </div>
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Link (optional)</label>
    <input type="url" name="link" value="{{ old('link', $c->link ?? '') }}" placeholder="https://..." class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
    @error('link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Certificate image (optional)</label>
    @if ($c && $c->image)
        <img src="{{ asset('storage/'.$c->image) }}" alt="" class="w-32 h-32 rounded object-cover mb-2">
    @endif
    <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500 dark:text-slate-400">
    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    <p class="text-xs text-slate-500 mt-1">⚠️ أخفِ أرقام الشهادة و QR codes قبل الرفع.</p>
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $c->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
</div>
