@extends('front.layouts.main')

@section('meta')
    <title>{{ $page->seo_title }}</title>
    <meta name="keywords" content="{{ $page->seo_keywords }}">
    <meta name="description" content="{{ $page->seo_description }}">
    <meta name="robots" content="{{ $page->robots }}">
@endsection

@section('main')
    <header class="header header-transparent" id="header-main">
        <!-- Topbar -->
        <div id="navbar-top-main" class="navbar-top  navbar-dark bg-dark border-bottom">
            <div class="container px-0">
                <div class="navbar-nav align-items-center">
                    <div class="d-lg-inline-block">
                        <span class="navbar-text mr-3">{{ \App\Message::get('header:title') }}</span>
                    </div>
                    <div>
                        <ul class="nav"></ul>
                    </div>
                    <div class="ml-auto">
                        <ul class="nav">
                            <li class="nav-item dropdown ml-lg-2">
                                <a class="nav-link px-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-offset="0,10">
                                    @if($lang == 'ru')
                                        <img alt="Image placeholder" src="{{ asset('assets/images/icons/flags/ru.svg') }}">
                                        <span class="d-none d-lg-inline-block">{{ \App\Message::get('header:russian') }}</span>
                                        <span class="d-lg-none">RU</span>
                                    @else
                                        <img alt="Image placeholder" src="{{ asset('assets/images/icons/flags/us.svg') }}">
                                        <span class="d-none d-lg-inline-block">{{ \App\Message::get('header:english') }}</span>
                                        <span class="d-lg-none">EN</span>
                                    @endif
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm">
                                    @if(app()->getLocale() == 'ru')
                                        <a href="{{ url('en') }}" class="dropdown-item"><img alt="Image placeholder" src="{{ asset('assets/images/icons/flags/us.svg') }}">
                                            {{ \App\Message::get('header:english') }}
                                        </a>
                                    @else
                                        <a href="{{ url('ru') }}" class="dropdown-item"><img alt="Image placeholder" src="{{ asset('assets/images/icons/flags/ru.svg') }}">
                                            {{ \App\Message::get('header:russian') }}
                                        </a>
                                    @endif
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main navbar -->
        <nav class="navbar navbar-main navbar-expand-lg navbar-transparent navbar-dark bg-dark" id="navbar-main">
            <div class="container px-lg-0">
                <!-- Logo -->
                <a class="navbar-brand mr-lg-5" href="{{ url('/') }}">
                    <img alt="Image placeholder" src="{{ asset('assets/images/brand/vpn.png') }}" id="navbar-logo" style="height: 50px;">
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
                        <li class="nav-item ">
                            <a class="nav-link" href="#sct-features" data-scroll-to="">
                                {{ \App\Message::get('navbar:features') }}
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="#sct-reviews" data-scroll-to="">
                                {{ \App\Message::get('navbar:reviews') }}
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="#sct-faq" data-scroll-to="">
                                {{ \App\Message::get('navbar:faq') }}
                            </a>
                        </li>

                    </ul>
                    <ul class="navbar-nav align-items-lg-center ml-lg-auto">
                        <li class="nav-item d-lg-none d-xl-block">
                            <a class="nav-link" href="{{ url($lang . '/blog') }}" target="_blank">
                                {{ \App\Message::get('navbar:blog') }}
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="main-content">
        <!-- Header (v3) -->
        <section class="slice slice-lg bg-gradient-primary" data-offset-top="#header-main">
            <div class="container py-6 py-lg-0 d-flex align-items-center position-relative zindex-100">
                <div class="col">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 align-self-center">
                            <div class="text-center text-lg-left pb-5">
                                <h2 class="h1 text-white mb-4">
                                    {{ \App\Message::get('first-screen:selling_text') }}
                                    <br>
                                    <span class="text-info typed" id="type-example-1" data-type-this="{{ \App\Message::get('first-screen:selling_type') }}"></span>
                                </h2>
                                <p class="lead lh-180 text-white">{{ \App\Message::get('first-screen:call_action') }}</p>
                                <div class="mt-5">
                                    <a href="{{ App\Setting::get('link_ios') }}" class="btn btn-app-store hover-translate-y-n3 mr-lg-4 mb-4" target="_blank">
                                        <i class="fab fa-apple"></i>
                                        <span class="btn-inner--text text-left">{{ App\Message::get('first-screen:available_in') }}</span>
                                        <span class="btn-inner--brand">App Store</span>
                                    </a>
                                    <a href="{{ App\Setting::get('link_android') }}" class="btn btn-app-store hover-translate-y-n3 mb-4" target="_blank">
                                        <i class="fab fa-google-play"></i>
                                        <span class="btn-inner--text text-left">{{ App\Message::get('first-screen:available_in') }}</span>
                                        <span class="btn-inner--brand">Play Store</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 ml-lg-auto align-self-end">
                            <div class="position-relative phone" style="z-index: 10;">
                                <img alt="Image placeholder" src="{{ asset('assets/images/theme/light/iphone_' . $lang . '.png') }}" class="img-fluid img-center">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-container" data-shape-position="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 220" preserveAspectRatio="none" class="ie-shape-wave-3">
                    <path d="M918.34,99.41C388.23,343.6,47.11,117.12,0,87.54V220H1600V87.54C1378.72-76.71,1077.32,27.41,918.34,99.41Z"></path>
                </svg>
            </div>
        </section>

        <!-- Call to action (v2) -->
        <section class="slice slice-lg">
            <div class="container">
                <div class="text-center">
                    <h1>{{ App\Message::get('call-action:title') }}</h1>
                    <div class="fluid-paragraph mt-4">
                        <p class="lead text-muted lh-180">{{ App\Message::get('call-action:text') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="slice slice-sm bg-section-secondary">
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="font-weight-400">
                            {{ App\Message::get('call-action:see') }}
                            <span class="font-weight-700">
                                    {{ App\Message::get('call-action:app-name') }}
                                </span>
                        </h3>
                    </div>
                </div>
            </div>
        </section>

        <section class="slice slice-sm bg-section-secondary">
            <a href="#sct-features" class="tongue tongue-up tongue-section-primary" data-scroll-to="">
                <i class="fas fa-angle-up"></i>
            </a>
        </section>
        <!-- Features (v13) -->
        <section class="slice slice-lg bg-gradient-primary" id="sct-features">
            <div class="container">
                <div class="mb-5 text-center">
                    <h3 class="text-white mt-4">{{ App\Message::get('features:title') }}</h3>
                    <div class="fluid-paragraph mt-3">
                        <p class="lead lh-180 text-white">{{ App\Message::get('features:description') }}</p>
                    </div>
                </div>
                <div class="row row-grid align-items-center">
                    <div class="col-lg-4">
                        <div class="d-flex align-items-start mb-5">
                            <div class="pr-4">
                                <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle">
                                    <i class="{{ App\Message::get('features:left-one-icon') }}"></i>
                                </div>
                            </div>
                            <div class="icon-text">
                                <h5 class="h5 text-white">{{ App\Message::get('features:left-one-title') }}</h5>
                                <p class="mb-0 text-white">{{ App\Message::get('features:left-one-description') }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-5">
                            <div class="pr-4">
                                <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle">
                                    <i class="{{ App\Message::get('features:left-two-icon') }}"></i>
                                </div>
                            </div>
                            <div class="icon-text">
                                <h5 class="text-white">{{ App\Message::get('features:left-two-title') }}</h5>
                                <p class="mb-0 text-white">{{ App\Message::get('features:left-two-description') }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="pr-4">
                                <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle">
                                    <i class="{{ App\Message::get('features:left-three-icon') }}"></i>
                                </div>
                            </div>
                            <div class="icon-text">
                                <h5 class="text-white">{{ App\Message::get('features:left-three-title') }}</h5>
                                <p class="mb-0 text-white">{{ App\Message::get('features:left-three-description') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="position-relative" style="z-index: 10;">
                            <img alt="Image placeholder" src="{{ asset('assets/images/theme/light/iphone2_' . $lang . '.png') }}" class="img-center img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex align-items-start mb-5">
                            <div class="pr-4">
                                <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle">
                                    <i class="{{ App\Message::get('features:right-one-icon') }}"></i>
                                </div>
                            </div>
                            <div class="icon-text">
                                <h5 class="text-white">{{ App\Message::get('features:right-one-title') }}</h5>
                                <p class="mb-0 text-white">{{ App\Message::get('features:right-one-description') }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-5">
                            <div class="pr-4">
                                <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle">
                                    <i class="{{ App\Message::get('features:right-two-icon') }}"></i>
                                </div>
                            </div>
                            <div class="icon-text">
                                <h5 class="text-white">{{ App\Message::get('features:right-two-title') }}</h5>
                                <p class="mb-0 text-white">{{ App\Message::get('features:right-two-description') }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="pr-4">
                                <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle">
                                    <i class="{{ App\Message::get('features:right-three-icon') }}"></i>
                                </div>
                            </div>
                            <div class="icon-text">
                                <h5 class="text-white">{{ App\Message::get('features:right-three-title') }}</h5>
                                <p class="mb-0 text-white">{{ App\Message::get('features:right-three-description') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials (v1) -->
        <section class="slice slice-lg"  id="sct-reviews">
            <div class="container">
                <div class="mb-5 text-center">
                    <h3 class=" mt-4">{{ App\Message::get('reviews:title') }}</h3>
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


        <!-- Call to action (v3) -->
        <section class="slice slice-xl overflow-hidden bg-gradient-dark delimiter-top delimiter-bottom">
            <!-- SVG background -->
            <div class="bg-absolute-cover bg-size--contain d-flex align-items-center">
                <figure class="w-100">
                    <img alt="Image placeholder" src="{{ asset('assets/images/svg/backgrounds/bg-3.svg') }}" class="svg-inject">
                </figure>
            </div>
            <div class="container position-relative zindex-100">
                <div class="text-center">
                    <h5 class="text-muted">{{ App\Message::get('mission:title') }}</h5>
                    <div class="fluid-paragraph mt-4">
                        <p class="lead text-white lh-180">
                            {{ App\Message::get('mission:description') }}
                            <br>
                            {{ App\Message::get('mission:erase-borders') }}
                        </p>
                        <a href="{{ url($lang . '/blog') }}" class="btn btn-primary rounded-pill btn-icon mt-5">
                            <span class="btn-inner--icon"><i class="fas fa-angle-right"></i></span>
                            <span class="btn-inner--text">{{ App\Message::get('mission:to-blog') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features (v12) -->
        <section class="slice">
            <div class="container">
                <div class="row row-grid align-items-center justify-content-around">
                    <div class="col-lg-5 order-lg-2">
                        <div class="pr-md-4">
                            <h5 class="h3">{{ App\Message::get('call-action-two:title') }}</h5>
                            <p class="text-muted lead my-4">{{ App\Message::get('call-action-two:description') }}</p>


                            <a href="{{ App\Setting::get('link_android') }}" class="btn btn-success rounded-pill hover-translate-y-n3">
                                <span class="btn-inner--icon"><i class="fab fa-android"></i></span>
                                <span class="btn-inner--text">{{ App\Message::get('call-action-two:for-android') }}</span>
                            </a>
                            <a href="{{ App\Setting::get('link_ios') }}" class="btn btn-primary rounded-pill hover-translate-y-n3">
                                <span class="btn-inner--icon"><i class="fab fa-apple"></i></span>
                                <span class="btn-inner--text">{{ App\Message::get('call-action-two:for-ios') }}</span>

                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="position-relative" style="z-index: 10;">
                            <img alt="Image placeholder" src="{{ asset('assets/images/bober_' . (rand(0, 100) > 50 ? 'code' : 'support') . '.svg') }}" class="img-center img-fluid">
                        </div>
                    </div>
                </div>
            </div>
            <hr>
        </section>

        <!-- Blog 1 -->
        <section class="slice-sm">
            <div class="container">
                <div class="mb-5 text-center">
                    <h3 class=" mt-4">{{ App\Message::get('landing-blog:title') }}</h3>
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
        </section>
        <!-- Collapse (v1) -->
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
        </section>

        <section class="slice slice-sm mt-0">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-9">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
