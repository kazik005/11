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
                    <div class="col-md-9">
                        <h1 class="lh-150 mb-3 text-center">{{ $page->title }}</h1>
                    </div>
                </div>
            </div>
        </section>

        @if($page->content)
            <section class="slice">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <article>
                                {!! $page->content !!}
                            </article>
                        </div>
                    </div>
                </div>
            </section>
        @endif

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
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
