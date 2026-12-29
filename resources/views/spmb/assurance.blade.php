<section class="spmb-section spmb-assurance" id="jaminan-mutu" data-spmb-chapter="assurance" aria-labelledby="spmb-assurance-title">
    <header class="spmb-section__header">
        <p class="spmb-section__eyebrow">{{ $copy['assurance']['eyebrow'] }}</p>
        <h2 class="spmb-section__title" id="spmb-assurance-title">{{ $copy['assurance']['title'] }}</h2>
        <p class="spmb-section__subtitle">{{ $copy['assurance']['subtitle'] }}</p>
    </header>

    <div class="spmb-assurance__columns">
        <div class="spmb-panel">
            <h3 class="spmb-panel__heading">{{ $copy['assurance']['qa_heading'] }}</h3>
            <ol class="spmb-outcomes">
                @foreach ($copy['assurance']['outcomes'] as $outcome)
                    <li class="spmb-outcomes__item">
                        <span class="spmb-outcomes__code" aria-hidden="true">{{ $outcome['code'] }}</span>
                        <div>
                            <strong>{{ $outcome['title'] }}</strong>
                            <p>{{ $outcome['detail'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="spmb-panel">
            <h3 class="spmb-panel__heading">{{ $copy['assurance']['steps_heading'] }}</h3>
            <ol class="spmb-steps">
                @foreach ($copy['assurance']['steps'] as $step)
                    <li class="spmb-steps__item">
                        <span class="spmb-steps__num" aria-hidden="true">{{ $step['number'] }}</span>
                        <div>
                            <strong>{{ $step['title'] }}</strong>
                            <p>{{ $step['detail'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <div class="spmb-final" data-spmb-final>
        <div class="spmb-final__copy">
            <h3 class="spmb-final__title">{{ $copy['assurance']['final']['title'] }}</h3>
            <p class="spmb-final__description">{{ $copy['assurance']['final']['description'] }}</p>
        </div>
        <div class="spmb-final__actions">
            <a class="spmb-final__btn spmb-final__btn--tk" href="{{ $tkFormUrl }}" target="_blank" rel="noopener noreferrer">
                <span>{{ $copy['assurance']['final']['cta_tk'] }}</span><span aria-hidden="true">↗</span>
            </a>
            <a class="spmb-final__btn spmb-final__btn--sd" href="{{ $sdFormUrl }}" target="_blank" rel="noopener noreferrer">
                <span>{{ $copy['assurance']['final']['cta_sd'] }}</span><span aria-hidden="true">↗</span>
            </a>
            <a class="spmb-final__btn spmb-final__btn--wa" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                <span>{{ $copy['assurance']['final']['cta_wa'] }}</span><span aria-hidden="true">↗</span>
            </a>
        </div>
        <p class="spmb-final__address">
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer">{{ $copy['assurance']['final']['address'] }}</a>
        </p>
    </div>
</section>
