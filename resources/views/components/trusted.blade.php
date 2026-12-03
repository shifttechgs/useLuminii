@php
    // Real clients only (same files as components.logos). h = rendered height, tuned per mark
    // so every logo reads at the same optical weight. dark = a light mark that needs a silhouette.
    $trustLogos = array_values(array_filter([
        ['file' => 'vpw.png',             'name' => 'Vision Plus Wealth',   'w' => 718, 'hh' => 234, 'h' => 34],
        ['file' => 'payhse.png',          'name' => 'Payhouse Finance',     'w' => 722, 'hh' => 296, 'h' => 44],
        ['file' => 'BSlwebbold.png',      'name' => 'BSL Services',         'w' => 508, 'hh' => 219, 'h' => 42],
        ['file' => 'baardy.png',          'name' => 'Baardy Micro Capital', 'w' => 510, 'hh' => 151, 'h' => 34],
        ['file' => 'spring_kleaners.png', 'name' => 'Spring Kleaners',      'w' => 389, 'hh' => 84,  'h' => 26, 'dark' => true],
    ], fn ($l) => file_exists(public_path('assets/images/logo/clients/' . $l['file']))));
@endphp
@if(count($trustLogos))
<!-- TRUSTED BY: a line of text, then a slow marquee of client logos (static row with reduced motion) -->
<section class="lp-trust" aria-labelledby="trust-heading">
    <div class="lp-wrap">
        <h2 class="lp-trust__title" id="trust-heading">Trusted by growing service businesses</h2>
    </div>
    <div class="lp-trust__marquee">
        <div class="lp-trust__track">
            {{-- Two identical sets for a seamless loop. Each set repeats the logos so it is wider than
                 the screen; only the first pass of the first set is read by screen readers. --}}
            @foreach([0, 1] as $set)
            <ul class="lp-trust__set"@if($set) aria-hidden="true"@endif>
                @foreach([0, 1, 2] as $rep)
                @foreach($trustLogos as $logo)
                @php $echo = $set || $rep; @endphp
                <li class="{{ !empty($logo['dark']) ? 'is-light-mark' : '' }}" style="--h: {{ $logo['h'] }}px"@if($echo && !$set) aria-hidden="true"@endif>
                    <img src="{{ asset('assets/images/logo/clients/' . $logo['file']) }}" alt="{{ $echo ? '' : $logo['name'] }}" width="{{ $logo['w'] }}" height="{{ $logo['hh'] }}" loading="lazy" decoding="async">
                </li>
                @endforeach
                @endforeach
            </ul>
            @endforeach
        </div>
    </div>
</section>
@endif
