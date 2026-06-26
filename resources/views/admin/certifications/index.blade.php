@extends('layouts.admin')
@section('title','Certifications')
@section('content')
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Certifications</h1>
        <a href="{{ route('admin.certifications.create') }}" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold">+ New Certification</a>
    </div>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800">
        @forelse ($certifications as $cert)
            <div class="p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    @if ($cert->image)
                        <img src="{{ asset('storage/'.$cert->image) }}" alt="" class="w-12 h-12 rounded object-cover">
                    @endif
                    <div>
                        <p class="text-slate-900 dark:text-white font-medium">{{ $cert->name_en }}</p>
                        <p class="text-sm text-violet-500">{{ $cert->issuer }} @if($cert->year)· {{ $cert->year }}@endif</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.certifications.edit', $cert) }}" class="text-sm text-violet-500 hover:text-violet-400">Edit</a>
                    <form method="POST" action="{{ route('admin.certifications.destroy', $cert) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-500 hover:text-red-400">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-4 text-slate-500 text-sm">No certifications yet.</p>
        @endforelse
    </div>
@endsection
