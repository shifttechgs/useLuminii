@extends('layouts.app')

@section('title', 'Features: Enquiries, Quotes, Jobs and Invoices | useLuminii')
@section('description', 'Every useLuminii feature: enquiries with a next action, client history, quotes clients accept online, a job calendar, invoices paid online, expenses and reports.')
@section('og_title', 'useLuminii Features')
@section('og_description', 'Everything between the enquiry and the paid invoice, in one place. Built for service businesses.')

@php
    // Each module only lists what the product does today. 'screen' reuses the homepage product
    // screens (components.partials.platform-screen); expenses and reports have their own below.
    $modules = [
        [
            'id' => 'enquiries', 'label' => 'Enquiries', 'icon' => 'ph-chat-circle-text', 'screen' => 'enquiries',
            'title' => 'Every enquiry,', 'em' => 'with a next step.',
            'lead' => 'Enquiries from your website form, a call, a referral or WhatsApp land in one list. Each one shows what to do next, and the urgent and the oldest rise to the top.',
            'points' => ['A lead capture form for your website, plus a shareable link and QR code', 'Where every enquiry came from: website, call, referral, email or social', 'A next action on every enquiry, so nothing waits without a reason', 'A pipeline board that flags enquiries going stale'],
        ],
        [
            'id' => 'clients', 'label' => 'Clients', 'icon' => 'ph-address-book', 'screen' => 'clients',
            'title' => 'The whole history,', 'em' => 'on one page.',
            'lead' => 'Every request, quote, job and invoice sits on the client\'s record, so whoever picks up the phone knows the story.',
            'points' => ['Requests, quotes, jobs and invoices on one record', 'Activity logged as it happens', 'Bring your list across from Excel, CSV, Xero or QuickBooks'],
        ],
        [
            'id' => 'quotes', 'label' => 'Quotes', 'icon' => 'ph-file-text', 'screen' => 'quotes',
            'title' => 'Quotes built from', 'em' => 'your own prices.',
            'lead' => 'Pick from your services, set the quantities and send it as a link or a PDF. Your client accepts online, and one click turns it into a job.',
            'points' => ['Your services and prices, set once', 'Send by link, or download a PDF', 'Clients accept, decline or ask a question online', 'An accepted quote becomes a job in one click'],
        ],
        [
            'id' => 'jobs', 'label' => 'Jobs', 'icon' => 'ph-calendar-check', 'screen' => 'jobs',
            'title' => 'Who\'s going where,', 'em' => 'and when.',
            'lead' => 'Approved work goes on the job calendar with the client, the address and the technician attached. Every status change is logged.',
            'points' => ['A job calendar the whole team can see', 'Assign jobs to team members', 'The quote\'s line items carry into the job', 'A status history on every job'],
        ],
        [
            'id' => 'invoices', 'label' => 'Invoices', 'icon' => 'ph-receipt', 'screen' => 'payments',
            'title' => 'From job to invoice,', 'em' => 'paid online.',
            'lead' => 'Build the invoice from the work you did and send it as a link. Your client pays by card online, and partial payments and overdue invoices show up on their own.',
            'points' => ['Invoices straight from the job', 'Online card payments through PayPal', 'Partial payments and balances tracked', 'Recurring invoices for maintenance contracts'],
        ],
        [
            'id' => 'expenses', 'label' => 'Expenses', 'icon' => 'ph-wallet', 'screen' => null,
            'title' => 'Costs sorted', 'em' => 'as you go.',
            'lead' => 'Log what you spend with the vendor, the category and a photo of the slip. At month end it is already in order.',
            'points' => ['Categories and vendors', 'Upload the receipt with each expense', 'Export to CSV for your accountant'],
        ],
        [
            'id' => 'stock', 'label' => 'Stock', 'icon' => 'ph-package', 'screen' => null,
            'title' => 'Know your stock', 'em' => 'before you run out.',
            'lead' => 'Keep a list of the parts and materials you carry. Add them to a job, and they come off stock when the job is completed. On the Business plan.',
            'points' => ['Quantity on hand, cost and sell price for every item', 'Parts on a job come off stock when it\'s completed, and go back if it\'s reopened', 'A notification when an item drops to its reorder level', 'A history of every change: received, used, counted'],
        ],
        [
            'id' => 'reports', 'label' => 'Reports', 'icon' => 'ph-chart-line-up', 'screen' => null,
            'title' => 'Know where', 'em' => 'the money is.',
            'lead' => 'See what you invoiced, what has been paid, what is overdue and what you spent, for this week, this month, this year or any range you pick.',
            'points' => ['Invoiced, paid, outstanding and overdue', 'Quotes and jobs by status', 'Any period, up to a custom range', 'Invoice and expense exports to CSV'],
        ],
    ];

    // What the client sees: no login, no app.
    $hub = [
        ['ph-file-text', 'Quotes by link', 'They open it on their phone, then accept, decline or ask a question.'],
        ['ph-credit-card', 'Invoices they can pay', 'A pay button on the invoice takes card payments online.'],
        ['ph-lock-key', 'Nothing to sign up for', 'Each link is private to that client. No account, no app.'],
    ];

    // Also included, on every plan where it applies (see pricing for the split).
    $extras = [
        ['ph-kanban', 'Pipeline board', 'Drag enquiries from New to Converted.'],
        ['ph-users-three', 'Team members', 'Add your team and assign the work.'],
        ['ph-bell', 'Notifications', 'Accepted quotes, payments and overdue invoices, in one inbox.'],
        ['ph-list-checks', 'Your services list', 'One list feeds your website form and your quotes.'],
        ['ph-whatsapp-logo', 'WhatsApp', 'Stay reachable where your clients already are.'],
        ['ph-file-csv', 'CSV exports', 'Take your invoices and expenses anywhere.'],
    ];
@endphp

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Features', 'item' => route('features')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ft">

    {{-- HERO: the homepage hero (centred copy on the tint), with an index of the modules below --}}
    <section class="lp-fh lp-fh--copy lp-fh--features" id="features-top" aria-labelledby="ft-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">Features</div>
                <h1 class="lp-fh__h1" id="ft-heading">
                    <span class="lp-fh__h1-line">Everything you need,</span>
                    <span class="lp-fh__h1-line"><span class="lp-fh__accent">enquiry to paid invoice</span></span>
                </h1>
                <p class="lp-fh__sub">Seven parts of one system, sharing one client record. What you capture as an enquiry becomes the quote, the job and the invoice without being typed again.</p>
                <div class="lp-fh__ctas">
                    <a href="{{ url('/') }}#booking" class="lp-fh__btn lp-fh__btn--solid">Get started</a>
                    <a href="#demo" class="lp-fh__btn lp-fh__btn--ghost">Try the demo <i class="ph ph-arrow-down" aria-hidden="true"></i></a>
                </div>
                <p class="lp-fh__trust">From R499 a month · No setup fee · Free setup call</p>
            </div>
            <nav class="lp-ft-index" aria-label="Features on this page">
                <ol>
                    @foreach($modules as $i => $m)
                    <li><a href="#{{ $m['id'] }}"><span>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>{{ $m['label'] }}</a></li>
                    @endforeach
                </ol>
            </nav>
        </div>
    </section>

    @include('components.live-demo')

    {{-- MODULES: copy and capabilities beside the product screen; sides alternate --}}
    @foreach($modules as $i => $m)
    <section class="lp-ft-mod{{ $i % 2 ? ' lp-ft-mod--flip' : '' }}" id="{{ $m['id'] }}" aria-labelledby="ft-{{ $m['id'] }}-h">
        <div class="lp-wrap lp-ft-mod__grid">
            <div class="lp-ft-mod__copy">
                <div class="lp-section__label">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }} &nbsp;{{ $m['label'] }}</div>
                <h2 id="ft-{{ $m['id'] }}-h">{{ $m['title'] }}<br><em>{{ $m['em'] }}</em></h2>
                <p>{{ $m['lead'] }}</p>
                <ul class="lp-ft-mod__points">
                    @foreach($m['points'] as $point)
                    <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="lp-backdrop">
                <figure class="lp-sol-trail__window lp-ft-mod__window">
                    <div class="lp-pf-window__bar"><span class="lp-pf-wordmark">use<strong>Luminii</strong></span><span>Workspace / <b>{{ $m['label'] }}</b></span><span class="lp-pf-avatar">TN</span></div>
                    <div class="lp-pf-screen">
                        @if($m['screen'])
                            @include('components.partials.platform-screen', ['key' => $m['screen'], 'view' => ['title' => $m['label'], 'icon' => $m['icon']]])
                        @elseif($m['id'] === 'expenses')
                            <div class="lp-pf-screen__head"><p class="lp-pf-screen__h"><i class="ph {{ $m['icon'] }}" aria-hidden="true"></i> Expenses</p><span>TN Plumbing</span></div>
                            <table class="lp-pf-table">
                                <caption class="lp-pf-sr">Illustrative expense records</caption>
                                <thead><tr><th>Vendor</th><th>Category</th><th>Amount</th></tr></thead>
                                <tbody>
                                    <tr><td><strong>Riverside Plumbing Supplies</strong><small>Geyser and fittings · slip attached</small></td><td><span class="lp-pf-pill">Materials</span></td><td>R4,120</td></tr>
                                    <tr><td><strong>Northside Fuel</strong><small>Fuel · slip attached</small></td><td><span class="lp-pf-pill">Travel</span></td><td>R860</td></tr>
                                    <tr><td><strong>Mobile contract</strong><small>Team phones · monthly</small></td><td><span class="lp-pf-pill">Overheads</span></td><td>R1,150</td></tr>
                                </tbody>
                            </table>
                            <p class="lp-pf-note"><i class="ph ph-paperclip" aria-hidden="true"></i><span>Vendor, category and the slip together. <strong>Ready for month end.</strong></span></p>
                        @elseif($m['id'] === 'stock')
                            <div class="lp-pf-screen__head"><p class="lp-pf-screen__h"><i class="ph {{ $m['icon'] }}" aria-hidden="true"></i> Stock</p><span>TN Plumbing</span></div>
                            <table class="lp-pf-table">
                                <caption class="lp-pf-sr">Illustrative stock items</caption>
                                <thead><tr><th>Item</th><th>On hand</th><th>Next action</th></tr></thead>
                                <tbody>
                                    <tr><td><strong>Geyser 150L</strong><small>Reorder at 2</small></td><td>1 each</td><td><span class="lp-pf-pill lp-pf-pill--amber">Reorder now</span></td></tr>
                                    <tr><td><strong>Copper pipe 15mm</strong><small>Reorder at 20</small></td><td>64 metre</td><td><span class="lp-pf-pill lp-pf-pill--green">In stock</span></td></tr>
                                    <tr><td><strong>Elbow 15mm</strong><small>Reorder at 30</small></td><td>118 each</td><td><span class="lp-pf-pill lp-pf-pill--green">In stock</span></td></tr>
                                </tbody>
                            </table>
                            <p class="lp-pf-note"><i class="ph ph-check-circle" aria-hidden="true"></i><span>Job JOB-4F21 completed: 6 m copper pipe and 4 elbows <strong>taken off stock.</strong></span></p>
                        @else
                            <div class="lp-pf-screen__head"><p class="lp-pf-screen__h"><i class="ph {{ $m['icon'] }}" aria-hidden="true"></i> Reports</p><span>This month</span></div>
                            <dl class="lp-ft-stats">
                                <div><dt>Invoiced</dt><dd>R48,600</dd></div>
                                <div><dt>Paid</dt><dd>R39,250</dd></div>
                                <div><dt>Outstanding</dt><dd>R9,350</dd></div>
                                <div><dt>Expenses</dt><dd>R14,780</dd></div>
                            </dl>
                            <table class="lp-pf-table">
                                <caption class="lp-pf-sr">Illustrative job counts by status</caption>
                                <thead><tr><th>Jobs</th><th>Count</th></tr></thead>
                                <tbody>
                                    <tr><td>Scheduled</td><td>6</td></tr>
                                    <tr><td>Completed</td><td>14</td></tr>
                                    <tr><td><span class="lp-pf-pill lp-pf-pill--amber">Overdue invoices</span></td><td>2</td></tr>
                                </tbody>
                            </table>
                        @endif
                    </div>
                </figure>
            </div>
        </div>
    </section>
    @endforeach

    {{-- CLIENT HUB: what the client sees, on the navy band --}}
    <section class="lp-ft-hub" id="client-hub" aria-labelledby="hub-heading">
        <div class="lp-wrap">
            <header class="lp-ft-hub__intro">
                <div>
                    <div class="lp-section__label">For your clients</div>
                    <h2 id="hub-heading">What your<br><em>client sees.</em></h2>
                </div>
                <p>Quotes and invoices go out as private links. Your client deals with them on their phone, and you see the answer in useLuminii.</p>
            </header>
            <ul class="lp-ft-hub__list">
                @foreach($hub as [$icon, $name, $line])
                <li><i class="ph {{ $icon }}" aria-hidden="true"></i><strong>{{ $name }}</strong><p>{{ $line }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ALSO INCLUDED: plain list --}}
    <section class="lp-sol-works" id="extras" aria-labelledby="extras-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">Also included</div>
                <h2 id="extras-heading">The parts that<br><em>hold it together.</em></h2>
                <p>Which plan includes what is on the <a href="{{ route('pricing') }}#compare" class="lp-ft-link">pricing page</a>.</p>
            </header>
            <ul class="lp-sol-works__list">
                @foreach($extras as [$icon, $name, $line])
                <li><i class="ph {{ $icon }}" aria-hidden="true"></i><strong>{{ $name }}</strong><p>{{ $line }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
