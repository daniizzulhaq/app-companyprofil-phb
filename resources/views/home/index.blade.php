@extends('layouts.app')

@section('content')
    @include('home.sections.hero')

    @foreach ($sections as $section)
        @include('home.sections.'.$section)
    @endforeach
@endsection
