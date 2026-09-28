@extends('layouts.app')

@section('content')
    @include('sections.hero')

    <div class="mx-auto grid max-w-5xl grid-cols-1 gap-6 px-6 pb-16 lg:grid-cols-3">
        @include('sections.about')
        @include('sections.experience')
        @include('sections.tech-stack')
        @include('sections.projects')
        @include('sections.gear')
        @include('sections.certifications')
        @include('sections.education')
        @include('sections.work-together')
        @include('sections.gallery')
    </div>
@endsection