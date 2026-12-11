<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo-head', [
        'seoTitle' => $copy['meta']['title'] ?? 'PPDB · Al Mustaqbal School',
        'seoDescription' => $copy['meta']['description'] ?? __('home.meta.description'),
        'seoCanonical' => route('ppdb'),
        'seoType' => 'website',
        'seoImage' => config('media.static.seo.home_og'),
    ])
    <script nonce="{{ Vite::cspNonce() }}">
        document.documentElement.setAttribute('data-landing-pending', '');
        window.addEventListener('DOMContentLoaded', function () {
            document.documentElement.removeAttribute('data-landing-pending');
        }, { once: true });
    </script>
    <link rel="preconnect" href="{{ config('media.public_url') }}">
    <link rel="dns-prefetch" href="{{ config('media.public_url') }}">
    @if (app()->getLocale() === 'ar')
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource/cairo/files/cairo-arabic-400-normal.woff2') }}">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource/cairo/files/cairo-arabic-700-normal.woff2') }}">
    @else
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('resources/fonts/inter/inter-latin-variable.woff2') }}">
    @endif
    @if (Vite::isRunningHot())
        @vite(['resources/css/ppdb.css', 'resources/js/ppdb.js'])
    @else
        <style nonce="{{ Vite::cspNonce() }}">{!! Vite::content('resources/css/ppdb.css') !!}</style>
        @vite('resources/js/ppdb.js')
    @endif
</head>
<body class="ppdb-body">
    <a class="skip-link" href="#main-content">{{ __('home.accessibility.skip_to_content') }}</a>
    @include('landing.header', $navigation)
    <main id="main-content" class="ppdb" data-ppdb-page data-scene-mode="overview" data-scene-dimension="spiritual"
          style="--ppdb-ornament: url('{{ $ornamentUrl }}')" tabindex="-1">
        <div class="ppdb__stage" data-ppdb-stage aria-hidden="true">
            <div class="ppdb__aurora"></div>
            <div class="ppdb__poster" data-ppdb-poster>
                <svg class="ppdb__poster-emblem" viewBox="0 0 400 400" fill="none">
                    <circle cx="200" cy="200" r="154" stroke="#ffb20b" stroke-opacity=".28" stroke-width="1.25"/>
                    <ellipse cx="200" cy="200" rx="148" ry="72" transform="rotate(-24 200 200)" stroke="#f8c56d" stroke-opacity=".42" stroke-width="1.4"/>
                    <ellipse cx="200" cy="200" rx="148" ry="72" transform="rotate(36 200 200)" stroke="#38bdf8" stroke-opacity=".35" stroke-width="1.4"/>
                    <rect x="142" y="142" width="116" height="116" rx="8" stroke="#ffb20b" stroke-opacity=".75" stroke-width="2"/>
                    <rect x="142" y="142" width="116" height="116" rx="8" transform="rotate(45 200 200)" stroke="#fffcf6" stroke-opacity=".82" stroke-width="2"/>
                    <circle cx="200" cy="200" r="22" fill="#ffb20b" fill-opacity=".22" stroke="#ffb20b" stroke-width="2"/>
                </svg>
            </div>
            <canvas class="ppdb__canvas" data-ppdb-canvas></canvas>
        </div>

        <div class="ppdb__flow">
            @include('ppdb.hero')
            @include('ppdb.pathways')
            @include('ppdb.holistic')
            @include('ppdb.assurance')
        </div>
    </main>

    <aside class="ppdb-dock" data-ppdb-dock aria-label="{{ $copy['dock']['aria_label'] }}">
        <a class="ppdb-dock__btn ppdb-dock__btn--tk" href="{{ $tkFormUrl }}" target="_blank" rel="noopener noreferrer">
            <span>{{ $copy['dock']['tk'] }}</span><span aria-hidden="true">↗</span>
        </a>
        <a class="ppdb-dock__btn ppdb-dock__btn--sd" href="{{ $sdFormUrl }}" target="_blank" rel="noopener noreferrer">
            <span>{{ $copy['dock']['sd'] }}</span><span aria-hidden="true">↗</span>
        </a>
    </aside>

    @include('landing.footer')
</body>
</html>
