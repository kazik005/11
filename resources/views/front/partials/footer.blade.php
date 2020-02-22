<footer id="footer-main" class="footer position-relative pt-9 footer-dark bg-gradient-primary">
    <div class="shape-container" data-shape-position="top" data-shape-orientation="inverse">
        <img alt="Image placeholder" src="{{ asset('assets/images/svg/shapes/curve-1.svg') }}" class="svg-inject">
    </div>
    <div class="container pt-5">
        <div class="row pt-md">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <a href="{{ url('/') }}">
                    <img src="{{ url('assets/images/brand/vpn.png') }}" alt="VPN Бобер" style="height: 50px;" class="mb-3">
                </a>
                <p>{!! App\Message::get('footer:description') !!}</p>
            </div>
            <div class="col-lg-2 col-6 col-sm-4 ml-lg-auto mb-5 mb-lg-0">
                <h6 class="heading mb-3">{{ App\Message::get('footer:apps-title') }}</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ \App\Setting::get('link_android', '#') }}">{{ App\Message::get('footer:android') }}</a></li>
                    <li><a href="{{ \App\Setting::get('link_ios', '#') }}">{{ App\Message::get('footer:ios') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6 col-sm-4 mb-5 mb-lg-0">
                <h6 class="heading mb-3">{{ App\Message::get('footer:about-title') }}</h6>
                <ul class="list-unstyled text-small">
                    <li><a href="{{ url(app()->getLocale() . '/blog') }}">{{ App\Message::get('footer:blog') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/about') }}">{{ App\Message::get('footer:about') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-sm-4 mb-5 mb-lg-0">
                <h6 class="heading mb-3">{{ App\Message::get('footer:info-title') }}</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ url(app()->getLocale() . '/terms') }}">{{ App\Message::get('footer:terms') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/privacy') }}">{{ App\Message::get('footer:privacy') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/support') }}">{{ App\Message::get('footer:support') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center justify-content-md-between py-4 mt-4 delimiter-top">
            <div class="col-md-6">
                <div class="copyright text-sm font-weight-bold text-center text-md-left">
                    &copy; {{ date('Y') }} <a href="{{ url('/') }}" class="font-weight-bold" target="_blank">{{ App\Message::get('footer:brand') }}</a>.
                    {{ App\Message::get('footer:copyrights') }}
                </div>
            </div>
            <div class="col-md-6">
                <ul class="nav justify-content-center justify-content-md-end mt-3 mt-md-0">
                    @if(App\Setting::get('social_telegram'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ App\Setting::get('social_telegram') }}" target="_blank">
                                <i class="fab fa-telegram"></i>
                            </a>
                        </li>
                    @endif
                    @if(App\Setting::get('social_vk'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ App\Setting::get('social_vk') }}" target="_blank">
                                <i class="fab fa-vk"></i>
                            </a>
                        </li>
                    @endif
                    @if(App\Setting::get('social_facebook'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ App\Setting::get('social_facebook') }}" target="_blank">
                                <i class="fab fa-facebook"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</footer>
