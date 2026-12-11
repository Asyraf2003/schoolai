<section class="ppdb-section ppdb-pathways" id="jalur-ppdb" data-ppdb-chapter="pathways" aria-labelledby="ppdb-pathways-title">
    <header class="ppdb-section__header">
        <p class="ppdb-section__eyebrow">{{ $copy['pathways']['eyebrow'] }}</p>
        <h2 class="ppdb-section__title" id="ppdb-pathways-title">{{ $copy['pathways']['title'] }}</h2>
        <p class="ppdb-section__subtitle">{{ $copy['pathways']['subtitle'] }}</p>
    </header>

    <div class="ppdb-pathways__grid">
        @foreach ($pathways as $pathway)
            <article class="ppdb-card ppdb-card--{{ $pathway['key'] }}"
                     data-ppdb-pathway="{{ $pathway['key'] }}"
                     aria-labelledby="ppdb-pathway-{{ $pathway['key'] }}-title">
                <div class="ppdb-card__media">
                    <img src="{{ $pathway['media']['url'] }}"
                         @if (! empty($pathway['media']['srcset'])) srcset="{{ $pathway['media']['srcset'] }}" sizes="(min-width: 1024px) 420px, (min-width: 768px) 46vw, 92vw" @endif
                         alt="{{ $pathway['media_alt'] }}" width="800" height="533" loading="lazy" decoding="async">
                    <span class="ppdb-card__code">{{ $pathway['code'] }}</span>
                </div>
                <div class="ppdb-card__body">
                    <p class="ppdb-card__badge">{{ $pathway['badge'] }}</p>
                    <h3 class="ppdb-card__title" id="ppdb-pathway-{{ $pathway['key'] }}-title">{{ $pathway['title'] }}</h3>
                    <p class="ppdb-card__tagline">{{ $pathway['tagline'] }}</p>
                    <p class="ppdb-card__description">{{ $pathway['description'] }}</p>
                    <ul class="ppdb-card__list">
                        @foreach ($pathway['highlights'] as $highlight)
                            <li>{{ $highlight }}</li>
                        @endforeach
                    </ul>
                    <a class="ppdb-card__cta" data-ppdb-pathway-cta="{{ $pathway['key'] }}"
                       href="{{ $pathway['href'] }}" target="_blank" rel="noopener noreferrer">
                        <span>{{ $pathway['cta_label'] }}</span>
                        <span class="ppdb-card__cta-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
