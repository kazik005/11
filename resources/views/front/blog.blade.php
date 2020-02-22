@extends('front.layouts.main')

@section('meta')
    <title>{{ $page->seo_title }}</title>
    <meta name="keywords" content="{{ $page->seo_keywords }}">
    <meta name="description" content="{{ $page->seo_description }}">
    <meta name="robots" content="{{ $page->robots }}">
@endsection

@section('main')
    @include('front.partials.navbar-light')

    <div class="main-content">
        <section class="slice slice-sm" data-offset-top="#header-main">
            <div class="container pt-6">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h1 class="lh-150 mb-3">{{ $page->title }}</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="slice-sm">
            <div class="container">
                <div class="row">
                    @foreach($posts as $post)
                        <div class="col-lg-4">
                            <div class="mb-5 mb-lg-0" data-animate-hover="1">
                                <div class="animate-this">
                                    <a href="{{ $post->url }}">
                                        <img alt="Image placeholder" class="img-fluid rounded shadow" src="{{ $post->image }}">
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <small class="text-uppercase">{{ \Jenssegers\Date\Date::parse($post->created_at)->format('d M, Y') }}</small>
                                    <h5><a href="{{ $post->url }}">{{ $post->title }}</a></h5>
                                    <p class="mt-3">{{ $post->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="row">
                    <div class="col-12 pt-5">
                        {!! $posts->links() !!}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
