<section class="ppdb-section ppdb-assurance" id="jaminan-mutu" data-ppdb-chapter="assurance" aria-labelledby="ppdb-assurance-title">
    <header class="ppdb-section__header">
        <p class="ppdb-section__eyebrow">{{ $copy['assurance']['eyebrow'] }}</p>
        <h2 class="ppdb-section__title" id="ppdb-assurance-title">{{ $copy['assurance']['title'] }}</h2>
        <p class="ppdb-section__subtitle">{{ $copy['assurance']['subtitle'] }}</p>
    </header>

    <div class="ppdb-assurance__columns">
        <div class="ppdb-panel">
            <h3 class="ppdb-panel__heading">{{ $copy['assurance']['qa_heading'] }}</h3>
            <ol class="ppdb-outcomes">
                @foreach ($copy['assurance']['outcomes'] as $outcome)
                    <li class="ppdb-outcomes__item">
                        <span class="ppdb-outcomes__code" aria-hidden="true">{{ $outcome['code'] }}</span>
                        <div>
                            <strong>{{ $outcome['title'] }}</strong>
                            <p>{{ $outcome['detail'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="ppdb-panel">
            <h3 class="ppdb-panel__heading">{{ $copy['assurance']['steps_heading'] }}</h3>
            <ol class="ppdb-steps">
                @foreach ($copy['assurance']['steps'] as $step)
                    <li class="ppdb-steps__item">
                        <span class="ppdb-steps__num" aria-hidden="true">{{ $step['number'] }}</span>
                        <div>
                            <strong>{{ $step['title'] }}</strong>
                            <p>{{ $step['detail'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <div class="ppdb-final" data-ppdb-final>
        <div class="ppdb-final__copy">
            <h3 class="ppdb-final__title">{{ $copy['assurance']['final']['title'] }}</h3>
            <p class="ppdb-final__description">{{ $copy['assurance']['final']['description'] }}</p>
        </div>
        <div class="ppdb-final__actions">
            <a class="ppdb-final__btn ppdb-final__btn--tk" href="{{ $tkFormUrl }}" target="_blank" rel="noopener noreferrer">
                <span>{{ $copy['assurance']['final']['cta_tk'] }}</span><span aria-hidden="true">↗</span>
            </a>
            <a class="ppdb-final__btn ppdb-final__btn--sd" href="{{ $sdFormUrl }}" target="_blank" rel="noopener noreferrer">
                <span>{{ $copy['assurance']['final']['cta_sd'] }}</span><span aria-hidden="true">↗</span>
            </a>
            <a class="ppdb-final__btn ppdb-final__btn--wa" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                <span>{{ $copy['assurance']['final']['cta_wa'] }}</span><span aria-hidden="true">↗</span>
            </a>
        </div>
        <p class="ppdb-final__address">
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer">{{ $copy['assurance']['final']['address'] }}</a>
        </p>
    </div>
</section>
