@extends('layouts.app')

@section('content')
@php use App\Models\Setting; @endphp

{{-- نعرض الأقسام حسب الترتيب والإظهار المحدّدين من الأدمن (جدول sections) --}}
@php
    $orderedSections = \App\Models\Section::ordered();
@endphp

@forelse ($orderedSections as $section)
    @if (view()->exists('sections.' . $section->key))
        @include('sections.' . $section->key)
    @endif
@empty
    {{-- احتياط: إن كان جدول sections فارغاً، اعرض الترتيب الافتراضي --}}
    @include('sections.hero')
    @include('sections.about')
    @include('sections.services')
    @include('sections.projects')
    @include('sections.experience')
    @include('sections.education')
    @include('sections.certifications')
    @include('sections.achievements')
    @include('sections.languages')
    @include('sections.activities')
    @include('sections.contact')
@endforelse

@endsection
