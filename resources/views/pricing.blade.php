@extends('layouts.app')

@php
    // Pricing questions: rendered below and published as FAQPage structured data.
    $pricingFaqs = [
        ['q' => 'Is there a setup fee?', 'a' => 'No. Neither plan has a setup fee, monthly or annual. Every plan includes a free setup call: we get your lead form live on your website, connect WhatsApp and bring in your client list with you.'],
        ['q' => 'What counts as a user on the Business plan?', 'a' => 'A user is anyone who logs into the system to manage jobs, quotes, clients, or operations. Business includes 3 users; each extra user is R299 per month (R249 on annual billing). Client portal access does not count as a paid user seat.'],
        ['q' => 'Do I need a website?', 'a' => 'No. You get a lead capture form to add to your existing website, plus a hosted form link and QR code you can share on WhatsApp, Google or social media. If you want a new website, ShiftTech, our design studio, builds custom sites, quoted per project, and your form plugs straight in.'],
        ['q' => 'Can I start on Core and upgrade later?', 'a' => 'Yes. Start on Core on your own, then move to Business when you add people to the team or want the pipeline, expenses and reports. Your clients, quotes, jobs and invoices come with you.'],
        ['q' => 'How does annual billing work?', 'a' => 'You pay for 10 months upfront and get 12, so 2 months are free: R4,990 a year for Core, R17,990 for Business. Monthly plans have no lock-in and cancel with 30 days notice.'],
        ['q' => 'What if I need custom workflows?', 'a' => 'For custom workflows and integrations, or for multiple teams, locations or high job volumes, we start with a call to scope what you need, then send you a written proposal.'],
    ];
@endphp

@section('title', 'Pricing - useLuminii for Service Businesses in South Africa')
@section('description', 'Simple, transparent pricing for service businesses. Core R499/month for one person, or Business from R1,799/month with 3 users. No setup fees. Annual billing saves 2 months.')
@section('keywords', 'CRM pricing South Africa, service business software cost, job management software pricing, useLuminii pricing, CRM for contractors price')
@section('og_title', 'useLuminii Pricing - Transparent Plans for Service Businesses')
@section('og_description', 'Core R499/mo for one person, or Business from R1,799/mo with 3 users included. One operating system for service businesses.')

@push('head-scripts')
@php
    $monthly = fn (string $price, string $unit) => ['@type' => 'UnitPriceSpecification', 'price' => $price, 'priceCurrency' => 'ZAR', 'billingDuration' => 'P1M', 'unitText' => $unit];
    $pricingSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'useLuminii Pricing',
        'url' => url('/pricing'),
        'description' => 'Transparent pricing for useLuminii, the business operating system for service businesses.',
        'isPartOf' => ['@id' => url('/') . '#website'],
        'mainEntity' => [
            '@type' => 'SoftwareApplication',
            'name' => 'useLuminii',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'provider' => ['@id' => url('/') . '#organization'],
            'offers' => [
                ['@type' => 'Offer', 'name' => 'Core', 'price' => '499', 'priceCurrency' => 'ZAR',
                 'priceSpecification' => $monthly('499', 'per month, 1 user'),
                 'description' => 'For solo operators: lead capture form, client records, quotes accepted online, job scheduling, invoicing with online card payments and the client hub. 1 user. No setup fee, free setup call. Annual billing R416/month.'],
                ['@type' => 'Offer', 'name' => 'Business', 'price' => '1799', 'priceCurrency' => 'ZAR',
                 'priceSpecification' => $monthly('1799', 'per month, 3 users included; R299 per extra user'),
                 'description' => 'Everything in Core plus 3 users and team management, sales pipeline, expense tracking, stock management, business reports and recurring invoices. R299 per extra user per month. No setup fee, free setup call. Annual billing R1,499/month.'],
            ],
        ],
    ];
    $pricingFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $pricingFaqs),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($pricingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
<script type="application/ld+json">
{!! json_encode($pricingFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp">
    @include('components.business-pricing')

    {{-- logos straight under the plans, as under the homepage hero --}}
    @include('components.trusted')

    @php
        // Compare table, grouped by the same flow the homepage tells: enquiry → quote → job → invoice.
        // true = included, false = not included, string = the plan's specific answer.
        $compare = [
            'Enquiry' => [
                ['Lead capture form for your website', true, true],
                ['Shareable form link and QR code', true, true],
                ['New custom website', 'Via ShiftTech', 'Via ShiftTech'],
                ['WhatsApp connected', true, true],
                ['Client records and history', true, true],
                ['Sales pipeline board', false, true],
                ['Leads and clients', 'Unlimited', 'Unlimited'],
            ],
            'Quote' => [
                ['Quotes from your services list', true, true],
                ['Clients accept quotes online', true, true],
            ],
            'Job' => [
                ['Job scheduling and calendar', true, true],
                ['Team users', 'Just you', '3 included, more per seat'],
            ],
            'Invoice' => [
                ['Invoicing and online card payments', true, true],
                ['Client hub for your clients', true, true],
                ['Recurring invoices', false, true],
                ['Expense tracking with slips', false, true],
                ['Stock management with low-stock alerts', false, true],
                ['Quotes, jobs and invoices', 'Unlimited', 'Unlimited'],
            ],
            'Reports' => [
                ['Business reports', false, true],
            ],
            'Setup and support' => [
                ['Setup fee', 'None', 'None'],
                ['Free setup call', true, true],
                ['Your data brought across', true, true],
                ['Onboarding', 'Standard', 'Priority, with ongoing support'],
            ],
        ];
        $everyPlan = [
            ['A free setup call', 'We get your form live, connect WhatsApp and bring in your client list with you.'],
            ['No setup fee', 'On any plan, monthly or annual.'],
            ['WhatsApp connected', 'You stay reachable on the channel your clients already use.'],
            ['Your data brought across', 'Clients and records imported from spreadsheets, Xero or QuickBooks.'],
            ['Real people to help', 'On your setup call and whenever your team gets stuck, not a help-centre link.'],
            ['No lock-in', 'Monthly plans cancel with 30 days notice. Annual is paid upfront, 2 months free.'],
        ];
    @endphp

    {{-- COMPARE: a real table; the plan header sticks while the rows scroll --}}
    <section class="lp-compare" id="compare" aria-labelledby="compare-heading">
        <div class="lp-wrap">
            <header class="lp-compare__intro">
                <div class="lp-section__label">Compare plans</div>
                <h2 id="compare-heading">From the first enquiry<br><em>to the paid invoice.</em></h2>
            </header>
            <table class="lp-compare__table">
                <caption class="sr-only">Core and Business plans compared, stage by stage</caption>
                <colgroup><col><col><col></colgroup>
                <thead>
                    <tr>
                        <td></td>
                        <th scope="col"><span>Core</span><a href="{{ url('/') }}?plan=core#booking">Get started</a></th>
                        <th scope="col" class="is-pick"><span>Business</span><a href="{{ url('/') }}?plan=business#booking">Get started</a></th>
                    </tr>
                </thead>
                @foreach($compare as $group => $rows)
                <tbody>
                    <tr class="lp-compare__group"><th scope="rowgroup" colspan="3">{{ $group }}</th></tr>
                    @foreach($rows as [$label, $core, $business])
                    <tr>
                        <th scope="row">{{ $label }}</th>
                        @foreach([$core, $business] as $i => $cell)
                        <td class="{{ $i === 1 ? 'is-pick' : '' }}">
                            @if($cell === true)<i class="ph ph-check" aria-hidden="true"></i><span class="sr-only">Included</span>
                            @elseif($cell === false)<span class="lp-compare__no" aria-hidden="true"></span><span class="sr-only">Not included</span>
                            @elseif(is_array($cell))<span data-compare-setup data-annual="{{ $cell['annual'] }}" data-monthly="{{ $cell['monthly'] }}">{{ $cell['annual'] }}</span>
                            @else{{ $cell }}@endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
                @endforeach
            </table>
        </div>
    </section>

    {{-- EVERY PLAN: a numbered list, no icon tiles --}}
    <section class="lp-every" id="included" aria-labelledby="every-heading">
        <div class="lp-wrap lp-every__grid">
            <header>
                <div class="lp-section__label">Every plan</div>
                <h2 id="every-heading">What's always<br><em>included.</em></h2>
            </header>
            <ol class="lp-every__list">
                @foreach($everyPlan as $i => [$title, $line])
                <li>
                    <span class="lp-every__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <strong>{{ $title }}</strong>
                    <p>{{ $line }}</p>
                </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ: heading left (sticky), questions right, like "Let's talk" --}}
    <section class="lp-pfaq" id="pricing-faq" aria-labelledby="pfaq-heading">
        <div class="lp-wrap lp-pfaq__grid">
            <header class="lp-pfaq__intro">
                <div class="lp-section__label">Questions</div>
                <h2 id="pfaq-heading">Pricing questions,<br><em>answered.</em></h2>
                <p>Something else? <a href="{{ url('/') }}#booking">Ask us directly</a>.</p>
            </header>
            <div class="lp-pfaq__list">
                @foreach($pricingFaqs as $i => $faq)
                <div class="lp-faq-item">
                    <button class="lp-faq-btn" aria-expanded="false" aria-controls="pfaq-{{ $i }}">
                        <span>{{ $faq['q'] }}</span>
                        <span class="lp-faq-icon" aria-hidden="true"><i class="ph ph-plus"></i></span>
                    </button>
                    <div class="lp-faq-body" id="pfaq-{{ $i }}">
                        <div class="lp-faq-body-inner">{{ $faq['a'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection


@push('body-scripts')
<script>
// Pricing FAQ: one answer open at a time. (This handler used to live only on the
// homepage, so these questions never opened here.)
(function () {
    document.querySelectorAll('#pricing-faq .lp-faq-btn').forEach(function (faqBtn) {
        faqBtn.addEventListener('click', function () {
            var item = faqBtn.closest('.lp-faq-item');
            var isOpen = item.classList.contains('open');
            document.querySelectorAll('#pricing-faq .lp-faq-item.open').forEach(function (openItem) {
                openItem.classList.remove('open');
                openItem.querySelector('.lp-faq-btn').setAttribute('aria-expanded', 'false');
            });
            if (!isOpen) {
                item.classList.add('open');
                faqBtn.setAttribute('aria-expanded', 'true');
            }
        });
    });
})();
</script>
@endpush
