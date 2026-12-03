@extends('layouts.app')

@section('title', 'Business Operating System for Service Businesses')
@section('description', 'useLuminii connects enquiries, quotes, jobs, invoices and expenses for service businesses, so no job gets lost between WhatsApp, a notebook and a spreadsheet. No setup fee.')
@section('keywords', 'business operating system for service businesses, service business software, service business CRM, business management system for service companies, job management software South Africa')
@section('og_title', 'A Business Operating System for Service Businesses')
@section('og_description', 'One record from the first enquiry to the paid invoice. Built for service businesses in South Africa.')

@php
    // Where work leaks out: a plain week, told in timestamps. No statistics we can't source.
    $leaks = [
        ['Mon 07:40', 'A new enquiry arrives on WhatsApp while you\'re on a job. By lunch it\'s buried under forty other messages.'],
        ['Tue 16:10', 'You price the job in your head and promise a quote tonight. It\'s still in drafts on Friday.'],
        ['Thu 09:00', 'The client says yes on the phone. Nobody writes down the day, the address or who\'s going.'],
        ['Month end', 'Three finished jobs were never invoiced. You find out when the bank balance doesn\'t add up.'],
    ];

    // One job carried through the product. Each step opens the real screen from the homepage
    // (components.partials.platform-screen), so the sample client is the same everywhere.
    $trail = [
        'enquiries' => ['Enquiry', 'ph-chat-circle-text', 'Amina asks for a new water heater.', 'Her request lands in your enquiry list with the next thing to do: make first contact.', 'Enquiries'],
        'quotes'    => ['Quote', 'ph-file-text', 'You quote R8,500. She accepts.', 'The quote is built against her record, and accepting it creates the job for you.', 'Quotes'],
        'jobs'      => ['Job', 'ph-calendar-check', 'Thabo is booked for 11:00.', 'The appointment, the technician and the status sit in one record the whole team can see.', 'Jobs'],
        'payments'  => ['Invoice', 'ph-receipt', 'The invoice goes out from the job.', 'Payments are recorded against it, so you always know what is still outstanding.', 'Payments'],
    ];

    // Works with: only what the product supports today.
    $integrations = [
        ['ph-whatsapp-logo', 'WhatsApp', 'Stay reachable on the channel your clients already use.'],
        ['ph-credit-card', 'Online card payments', 'Clients pay their invoices online through PayPal.'],
        ['ph-file-xls', 'Excel and CSV', 'Bring your client list across, and export your reports.'],
        ['ph-arrow-square-in', 'Xero and QuickBooks', 'Switching? We import your clients from their exports.'],
    ];

    // What it replaces: the tool people use today, and what takes its place.
    $swaps = [
        ['WhatsApp threads and missed calls', 'One list of enquiries, each with the next thing to do'],
        ['Quotes typed up in Word at night', 'Quotes built from your own prices, approved online'],
        ['A whiteboard and a group chat', 'A job calendar your whole team can see'],
        ['A spreadsheet of who still owes you', 'Invoices that flag themselves when they\'re overdue'],
        ['A shoebox of slips at tax time', 'Expenses logged against the work, with reports'],
    ];

    // Industries that match the quote → job → invoice flow today.
    $fits = [
        ['Home services & trades', 'Call-outs, quotes and follow-up work, tracked per client and address.'],
        ['Solar installers', 'Long quotes, site visits and staged installs, without losing the lead in between.'],
        ['Estate agents', 'Every buyer and seller enquiry captured, with a next step against each one.'],
        ['Auto dealers', 'Enquiries from every listing in one place, followed up before they go cold.'],
    ];
@endphp

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Business Operating System for Service Businesses', 'item' => route('solutions.business-operating-system')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp">

    {{-- HERO: editorial, left-aligned; copy and actions sit in a row under the headline --}}
    <section class="lp-sol-hero" aria-labelledby="sol-heading">
        <div class="lp-wrap">
            <nav class="lp-sol-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Service businesses</span></nav>
            <h1 id="sol-heading">Every job, from the first message<br><em>to the money in the bank.</em></h1>
            <div class="lp-sol-hero__row">
                <p>useLuminii is a business operating system for service businesses. Enquiries, quotes, jobs and invoices live in one place, so nothing falls between WhatsApp, a notebook and a spreadsheet.</p>
                <div class="lp-sol-hero__actions">
                    <div class="lp-sol-hero__buttons">
                        <a href="{{ url('/') }}#booking" class="lp-sol-btn lp-sol-btn--solid">Get started</a>
                        <a href="{{ route('pricing') }}" class="lp-sol-btn">See pricing</a>
                    </div>
                    <span class="lp-sol-hero__meta">From R999 a month. No setup fee.</span>
                </div>
            </div>
        </div>
    </section>

    @include('components.trusted')

    {{-- LEAKS: sticky heading left, a week in timestamps right --}}
    <section class="lp-sol-leak" aria-labelledby="leak-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">The problem</div>
                <h2 id="leak-heading">Where the work<br><em>leaks out.</em></h2>
                <p>Most service businesses don't lose jobs to a competitor. They lose them in the gaps between the tools they already use.</p>
            </header>
            <ol class="lp-sol-leak__list">
                @foreach($leaks as [$when, $what])
                <li><time>{{ $when }}</time><p>{{ $what }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- TRAIL: one job through the product. Steps are tabs; the window shows the real screen. --}}
    <section class="lp-sol-trail" aria-labelledby="trail-heading" data-sol-trail>
        <div class="lp-wrap">
            <header class="lp-sol-trail__intro">
                <div>
                    <div class="lp-section__label">How it works</div>
                    <h2 id="trail-heading">One record,<br><em>start to finish.</em></h2>
                </div>
                <p>Follow one job through useLuminii. Each step starts from the last, so nothing is typed twice and nothing goes missing.</p>
            </header>
            <div class="lp-sol-trail__body">
                <div class="lp-sol-trail__steps" role="tablist" aria-label="One job, step by step">
                    @foreach($trail as $key => [$stage, $icon, $title, $line, $screen])
                    <button type="button" class="lp-sol-trail__step{{ $loop->first ? ' is-active' : '' }}" role="tab" id="trail-tab-{{ $key }}" aria-controls="trail-panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-trail-tab="{{ $key }}">
                        <span class="lp-sol-trail__stage"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $stage }}</span>
                        <strong>{{ $title }}</strong>
                        <span class="lp-sol-trail__line">{{ $line }}</span>
                    </button>
                    @endforeach
                </div>
                <div class="lp-backdrop">
                <figure class="lp-sol-trail__window">
                    <div class="lp-pf-window__bar"><span class="lp-pf-wordmark">use<strong>Luminii</strong></span><span>Workspace / <b data-trail-crumb>{{ reset($trail)[4] }}</b></span><span class="lp-pf-avatar">TN</span></div>
                    <div class="lp-sol-trail__screens">
                        @foreach($trail as $key => [$stage, $icon, $title, $line, $screen])
                        <div class="lp-pf-screen lp-sol-trail__screen{{ $loop->first ? ' is-active' : '' }}" role="tabpanel" id="trail-panel-{{ $key }}" aria-labelledby="trail-tab-{{ $key }}" data-trail-panel="{{ $key }}" data-crumb="{{ $screen }}"@unless($loop->first) hidden @endunless>
                            @include('components.partials.platform-screen', ['key' => $key, 'view' => ['title' => $screen, 'icon' => $icon]])
                        </div>
                        @endforeach
                    </div>
                </figure>
                </div>
            </div>
            <div class="lp-sol-trail__foot">
                <p>Illustrative preview, with a sample business and client.</p>
                <a href="{{ route('features') }}">See every feature <i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    {{-- SWAPS: what it replaces, as a two-column ledger --}}
    <section class="lp-sol-swap" aria-labelledby="swap-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">What it replaces</div>
                <h2 id="swap-heading">Fewer tools.<br><em>Less to remember.</em></h2>
                <p>You don't need another app on top of the ones you have. useLuminii takes their place.</p>
            </header>
            <div class="lp-sol-swap__table" role="table" aria-label="What useLuminii replaces">
                <div class="lp-sol-swap__head" role="row"><span role="columnheader">Instead of</span><span role="columnheader">You get</span></div>
                @foreach($swaps as [$before, $after])
                <div class="lp-sol-swap__row" role="row">
                    <span role="cell" class="lp-sol-swap__before">{{ $before }}</span>
                    <span role="cell" class="lp-sol-swap__after"><i class="ph ph-arrow-right" aria-hidden="true"></i>{{ $after }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FIT: the industries the flow suits today --}}
    <section class="lp-sol-fit" aria-labelledby="fit-heading">
        <div class="lp-wrap">
            <header class="lp-sol-fit__intro">
                <div class="lp-section__label">Who it's for</div>
                <h2 id="fit-heading">Built for businesses that<br><em>live on their enquiries.</em></h2>
            </header>
            <ul class="lp-sol-fit__grid">
                @foreach($fits as $i => [$name, $line])
                <li>
                    <span class="lp-sol-fit__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <strong>{{ $name }}</strong>
                    <p>{{ $line }}</p>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- WORKS WITH: plain list, no borrowed logos --}}
    <section class="lp-sol-works" aria-labelledby="works-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">Works with</div>
                <h2 id="works-heading">Fits around<br><em>your tools.</em></h2>
            </header>
            <ul class="lp-sol-works__list">
                @foreach($integrations as [$icon, $name, $line])
                <li><i class="ph {{ $icon }}" aria-hidden="true"></i><strong>{{ $name }}</strong><p>{{ $line }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection

@push('body-scripts')
<script>
// How it works: steps are tabs (click, or arrow keys) that swap the product screen.
(function () {
    var root = document.querySelector('[data-sol-trail]');
    if (!root) return;
    var tabs = [].slice.call(root.querySelectorAll('[data-trail-tab]'));
    var crumb = root.querySelector('[data-trail-crumb]');
    function show(tab, focus) {
        tabs.forEach(function (t) {
            var on = t === tab;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            var panel = document.getElementById(t.getAttribute('aria-controls'));
            panel.hidden = !on;
            panel.classList.toggle('is-active', on);
            if (on && crumb) crumb.textContent = panel.getAttribute('data-crumb');
        });
        if (focus) tab.focus();
    }
    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { show(t); });
        t.addEventListener('keydown', function (e) {
            var n = e.key === 'ArrowDown' || e.key === 'ArrowRight' ? 1 : e.key === 'ArrowUp' || e.key === 'ArrowLeft' ? -1 : 0;
            if (!n) return;
            e.preventDefault();
            show(tabs[(i + n + tabs.length) % tabs.length], true);
        });
    });
})();
</script>
@endpush
