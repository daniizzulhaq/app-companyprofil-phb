@extends('layouts.app')

@section('title', __('site.common.not_found'))

@section('content')
    <section class="relative flex min-h-[80vh] items-center overflow-hidden bg-secondary-dark text-white">
        <div class="bg-network absolute inset-0" aria-hidden="true"></div>
        <div class="container-site relative py-32 text-center">
            <p class="font-heading text-7xl font-extrabold text-primary sm:text-9xl">404</p>
            <h1 class="mt-6 text-2xl font-bold sm:text-4xl">{{ __('site.common.not_found') }}</h1>
            <p class="mx-auto mt-4 max-w-md text-white/70">{{ __('site.common.not_found_text') }}</p>
            <a href="{{ route('home') }}" class="btn-primary mt-10">{{ __('site.common.back_home') }}</a>
        </div>
    </section>
@endsection
