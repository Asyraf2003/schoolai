<section class="spmb-brochure" data-spmb-brochure aria-label="{{ $copy['hero']['cta_brochure']['label'] }}" hidden>
    <div class="spmb-brochure__reader" data-spmb-brochure-reader tabindex="0">
        <p class="spmb-brochure__status" role="status">{{ $copy['brochure']['loading'] }}</p>
        <a class="spmb-brochure__direct" href="{{ $brochureUrl }}">{{ $copy['brochure']['direct'] }}</a>
        <template data-spmb-brochure-template>
            <img class="spmb-brochure__image" src="{{ $brochureUrl }}"
                 alt="{{ $copy['brochure']['alt'] }}" width="1600" height="2513">
        </template>
    </div>
</section>
<svg class="spmb-brochure__filters" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
        <filter id="spmb-cloth-twist" filterUnits="userSpaceOnUse" x="0" y="0" color-interpolation-filters="sRGB">
            <feImage x="0" y="0" preserveAspectRatio="none" result="twist-field"/>
            <feDisplacementMap in="SourceGraphic" in2="twist-field" xChannelSelector="R" yChannelSelector="G" scale="0"/>
        </filter>
    </defs>
</svg>
