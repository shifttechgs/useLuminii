@extends('layouts.app')

@section('title', 'About useLuminii | Built for Service Businesses')
@section('description', 'Why useLuminii exists: good service businesses lose work to the admin around it. Built by ShiftTech in Cape Town and Harare.')
@section('og_title', 'About useLuminii')
@section('og_description', 'Built for the businesses that do the work. A product of ShiftTech, Cape Town and Harare.')

@php
    // What we believe: each one is something the product or the business actually does today.
    $beliefs = [
        ['One record, not five tools', 'The enquiry, the quote, the job and the invoice are the same record. Nothing gets typed twice.'],
        ['Plain words', 'Your team should understand every screen on day one. No jargon, no training manual.'],
        ['Priced for small teams', 'A monthly plan from R999, no setup fee, and a free setup call to get you running.'],
        ['We only show what\'s built', 'Every feature on this site is in the product today. No promises dressed up as features.'],
    ];

    // How we work with you: the real onboarding (see components.setup).
    $steps = [
        ['Pick a plan', 'Choose Starter or Business and sign up. No setup fee.'],
        ['Free setup call', 'We get your lead form live, connect WhatsApp, bring your client list across and show your team how it works.'],
        ['Help when you need it', 'Questions after go-live? Call or WhatsApp us and talk to a person.'],
    ];
@endphp

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => route('about')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    {{-- HERO: the homepage hero's centred copy, without a product stage --}}
    <section class="lp-fh lp-fh--copy" id="about-top" aria-labelledby="about-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">About useLuminii</div>
                <h1 class="lp-fh__h1" id="about-heading">
                    <span class="lp-fh__h1-line">Built for the businesses</span>
                    <span class="lp-fh__h1-line">that <span class="lp-fh__accent">do the work</span></span>
                </h1>
                <p class="lp-fh__sub">Plumbers, electricians, salons, solar installers. Businesses that are good at the work and buried in the admin around it. useLuminii carries that admin, so the work gets the attention.</p>
                <div class="lp-fh__ctas">
                    <a href="{{ url('/') }}#booking" class="lp-fh__btn lp-fh__btn--solid">Get started</a>
                    <a href="{{ route('features') }}" class="lp-fh__btn lp-fh__btn--ghost">See what it does <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- WHY: the problem, told plainly --}}
    <section class="lp-ab-why" aria-labelledby="why-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">Why we built it</div>
                <h2 id="why-heading">Good businesses<br><em>lose work to admin.</em></h2>
            </header>
            <div class="lp-ab-story">
                <p>Most service businesses don't fail for lack of customers. They get busy, and the busier they get, the more slips through: an enquiry left on WhatsApp, a quote never sent, a finished job never invoiced.</p>
                <p>The tools they use weren't made to work together. The enquiry lives in one place, the quote in another, the schedule on a whiteboard and the money in a spreadsheet. The owner becomes the thing that connects them, from memory.</p>
                <p>useLuminii puts it all on one record, from the first message to the money in the bank, so the business can grow without the owner holding it together by hand.</p>
            </div>
        </div>
    </section>

    {{-- BELIEFS: four principles, numbered --}}
    <section class="lp-sol-fit" aria-labelledby="believe-heading">
        <div class="lp-wrap">
            <header class="lp-sol-fit__intro">
                <div class="lp-section__label">What we believe</div>
                <h2 id="believe-heading">Simple to use.<br><em>Honest about it.</em></h2>
            </header>
            <ul class="lp-sol-fit__grid">
                @foreach($beliefs as $i => [$name, $line])
                <li>
                    <span class="lp-sol-fit__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <strong>{{ $name }}</strong>
                    <p>{{ $line }}</p>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- WHO: facts only (from the ShiftTech page): studio, cities, founder; direct contact --}}
    <section class="lp-ft-hub lp-ab-who" aria-labelledby="who-heading">
        <div class="lp-wrap">
            <header class="lp-ft-hub__intro">
                <div>
                    <div class="lp-section__label">Who's behind it</div>
                    <h2 id="who-heading">A product of<br><em>ShiftTech.</em></h2>
                </div>
                <p>useLuminii is built by ShiftTech, a software studio in Cape Town and Harare founded by Prosper. ShiftTech also builds custom software and websites for businesses that need more than a product off the shelf.</p>
            </header>
            <ul class="lp-ft-hub__list">
                <li><i class="ph ph-map-pin" aria-hidden="true"></i><strong>Cape Town and Harare</strong><p>Built close to the businesses that use it, priced in rand.</p></li>
                <li><i class="ph ph-phone" aria-hidden="true"></i><strong><a href="tel:+27814303023" class="lp-ab-link">+27 81 430 3023</a></strong><p>Call or <a href="https://wa.me/27814303023" target="_blank" rel="noopener" class="lp-ab-link">WhatsApp us</a>. Ask us anything before you sign up.</p></li>
                <li><i class="ph ph-globe" aria-hidden="true"></i><strong><a href="https://shifttechgs.com" target="_blank" rel="noopener" class="lp-ab-link">shifttechgs.com</a></strong><p>Need a website or a custom build? That's ShiftTech's other work.</p></li>
            </ul>
        </div>
    </section>

    {{-- HOW: working with us, three steps --}}
    <section class="lp-ab-how" aria-labelledby="how-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">How we work with you</div>
                <h2 id="how-heading">You're not<br><em>on your own.</em></h2>
                <p>Every plan comes with a free setup call, so your team starts with the workflow already in place.</p>
            </header>
            <ol class="lp-sol-leak__list lp-ab-steps">
                @foreach($steps as $i => [$name, $line])
                <li><time>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</time><div><strong>{{ $name }}</strong><p>{{ $line }}</p></div></li>
                @endforeach
            </ol>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
