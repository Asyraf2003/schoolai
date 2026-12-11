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
                        <span class="ppdb-cta__arrow" aria-hidden="true">↗</span>
                    </span>
                    <small class="ppdb-cta__sub">{{ $copy['hero']['cta_tk']['sub'] }}</small>
                </a>
                <a class="ppdb-cta ppdb-cta--sd" data-ppdb-form="sd" data-ppdb-hover-mode="sd"
                   href="{{ $sdFormUrl }}" target="_blank" rel="noopener noreferrer">
                    <span class="ppdb-cta__meta">{{ $copy['hero']['cta_sd']['badge'] }}</span>
                    <span class="ppdb-cta__main">
                        <strong>{{ $copy['hero']['cta_sd']['label'] }}</strong>
                        <span class="ppdb-cta__arrow" aria-hidden="true">↗</span>
                    </span>
                    <small class="ppdb-cta__sub">{{ $copy['hero']['cta_sd']['sub'] }}</small>
                </a>
            </div>
        </div>

        <div class="ppdb-hero__viewport">
            <div class="ppdb-hero__hit" data-ppdb-stage-hit aria-hidden="true"></div>
            <div class="ppdb-hero__hud">
                <p class="ppdb-hero__hint" aria-hidden="true">
                    <span class="ppdb-hero__hint-dot"></span>
                    <span>{{ $copy['hero']['stage_hint'] }}</span>
                </p>
                <div class="ppdb-modes" role="group" aria-label="{{ $copy['hero']['stage_modes_label'] }}">
                    @foreach ($copy['hero']['modes'] as $modeKey => $modeLabel)
                        <button class="ppdb-modes__btn" type="button"
                                data-ppdb-mode-btn="{{ $modeKey }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $modeLabel }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <dl class="ppdb-facts">
        @foreach ($copy['hero']['facts'] as $fact)
            <div class="ppdb-facts__item">
                <dt>{{ $fact['value'] }}</dt>
                <dd>{{ $fact['label'] }}</dd>
            </div>
        @endforeach
    </dl>
</section>
