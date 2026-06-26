@php $sk = $skill ?? null; @endphp
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Skill name</label>
    <input type="text" name="name" value="{{ old('name', $sk->name ?? '') }}" placeholder="e.g. C#, Python, Docker" class="w-full px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    <p class="text-xs text-slate-500 mt-1">Technical names aren't translated.</p>
</div>
<div>
    <label class="block text-sm text-slate-500 dark:text-slate-400 mb-1">Sort order</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $sk->sort_order ?? 0) }}" class="w-32 px-4 py-2.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">
</div>