<section class="ppdb-hero" data-ppdb-hero data-ppdb-chapter="overview" aria-labelledby="ppdb-hero-title">
    <div class="ppdb-hero__grid">
        <div class="ppdb-hero__copy">
            <p class="ppdb-hero__eyebrow">{{ $copy['hero']['foundation'] }}</p>
            <h1 class="ppdb-hero__title" id="ppdb-hero-title">
                @foreach ($copy['hero']['title_lines'] as $line)
                    <span class="ppdb-hero__title-line">{{ $line }}</span>
                @endforeach
            </h1>
            <p class="ppdb-hero__lead">{{ $copy['hero']['lead'] }}</p>

            <div class="ppdb-hero__actions" data-ppdb-hero-actions>
                <a class="ppdb-cta ppdb-cta--tk" data-ppdb-form="tk" data-ppdb-hover-mode="tk"
                   href="{{ $tkFormUrl }}" target="_blank" rel="noopener noreferrer">
                    <span class="ppdb-cta__meta">{{ $copy['hero']['cta_tk']['badge'] }}</span>
                    <span class="ppdb-cta__main">
                        <strong>{{ $copy['hero']['cta_tk']['label'] }}</strong>
                    </span>
                    <small class="ppdb-cta__sub">{{ $copy['hero']['cta_tk']['sub'] }}</small>
                </a>
                <a class="ppdb-cta ppdb-cta--sd" data-ppdb-form="sd" data-ppdb-hover-mode="sd"
                   href="{{ $sdFormUrl }}" target="_blank" rel="noopener noreferrer">
                    <span class="ppdb-cta__meta">{{ $copy['hero']['cta_sd']['badge'] }}</span>
                    <span class="ppdb-cta__main">
                        <strong>{{ $copy['hero']['cta_sd']['label'] }}</strong>
                    </span>
                    <small class="ppdb-cta__sub">{{ $copy['hero']['cta_sd']['sub'] }}</small>
                </a>
                <a class="ppdb-cta ppdb-cta--brochure" href="{{ config('media.public_url') }}/site/ppdb/brosur-sdit-v1.pdf">
                    <span class="ppdb-cta__meta">{{ $copy['hero']['cta_brochure']['badge'] }}</span>
                    <strong class="ppdb-cta__main">{{ $copy['hero']['cta_brochure']['label'] }}</strong>
                    <small class="ppdb-cta__sub">{{ $copy['hero']['cta_brochure']['sub'] }}</small>
                </a>
            </div>
        </div>
        <div class="ppdb-hero__viewport" data-ppdb-stage-hit aria-hidden="true"></div>
    </div>
</section>
