@extends('layouts.app')

@section('title', __('site.blog.title'))
@section('description', __('site.blog.lead'))

@section('content')
    <x-page-header :eyebrow="__('site.blog.eyebrow')" :title="__('site.blog.title')" :lead="__('site.blog.lead')" />

    <section class="section !pt-14 sm:!pt-16">
        <div class="container-site">
            @if ($posts->isEmpty())
                <p class="py-16 text-center text-muted">{{ __('site.blog.empty') }}</p>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @include('blog._card', ['post' => $post, 'index' => $loop->index % 3])
                    @endforeach
                </div>
                <div class="mt-14">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
@endsection
