@extends('layouts.app')

@section('title', 'Security and Privacy | useLuminii')
@section('description', 'How useLuminii keeps your business data separate, controls who can sign in, and keeps card details off our servers.')
@section('og_title', 'Security and Privacy | useLuminii')
@section('og_description', 'How useLuminii looks after your business and client data.')

@php
    // Each point is what the product does today (see BusinessScope, User::canAccessPanel,
    // the token on quotes and invoices, ActivityLog, the PayPal checkout, DB_SSLMODE).
    $measures = [
        ['ph-buildings', 'Your data stays yours', 'Every record belongs to one business, and every lookup is limited to that business, so businesses can\'t see each other\'s records.'],
        ['ph-user-circle', 'A login for each person', 'Everyone on your team signs in with their own account and a role. Switch someone off and their access stops.'],
        ['ph-link-simple', 'Private client links', 'Quotes and invoices go to clients as links with a long random code. Only someone with the link can open it.'],
        ['ph-credit-card', 'Card details never touch us', 'Clients pay through PayPal\'s checkout. Card numbers go to PayPal, not to useLuminii.'],
        ['ph-lock-simple', 'Encrypted connections', 'Your data travels to the database over an encrypted connection, and passwords are stored only as secure hashes.'],
        ['ph-clock-counter-clockwise', 'A record of changes', 'Key changes to enquiries, quotes, jobs and invoices are logged with who made them and when.'],
    ];

    // POPIA: what the product helps with, and what stays with the business.
    $shared = [
        ['What useLuminii helps with', 'Client details in one place instead of scattered across phones, chats and spreadsheets, so they are easier to find, correct or remove.'],
        ['What stays with you', 'Your own policies, who you give access to, how your team handles client information, and your legal obligations under POPIA.'],
    ];
@endphp

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Security', 'item' => route('security')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    <section class="lp-fh lp-fh--copy" id="security-top" aria-labelledby="security-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">Security and privacy</div>
                <h1 class="lp-fh__h1" id="security-heading">
                    <span class="lp-fh__h1-line">Your clients trust you.</span>
                    <span class="lp-fh__h1-line"><span class="lp-fh__accent">We look after that.</span></span>
                </h1>
                <p class="lp-fh__sub">Client names, numbers, quotes and payments are the heart of your business. Here is how useLuminii looks after them, in plain words.</p>
            </div>
        </div>
    </section>

    {{-- WHAT WE DO: six measures on navy --}}
    <section class="lp-ft-hub lp-ab-measures" aria-labelledby="measures-heading">
        <div class="lp-wrap">
            <header class="lp-ft-hub__intro">
                <div>
                    <div class="lp-section__label">What we do</div>
                    <h2 id="measures-heading">Built in,<br><em>not bolted on.</em></h2>
                </div>
                <p>These protections are part of how useLuminii works. There's nothing to switch on.</p>
            </header>
            <ul class="lp-ft-hub__list">
                @foreach($measures as [$icon, $name, $line])
                <li><i class="ph {{ $icon }}" aria-hidden="true"></i><strong>{{ $name }}</strong><p>{{ $line }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- POPIA: shared responsibility, stated honestly --}}
    <section class="lp-ab-why" aria-labelledby="popia-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">POPIA</div>
                <h2 id="popia-heading">A tool that helps.<br><em>Not a guarantee.</em></h2>
                <p>Keeping client information in one system makes the Protection of Personal Information Act easier to live with. It doesn't make you compliant on its own.</p>
            </header>
            <ol class="lp-sol-leak__list lp-ab-steps">
                @foreach($shared as $i => [$name, $line])
                <li><time>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</time><div><strong>{{ $name }}</strong><p>{{ $line }}</p></div></li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- QUESTIONS: where to go next --}}
    <section class="lp-ab-how" aria-labelledby="more-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">More detail</div>
                <h2 id="more-heading">Still have<br><em>a question?</em></h2>
            </header>
            <ul class="lp-ab-more">
                <li><a href="{{ route('privacy-policy') }}">Privacy policy <i class="ph ph-arrow-right" aria-hidden="true"></i></a><p>What we collect, why, and how to ask us to change or delete it.</p></li>
                <li><a href="{{ route('terms') }}">Terms of service <i class="ph ph-arrow-right" aria-hidden="true"></i></a><p>The basics of using the site and working with us.</p></li>
                <li><a href="mailto:hello@useluminii.com">hello@useluminii.com <i class="ph ph-arrow-right" aria-hidden="true"></i></a><p>Ask us anything about how your data is handled.</p></li>
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
