<section class="ppdb-section ppdb-holistic" id="kurikulum-holistik" data-ppdb-chapter="holistic" aria-labelledby="ppdb-holistic-title">
    <header class="ppdb-section__header">
        <p class="ppdb-section__eyebrow">{{ $copy['holistic']['eyebrow'] }}</p>
        <h2 class="ppdb-section__title" id="ppdb-holistic-title">{{ $copy['holistic']['title'] }}</h2>
        <p class="ppdb-section__subtitle">{{ $copy['holistic']['subtitle'] }}</p>
    </header>

    <div class="ppdb-holistic__controls" role="group" aria-label="{{ $copy['holistic']['selector_label'] }}">
        @foreach ($dimensions as $dimension)
            <button class="ppdb-ring-btn" type="button"
                    data-ppdb-dimension-btn="{{ $dimension['key'] }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                <span class="ppdb-ring-btn__pillar">{{ $dimension['pillar'] }}</span>
                <strong class="ppdb-ring-btn__label">{{ $dimension['label'] }}</strong>
            </button>
        @endforeach
    </div>

    <div class="ppdb-holistic__grid">
        @foreach ($dimensions as $dimension)
            <article class="ppdb-dim" data-ppdb-dimension-card="{{ $dimension['key'] }}"
                     @if ($loop->first) data-active="true" @endif
                     aria-labelledby="ppdb-dim-{{ $dimension['key'] }}-title">
                <div class="ppdb-dim__media">
                    <img src="{{ $dimension['media']['url'] }}"
                         @if (! empty($dimension['media']['srcset'])) srcset="{{ $dimension['media']['srcset'] }}" sizes="(min-width: 1024px) 340px, (min-width: 768px) 44vw, 90vw" @endif
                         alt="{{ $dimension['media_alt'] }}" width="800" height="533" loading="lazy" decoding="async">
                </div>
                <div class="ppdb-dim__content">
                    <div class="ppdb-dim__top">
                        <span class="ppdb-dim__index">{{ $dimension['display_index'] }}</span>
                        <span class="ppdb-dim__pillar">{{ $dimension['pillar'] }} · {{ $dimension['label'] }}</span>
                    </div>
                    <h3 class="ppdb-dim__title" id="ppdb-dim-{{ $dimension['key'] }}-title">{{ $dimension['title'] }}</h3>
                    <p class="ppdb-dim__description">{{ $dimension['description'] }}</p>
                    <ul class="ppdb-dim__chips">
                        @foreach ($dimension['programs'] as $programName)
                            <li>{{ $programName }}</li>
                        @endforeach
                    </ul>
                </div>
            </article>
        @endforeach
    </div>
</section>
