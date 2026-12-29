<section class="spmb-hero" data-spmb-hero data-spmb-chapter="overview" aria-labelledby="spmb-hero-title">
    <div class="spmb-hero__grid">
        <div class="spmb-hero__viewport" data-spmb-stage-hit aria-hidden="true"></div>
        <div class="spmb-hero__copy">
            <h1 class="spmb-hero__title" id="spmb-hero-title">
                @foreach ($copy['hero']['title_lines'] as $line)
                    <span class="spmb-hero__title-line">{{ $line }}</span>{{ $loop->last ? '' : ' ' }}
                @endforeach
            </h1>
            <p class="spmb-hero__lead">{{ $copy['hero']['lead'] }}</p>
        </div>
        <div class="spmb-hero__actions" data-spmb-hero-actions>
            <a class="spmb-cta spmb-cta--tk" data-spmb-form="tk" data-spmb-hover-mode="tk"
               href="{{ $tkFormUrl }}" target="_blank" rel="noopener noreferrer">
                <span class="spmb-cta__meta">{{ $copy['hero']['cta_tk']['badge'] }}</span>
                <span class="spmb-cta__main">
                    <strong>{{ $copy['hero']['cta_tk']['label'] }}</strong>
                </span>
                <small class="spmb-cta__sub">{{ $copy['hero']['cta_tk']['sub'] }}</small>
            </a>
            <a class="spmb-cta spmb-cta--sd" data-spmb-form="sd" data-spmb-hover-mode="sd"
               href="{{ $sdFormUrl }}" target="_blank" rel="noopener noreferrer">
                <span class="spmb-cta__meta">{{ $copy['hero']['cta_sd']['badge'] }}</span>
                <span class="spmb-cta__main">
                    <strong>{{ $copy['hero']['cta_sd']['label'] }}</strong>
                </span>
                <small class="spmb-cta__sub">{{ $copy['hero']['cta_sd']['sub'] }}</small>
            </a>
            <a class="spmb-cta spmb-cta--brochure" href="{{ $brochureUrl }}" data-spmb-brochure-trigger data-spmb-hover-mode="brochure">
                <span class="spmb-cta__meta">{{ $copy['hero']['cta_brochure']['badge'] }}</span>
                <strong class="spmb-cta__main">{{ $copy['hero']['cta_brochure']['label'] }}</strong>
                <small class="spmb-cta__sub">{{ $copy['hero']['cta_brochure']['sub'] }}</small>
            </a>
        </div>
    </div>
</section>
