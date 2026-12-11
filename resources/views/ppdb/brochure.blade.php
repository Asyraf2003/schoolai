<section class="ppdb-brochure" data-ppdb-brochure aria-label="{{ $copy['hero']['cta_brochure']['label'] }}" hidden>
    <div class="ppdb-brochure__bar">
        <button class="ppdb-brochure__back" type="button" data-ppdb-brochure-back>{{ $copy['brochure']['back'] }}</button>
    </div>
    <div class="ppdb-brochure__reader" data-ppdb-brochure-reader tabindex="0">
        <p class="ppdb-brochure__status" role="status">{{ $copy['brochure']['loading'] }}</p>
        <a class="ppdb-brochure__direct" href="{{ $brochureUrl }}">{{ $copy['brochure']['direct'] }}</a>
        <template data-ppdb-brochure-template>
            <img class="ppdb-brochure__image" src="{{ $brochureUrl }}"
                 alt="{{ $copy['brochure']['alt'] }}" width="1600" height="2513">
        </template>
    </div>
    <div class="ppdb-bricks" data-ppdb-bricks aria-hidden="true"></div>
</section>
