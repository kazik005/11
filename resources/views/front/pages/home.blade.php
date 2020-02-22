@extends('front.layouts.main')

@section('meta')
    <title>{{ $page->seo_title }}</title>
    <meta name="keywords" content="{{ $page->seo_keywords }}">
    <meta name="description" content="{{ $page->seo_description }}">
    <meta name="robots" content="{{ $page->robots }}">
@endsection

@section('main')
    <header class="header header-transparent" id="header-main">
        <!-- Main navbar -->
        <nav class="navbar navbar-main navbar-expand-lg navbar-transparent navbar-dark bg-dark" id="navbar-main">
            <div class="container px-lg-0">
                <!-- Logo -->
                <a class="navbar-brand mr-lg-5" href="{{ url('/') }}">
                    <img alt="Image placeholder" src="{{ asset('assets/images/brand/favicon.png') }}" id="navbar-logo" style="height: 50px;">
                </a>
                <!-- Navbar collapse trigger -->
                <button class="navbar-toggler pr-0"
                        type="button"
                        data-toggle="collapse"
                        data-target="#navbar-main-collapse"
                        aria-controls="navbar-main-collapse"
                        aria-expanded="false"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- Navbar nav -->
                <div class="collapse navbar-collapse" id="navbar-main-collapse">
                    <ul class="navbar-nav align-items-lg-center">
                        <!-- Home - Overview  -->
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('/') }}">
                                {{ \App\Message::get('navbar:home') }}
                            </a>
                        </li>
                        @if(count($partners) > 0)
                            <li class="nav-item">
                                <a class="nav-link" href="#sct-partners" data-scroll-to="">
                                    {{ \App\Message::get('navbar:partners') }}
                                </a>
                            </li>
                        @endif
                        @if(count($reviews) > 0)
                            <li class="nav-item">
                                <a class="nav-link" href="#sct-reviews" data-scroll-to="">
                                    {{ \App\Message::get('navbar:reviews') }}
                                </a>
                            </li>
                        @endif
                        @if(count($faq) > 0)
                            <li class="nav-item">
                                <a class="nav-link" href="#sct-faq" data-scroll-to="">
                                    {{ \App\Message::get('navbar:faq') }}
                                </a>
                            </li>
                        @endif
                        @if(count($posts) > 0)
                            <li class="nav-item">
                                <a class="nav-link" href="#sct-blog">
                                    {{ \App\Message::get('navbar:blog') }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="main-content">
        <section class="slice slice-xl pb-250 bg-primary">
            <div class="d-flex align-items-center">
                <div class="container py-6 py-xl-9">
                    <div class="row row-grid align-items-center justify-content-center">
                        <div class="col-lg-6">
                            <div class="py-lg-5 text-center">
                                <h2 class="h1 text-white mb-3">{{ App\Message::get('call-to-action:title') }}</h2>
                                <p class="lead lh-180 text-white">{{ App\Message::get('call-to-action:text') }}</p>
                                @if(count($partners) > 0)
                                    <a href="#sct-partners" class="btn btn-white btn-icon rounded-pill hover-translate-y-n3 mt-5">
                                        {{ App\Message::get('call-to-action:button') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-container" data-shape-position="bottom" style="height: 489.938px;">
                <svg preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1437.24 372.58" class="ie-shape-clouds">
                    <path class="fill-section-primary" d="M1.35,97.76.5-189l16,8.88s28.43-111.93,145.68-53.3c0,0,42.13-28.11,63.71,9.81,0,0,30.73-57.54,90.88-11.11,0,0,136-132.07,196.8,86.3,0,0,86.3-171.3,234.72,5.23,0,0,39.23-102.65,143.19-22.23,0,0,5.88-113.11,149.07-61.46,0,0,68.65-100,189-11.11,0,0,126.84-28.11,151.69,87,0,0,34.65-34.65,56.23-18.31l.33,267.1Z" transform="translate(-0.5 400)"></path>
                    <path class="fill-section-primary opacity-5" d="M.56-113.82,1.35,97.76H1437.74l-.55-207.55s-62.35-102.82-192-23.19c0,0-50.05-64.84-110.35-5.69,0,0-22.75-37.54-52.33-13.65,0,0-18.2-75.08-87.59-30.71,0,0-29.58-18.2-36.4,8,0,0-101.25-122.86-167.23,18.2,0,0-78.49-60.29-137.65,12.51,0,0-35.27-26.16-52.33-1.14,0,0-2.28-27.3-36.4-11.38,0,0-31.85-52.33-91-21.61,0,0-48.92-64.84-111.48-6.83,0,0-62.88-21.69-72.81,29.58,0,0-44.91-23.4-43.23,19.34,0,0-39.82-51.19-81.91,4.55,0,0-54.6-44.37-94.42,9.1C70-122.74,17.56-154.95.56-113.82Z" transform="translate(-0.5 274.83)"></path>
                </svg>
            </div>
        </section>

        <section class="slice">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <blockquote class="blockquote blockquote-card py-5 px-5 rounded-right bg-neutral hover-scale-110">
                            <p class="lead">{{ App\Message::get('quote:text') }}</p>
                            <footer class="blockquote-footer">{{ App\Message::get('quote:author') }}</footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>

        @if(count($partners) > 0)
            <section class="slice slice-lg" id="sct-partners">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="table-responsive-lg">
                                <table class="table table-hover table-scale--hover table-cards align-items-center">
                                    <tbody>
                                    @foreach($partners as $partner)
                                        <tr>
                                            <th scope="row">
                                                <a href="{{ $partner->url }}" class="media align-items-center">
                                                    <img alt="Image placeholder" src="{{ $partner->image }}" style="width: 80px;">
                                                    <div class="media-body ml-4">
                                                        <div class="h5 mb-0">{{ $partner->name }}</div>
                                                    </div>
                                                </a>
                                            </th>
                                            <th>
                                                <a href="{{ $partner->url }}" class="h3">
                                                    {{ $partner->rate }}%
                                                </a>
                                            </th>
                                            <td>
                                                <a href="{{ $partner->url }}">
                                                    <div class="h6">
                                                        {{ App\Message::get('partners:amount') }}
                                                        {{ App\Message::get('partners:amount-from') }}
                                                        {{ $partner->min }}
                                                        {{ App\Message::get('partners:amount-suffix') }}
                                                        {{ App\Message::get('partners:amount-to') }}
                                                        {{ $partner->max }}
                                                        {{ App\Message::get('partners:amount-suffix') }}
                                                    </div>
                                                    @if($partner->min_age || $partner->max_age)
                                                        <div class="h6">
                                                            {{ App\Message::get('partners:age') }}
                                                            @if($partner->min_age)
                                                                {{ App\Message::get('partners:age-from') }}
                                                                {{ $partner->min_age }}
                                                            @endif
                                                            @if($partner->max_age)
                                                                {{ App\Message::get('partners:age-to') }}
                                                                {{ $partner->max_age }}
                                                            @endif
                                                        </div>
                                                    @endif
                                                </a>
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ $partner->url }}" class="btn btn-primary mr-3">
                                                    {{ App\Message::get('partners:go') }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="table-divider"></tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-5">
                                <a href="{{ url('partners') }}">
                                    {{ App\Message::get('partners:see-all') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if(count($reviews) > 0)
            <section class="slice slice-lg" id="sct-reviews">
                <div class="container">
                    <div class="mb-5 text-center">
                        <h3>{{ App\Message::get('reviews:title') }}</h3>
                        <div class="fluid-paragraph mt-3">
                            <p class="lead lh-180">{{ App\Message::get('reviews:description') }}</p>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-11">
                            <div class="swiper-js-container overflow-hidden">
                                <div class="swiper-container" data-swiper-items="1" data-swiper-space-between="0" data-swiper-sm-items="2" data-swiper-xl-items="3">
                                    <div class="swiper-wrapper">
                                        @foreach($reviews as $review)
                                            <div class="swiper-slide p-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center">
                                                            <div>
                                                                <img alt="Image placeholder" src="{{ $review->image }}" class="avatar rounded-circle">
                                                            </div>
                                                            <div class="pl-3">
                                                                <h5 class="h6 mb-0">{{ $review->name }}</h5>
                                                                <small class="d-block text-muted">{{ $review->platform_name }}</small>
                                                            </div>
                                                        </div>
                                                        <p class="mt-4 lh-180">{{ $review->review }}</p>
                                                        <span class="static-rating static-rating-sm">
                                                            @for($i = 0; $i < $review->rating; $i++)
                                                                <i class="star fas fa-star voted"></i>
                                                            @endfor
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <!-- Add Pagination -->
                                <div class="swiper-pagination w-100 mt-4 d-flex align-items-center justify-content-center"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if(count($posts) > 0)
            <section class="slice-sm" id="sct-blog">
                <div class="container">
                    <div class="mb-5 text-center">
                        <h3 class=" mt-4">{{ App\Message::get('blog:title') }}</h3>
                    </div>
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
                </div>
                <div class="text-center">
                    <a href="{{ url('/blog') }}" class="btn btn-light btn-icon rounded-pill hover-scale-110 mt-5">
                        <span class="btn-inner--text">
                            {{ App\Message::get('blog:view-all') }}
                        </span>
                        <span class="btn-inner--icon"><i class="fas fa-angle-right"></i></span>
                    </a>
                </div>
            </section>
        @endif

        @if(count($faq) > 0)
            <section class="slice slice-sm bg-section-secondary" id="sct-faq">
                <div class="container">
                    <div class="mb-5 text-center">
                        <h3 class=" mt-4">{{ App\Message::get('faq:title') }}</h3>
                        <div class="fluid-paragraph mt-3">
                            <p class="lead lh-180">{{ App\Message::get('faq:description') }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6">
                            <div id="accordion-1" class="accordion accordion-spaced">
                                @for($i = 0; $i < ceil(count($faq) / 2); $i++)
                                    <div class="card">
                                        <div class="card-header py-4"
                                             id="heading-1-{{ $i }}"
                                             data-toggle="collapse"
                                             role="button"
                                             data-target="#collapse-1-{{ $i }}"
                                             aria-expanded="false"
                                             aria-controls="collapse-1-{{ $i }}">
                                            <h6 class="mb-0"><i class="{{ $faq[$i]->icon }} mr-3"></i>{{ $faq[$i]->question }}</h6>
                                        </div>
                                        <div id="collapse-1-{{ $i }}" class="collapse" aria-labelledby="heading-1-{{ $i }}" data-parent="#accordion-1">
                                            <div class="card-body">
                                                <p>{{ $faq[$i]->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div id="accordion-2" class="accordion accordion-spaced">
                                @for($i = ceil(count($faq) / 2); $i < count($faq); $i++)
                                    <div class="card">
                                        <div class="card-header py-4"
                                             id="heading-1-{{ $i }}"
                                             data-toggle="collapse"
                                             role="button"
                                             data-target="#collapse-1-{{ $i }}"
                                             aria-expanded="false"
                                             aria-controls="collapse-1-{{ $i }}">
                                            <h6 class="mb-0"><i class="{{ $faq[$i]->icon }} mr-3"></i>{{ $faq[$i]->question }}</h6>
                                        </div>
                                        <div id="collapse-1-{{ $i }}" class="collapse" aria-labelledby="heading-1-{{ $i }}" data-parent="#accordion-1">
                                            <div class="card-body">
                                                <p>{{ $faq[$i]->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <a href="{{ url('/faq') }}" class="btn btn-light btn-icon rounded-pill hover-scale-110 mt-5">
                        <span class="btn-inner--text">
                            {{ App\Message::get('faq:view-all') }}
                        </span>
                        <span class="btn-inner--icon"><i class="fas fa-angle-right"></i></span>
                    </a>
                </div>
            </section>
        @endif
    </div>
@endsection
