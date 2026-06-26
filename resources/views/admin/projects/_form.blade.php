@php
    $p = $project ?? null;
    $languages = [
        'en' => 'English',
        'ar' => 'العربية',
        'de' => 'Deutsch',
        'ckb' => 'کوردیی ناوەندی',
        'bad' => 'بادینی',
    ];
@endphp

{{-- تبويبات اللغات لحقول العنوان والوصف --}}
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
                    value="{{ old('title_'.$code, $p->{'title_'.$code} ?? '') }}"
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
                    class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">{{ old('description_'.$code, $p->{'description_'.$code} ?? '') }}</textarea>
                @error('description_'.$code) <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    @endforeach
</div>

{{-- الحقول المشتركة (لا تُترجم) --}}
<div>
    <label class="block text-sm text-slate-400 mb-1">Tech stack</label>
    <input type="text" name="tech_stack" value="{{ old('tech_stack', $p->tech_stack ?? '') }}" placeholder="e.g. Laravel, MySQL" class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
</div>
<div>
    <label class="block text-sm text-slate-400 mb-1">Link (optional)</label>
    <input type="url" name="link" value="{{ old('link', $p->link ?? '') }}" placeholder="https://github.com/..." class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
    @error('link') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-sm text-slate-400 mb-1">Project image (optional)</label>
    @if (!empty($p) && $p->image)
        <div class="mb-3">
            <img src="{{ asset('storage/'.$p->image) }}" alt="" class="w-40 h-28 object-cover rounded-lg border border-slate-700">
            <p class="text-xs text-slate-500 mt-1">Current image — upload a new one to replace it.</p>
        </div>
    @endif
    <input type="file" name="image" accept="image/*"
        class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-violet-600 file:text-white file:cursor-pointer hover:file:bg-violet-500">
    @error('image') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    <p class="text-xs text-slate-500 mt-1">JPEG, PNG, JPG or WEBP — max 2MB.</p>
</div>
<div>
    <label class="block text-sm text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $p->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 focus:outline-none focus:border-violet-500">
</div>