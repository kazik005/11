<header class="header header-transparent" id="header-main">
    <!-- Topbar -->
    <div id="navbar-top-main" class="navbar-top  navbar-light bg-white border-bottom">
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
    <nav class="navbar navbar-main navbar-expand-lg navbar-transparent navbar-light bg-white" id="navbar-main">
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
                        <a class="nav-link" href="{{ url('/') }}#sct-features" data-scroll-to="">
                            {{ \App\Message::get('navbar:features') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('/') }}#sct-reviews" data-scroll-to="">
                            {{ \App\Message::get('navbar:reviews') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('/') }}#sct-faq" data-scroll-to="">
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
                    <li class="nav-item mr-0">
                        <a href="{{ App\Setting::get('link_android') }}" target="_blank" class="nav-link d-lg-none">{{ App\Message::get('navbar:android-vpn') }}</a>
                        <a href="{{ App\Setting::get('link_ios') }}" target="_blank" class="nav-link d-lg-none">{{ App\Message::get('navbar:ios-vpn') }}</a>
                        <a href="{{ App\Setting::get('link_android') }}" target="_blank" class="btn btn-sm btn-success btn-icon rounded-pill d-none d-lg-inline-flex" data-toggle="tooltip" data-placement="left" title="{{ App\Message::get('navbar:android-title') }}">
                            <span class="btn-inner--icon"><i class="fab fa-android"></i></span>
                            <span class="btn-inner--text">{{ App\Message::get('navbar:android') }}</span>
                        </a>
                        <a href="{{ App\Setting::get('link_ios') }}" target="_blank" class="btn btn-sm btn-primary btn-icon rounded-pill d-none d-lg-inline-flex" data-toggle="tooltip" data-placement="left" title="{{ App\Message::get('navbar:ios-title') }}">
                            <span class="btn-inner--icon"><i class="fab fa-apple"></i></span>
                            <span class="btn-inner--text">{{ App\Message::get('navbar:ios') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
