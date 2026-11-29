@extends('layouts.app')

@section('content')
    <div class="space-y-16 sm:space-y-20">
        @include('sections.hero')
        @include('sections.projects')
        @include('sections.experience')
        @include('sections.tech-stack')
        @include('sections.education')
        @include('sections.certifications')
        @include('sections.gear')
        @include('sections.gallery')
    </div>
@endsection
