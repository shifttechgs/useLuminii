@extends('layouts.app')

@section('title', 'Case Studies | useLuminii')
@section('description', 'Real stories from service businesses using useLuminii, written up properly. Until they are ready, here is what each story will show.')
@section('og_title', 'Case Studies | useLuminii')
@section('og_description', 'Real stories from service businesses using useLuminii. No invented proof.')

@php
    // What every story will cover, in order.
    $covers = [
        ['Before', 'How the business ran: where enquiries came in, how quotes went out, and where work slipped.'],
        ['The setup', 'How useLuminii was set up around their services, their team and their client list.'],
        ['After', 'What changed in the day to day, in their words, with numbers only where they measured them.'],
    ];

    // Where work slips: the same problems the product is built around.
    $slips = [
        ['Enquiries left too long', 'Messages arrive on WhatsApp, email and calls, and some never get a reply.'],
        ['Quotes that take days', 'Each quote is typed from scratch, so it goes out late, or not at all.'],
        ['Jobs lost in the handover', 'A yes on a quote doesn\'t always become a booked job with a date and a person.'],
        ['Invoices never sent', 'Finished work waits to be billed, and late payments go unchased.'],
    ];
@endphp

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Case studies', 'item' => route('case-studies')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    <section class="lp-fh lp-fh--copy" id="cases-top" aria-labelledby="cases-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">Case studies</div>
                <h1 class="lp-fh__h1" id="cases-heading">
                    <span class="lp-fh__h1-line">Real stories,</span>
                    <span class="lp-fh__h1-line"><span class="lp-fh__accent">told properly</span></span>
                </h1>
                <p class="lp-fh__sub">We're writing up the stories of businesses running on useLuminii, with their permission and their numbers. We won't publish invented proof, so this page fills up as each one is ready.</p>
                <div class="lp-fh__ctas">
                    <a href="{{ route('solutions.business-operating-system') }}#demo" class="lp-fh__btn lp-fh__btn--solid">Try the demo</a>
                    <a href="{{ route('features') }}" class="lp-fh__btn lp-fh__btn--ghost">See what it does <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- WHAT EACH STORY SHOWS --}}
    <section class="lp-ab-why" aria-labelledby="covers-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">What each story shows</div>
                <h2 id="covers-heading">Before, during<br><em>and after.</em></h2>
                <p>Every story follows one business through the same three parts, so you can compare them with your own.</p>
            </header>
            <ol class="lp-sol-leak__list lp-ab-steps">
                @foreach($covers as $i => [$name, $line])
                <li><time>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</time><div><strong>{{ $name }}</strong><p>{{ $line }}</p></div></li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- WHERE WORK SLIPS --}}
    <section class="lp-sol-fit" aria-labelledby="slips-heading">
        <div class="lp-wrap">
            <header class="lp-sol-fit__intro">
                <div class="lp-section__label">The problems behind them</div>
                <h2 id="slips-heading">Where work<br><em>slips today.</em></h2>
            </header>
            <ul class="lp-sol-fit__grid">
                @foreach($slips as $i => [$name, $line])
                <li>
                    <span class="lp-sol-fit__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <strong>{{ $name }}</strong>
                    <p>{{ $line }}</p>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
