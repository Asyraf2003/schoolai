<section class="spmb-section spmb-pathways" id="jalur-spmb" data-spmb-chapter="pathways" aria-labelledby="spmb-pathways-title">
    <header class="spmb-section__header">
        <p class="spmb-section__eyebrow">{{ $copy['pathways']['eyebrow'] }}</p>
        <h2 class="spmb-section__title" id="spmb-pathways-title">{{ $copy['pathways']['title'] }}</h2>
        <p class="spmb-section__subtitle">{{ $copy['pathways']['subtitle'] }}</p>
    </header>

    <div class="spmb-pathways__grid">
        @foreach ($pathways as $pathway)
            <article class="spmb-card spmb-card--{{ $pathway['key'] }}"
                     data-spmb-pathway="{{ $pathway['key'] }}"
                     aria-labelledby="spmb-pathway-{{ $pathway['key'] }}-title">
                <div class="spmb-card__media">
                    <img src="{{ $pathway['media']['url'] }}"
                         @if (! empty($pathway['media']['srcset'])) srcset="{{ $pathway['media']['srcset'] }}" sizes="(min-width: 1024px) 420px, (min-width: 768px) 46vw, 92vw" @endif
                         alt="{{ $pathway['media_alt'] }}" width="800" height="533" loading="lazy" decoding="async">
                    <span class="spmb-card__code">{{ $pathway['code'] }}</span>
                </div>
                <div class="spmb-card__body">
                    <p class="spmb-card__badge">{{ $pathway['badge'] }}</p>
                    <h3 class="spmb-card__title" id="spmb-pathway-{{ $pathway['key'] }}-title">{{ $pathway['title'] }}</h3>
                    <p class="spmb-card__tagline">{{ $pathway['tagline'] }}</p>
                    <p class="spmb-card__description">{{ $pathway['description'] }}</p>
                    <ul class="spmb-card__list">
                        @foreach ($pathway['highlights'] as $highlight)
                            <li>{{ $highlight }}</li>
                        @endforeach
                    </ul>
                    <a class="spmb-card__cta" data-spmb-pathway-cta="{{ $pathway['key'] }}"
                       href="{{ $pathway['href'] }}" target="_blank" rel="noopener noreferrer">
                        <span>{{ $pathway['cta_label'] }}</span>
                        <span class="spmb-card__cta-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
