@php $t = $line ?? null; @endphp
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Type</label>
    <select name="type" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
        @foreach (['cmd'=>'Command (typed)','output'=>'Output','comment'=>'Comment','gap'=>'Empty line (gap)'] as $val => $lbl)
            <option value="{{ $val }}" {{ old('type', $t->type ?? 'cmd') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
        @endforeach
    </select>
    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Content</label>
    <input type="text" name="content" value="{{ old('content', $t->content ?? '') }}" dir="ltr"
           placeholder="e.g. whoami   أو   Hasan — Software Developer"
           class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white mono focus:outline-none focus:border-violet-500">
    @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    <p class="text-xs text-slate-500 mt-1">اتركه فارغاً لنوع "gap".</p>
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $t->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
</div>
