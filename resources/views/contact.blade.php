@extends('layouts.app')

@section('title', 'Contact - useLuminii')
@section('description', 'Talk to the useLuminii team: call, WhatsApp or email us, or book a call about your service business.')
@section('og_title', 'Contact | useLuminii')
@section('og_description', 'Call, WhatsApp or email useLuminii, or book a call about your service business.')

@php
    // Direct channels: the same numbers and inbox used across the site.
    $channels = [
        ['ph-phone', 'Call us', '+27 81 430 3023', 'tel:+27814303023', 'Talk it through with the team.'],
        ['ph-whatsapp-logo', 'WhatsApp', 'Start a conversation', 'https://wa.me/27814303023', 'Send a message when it suits you. We reply in the chat.'],
        ['ph-envelope-simple', 'Email', 'hello@useluminii.com', 'mailto:hello@useluminii.com', 'For anything longer, or with attachments.'],
    ];
@endphp

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ContactPage',
    'name' => 'Contact - useLuminii',
    'url' => url('/contact'),
    'description' => 'Call, WhatsApp or email useLuminii, or book a call about your service business.',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    {{-- HERO: homepage hero copy, then the three direct channels --}}
    <section class="lp-fh lp-fh--copy" id="contact-top" aria-labelledby="contact-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">Contact</div>
                <h1 class="lp-fh__h1" id="contact-heading">
                    <span class="lp-fh__h1-line">Talk to us</span>
                    <span class="lp-fh__h1-line"><span class="lp-fh__accent">the way you like</span></span>
                </h1>
                <p class="lp-fh__sub">Call, WhatsApp or email us with a question. Or tell us about your business below and we'll set up a call to walk you through useLuminii.</p>
            </div>
            <ul class="lp-ab-channels">
                @foreach($channels as [$icon, $label, $value, $href, $line])
                <li>
                    <i class="ph {{ $icon }}" aria-hidden="true"></i>
                    <span class="lp-ab-channels__label">{{ $label }}</span>
                    <a href="{{ $href }}"@if(str_starts_with($href, 'http')) target="_blank" rel="noopener"@endif>{{ $value }}</a>
                    <p>{{ $line }}</p>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- The shared booking form (it sends visitors back here after submitting) --}}
    @include('components.cta')
</div>
@endsection
