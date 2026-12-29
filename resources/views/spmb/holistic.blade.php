<section class="spmb-section spmb-holistic" id="kurikulum-holistik" data-spmb-chapter="holistic" aria-labelledby="spmb-holistic-title">
    <header class="spmb-section__header">
        <p class="spmb-section__eyebrow">{{ $copy['holistic']['eyebrow'] }}</p>
        <h2 class="spmb-section__title" id="spmb-holistic-title">{{ $copy['holistic']['title'] }}</h2>
        <p class="spmb-section__subtitle">{{ $copy['holistic']['subtitle'] }}</p>
    </header>

    <div class="spmb-holistic__controls" role="group" aria-label="{{ $copy['holistic']['selector_label'] }}">
        @foreach ($dimensions as $dimension)
            <button class="spmb-ring-btn" type="button"
                    data-spmb-dimension-btn="{{ $dimension['key'] }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                <span class="spmb-ring-btn__pillar">{{ $dimension['pillar'] }}</span>
                <strong class="spmb-ring-btn__label">{{ $dimension['label'] }}</strong>
            </button>
        @endforeach
    </div>

    <div class="spmb-holistic__grid">
        @foreach ($dimensions as $dimension)
            <article class="spmb-dim" data-spmb-dimension-card="{{ $dimension['key'] }}"
                     @if ($loop->first) data-active="true" @endif
                     aria-labelledby="spmb-dim-{{ $dimension['key'] }}-title">
                <div class="spmb-dim__media">
                    <img src="{{ $dimension['media']['url'] }}"
                         @if (! empty($dimension['media']['srcset'])) srcset="{{ $dimension['media']['srcset'] }}" sizes="(min-width: 1024px) 340px, (min-width: 768px) 44vw, 90vw" @endif
                         alt="{{ $dimension['media_alt'] }}" width="800" height="533" loading="lazy" decoding="async">
                </div>
                <div class="spmb-dim__content">
                    <div class="spmb-dim__top">
                        <span class="spmb-dim__index">{{ $dimension['display_index'] }}</span>
                        <span class="spmb-dim__pillar">{{ $dimension['pillar'] }} · {{ $dimension['label'] }}</span>
                    </div>
                    <h3 class="spmb-dim__title" id="spmb-dim-{{ $dimension['key'] }}-title">{{ $dimension['title'] }}</h3>
                    <p class="spmb-dim__description">{{ $dimension['description'] }}</p>
                    <ul class="spmb-dim__chips">
                        @foreach ($dimension['programs'] as $programName)
                            <li>{{ $programName }}</li>
                        @endforeach
                    </ul>
                </div>
            </article>
        @endforeach
    </div>
</section>
