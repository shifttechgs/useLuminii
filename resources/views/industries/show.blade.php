@extends('layouts.app')

{{-- One template for every industry page; the copy lives in App\Support\Industries. --}}
@section('title', $industry['name'] . ' software | useLuminii')
@section('description', $industry['meta'] ?? $industry['sub'])
@section('og_title', 'useLuminii for ' . $industry['name'])
@section('og_description', $industry['sub'])

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $industry['name'], 'item' => route('industries.show', $slug)],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    <section class="lp-fh lp-fh--copy" id="industry-top" aria-labelledby="industry-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">For {{ \Illuminate\Support\Str::lcfirst($industry['name']) }}</div>
                <h1 class="lp-fh__h1" id="industry-heading">
                    <span class="lp-fh__h1-line">{{ $industry['line1'] }}</span>
                    <span class="lp-fh__h1-line"><span class="lp-fh__accent">{{ $industry['accent'] }}</span></span>
                </h1>
                <p class="lp-fh__sub">{{ $industry['sub'] }}</p>
                <div class="lp-fh__ctas">
                    <a href="{{ url('/') }}#booking" class="lp-fh__btn lp-fh__btn--solid">Get started</a>
                    <a href="{{ route('solutions.business-operating-system') }}#demo" class="lp-fh__btn lp-fh__btn--ghost">Try the demo <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </div>
                <p class="lp-fh__trust">From R499 a month · No setup fee · Free setup call</p>
            </div>
        </div>
    </section>

    {{-- WHERE WORK SLIPS: four moments from their week --}}
    <section class="lp-sol-leak" aria-labelledby="slips-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">The problem</div>
                <h2 id="slips-heading">Where work<br><em>slips today.</em></h2>
            </header>
            <ol class="lp-sol-leak__list">
                @foreach($industry['leaks'] as [$when, $what])
                <li><time>{{ $when }}</time><p>{{ $what }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- HOW IT FITS: the product in their words --}}
    <section class="lp-ft-hub" aria-labelledby="fits-heading">
        <div class="lp-wrap">
            <header class="lp-ft-hub__intro">
                <div>
                    <div class="lp-section__label">How it fits</div>
                    <h2 id="fits-heading">One record,<br><em>start to finish.</em></h2>
                </div>
                <p>The same useLuminii every business gets, set up around your services, your team and your clients on a free setup call.</p>
            </header>
            <ul class="lp-ft-hub__list lp-ind-fits">
                @foreach($industry['fits'] as $i => [$name, $line])
                <li><span class="lp-ind-fits__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $name }}</strong><p>{{ $line }}</p></li>
                @endforeach
            </ul>
            @if($industry['note'])
            <p class="lp-ind-note"><i class="ph ph-info" aria-hidden="true"></i>{{ $industry['note'] }}</p>
            @endif
        </div>
    </section>

    {{-- OTHER INDUSTRIES --}}
    <section class="lp-ab-how" aria-labelledby="others-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">Other industries</div>
                <h2 id="others-heading">Built for<br><em>service businesses.</em></h2>
                <p>Every business that quotes, books and bills its work runs the same way underneath.</p>
            </header>
            <ul class="lp-ab-more lp-ind-others">
                @foreach($others as $otherSlug => $other)
                <li><a href="{{ route('industries.show', $otherSlug) }}">{{ $other['name'] }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a><p>{{ $other['short'] }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
