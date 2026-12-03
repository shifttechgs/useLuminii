@php
    // Two plans. Core (R499, set by the owner) is the full job flow for one
    // person; Business adds the team (3 users), pipeline, expenses, reports and recurring invoices.
    // Annual = 10 months paid upfront (2 months free), shown as the monthly equivalent.
    // The page opens on annual. No setup fee on any plan: every plan includes a free
    // setup call after sign-up. Plans include an embeddable lead form, not a website;
    // custom websites are a ShiftTech project.
    $businessPlans = [
        [
            'key' => 'core', 'name' => 'Core', 'for' => 'The essentials, for one person',
            'description' => 'For solo operators who want to win the work, do the job and get paid, all from one place.',
            'monthly' => 499, 'annual' => 416, 'yearly' => 4990,
            'included' => 1, 'extra_m' => 0, 'extra_a' => 0, 'extra_y' => 0,
            'unit_monthly' => '/ month, 1 user', 'unit_annual' => '/ month, 1 user, billed R4,990 yearly',
            'extra_monthly' => null, 'extra_annual' => null,
            'monthly_setup' => 'No setup fee. Free setup call included.', 'annual_setup' => 'No setup fee. Free setup call included.',
            'recommended' => false,
            'features_label' => "What's included",
            'features' => ['Lead capture form, link and QR code', 'Client records and history', 'Quotes your clients accept online', 'Job scheduling and calendar', 'Invoicing and online card payments', 'Client hub for your clients', 'WhatsApp connected'],
        ],
        [
            'key' => 'business', 'name' => 'Business', 'for' => 'The full operating flow',
            'description' => 'For teams connecting their clients, quotes, jobs and finances in one workspace.',
            'monthly' => 1799, 'annual' => 1499, 'yearly' => 17990,
            'included' => 3, 'extra_m' => 299, 'extra_a' => 249, 'extra_y' => 2990,
            'unit_monthly' => '/ month, 3 users included', 'unit_annual' => '/ month, 3 users, billed R17,990 yearly',
            'extra_monthly' => '+ R299 per extra user / month', 'extra_annual' => '+ R249 per extra user / month',
            'monthly_setup' => 'No setup fee. Free setup call included.', 'annual_setup' => 'No setup fee. Free setup call included.',
            'recommended' => true,
            // lists only what Business adds, so the upgrade reads at a glance
            'features_label' => 'Core, plus:',
            'features' => ['3 users and team management', 'Sales pipeline board', 'Expense tracking with slips', 'Stock management', 'Business reports and CSV exports', 'Recurring invoices', 'Priority onboarding and support'],
        ],
    ];
    $rand = fn (int $n) => number_format($n);
@endphp

<section class="lp-rates" id="pricing" aria-labelledby="rates-heading" data-business-pricing>
    <div class="lp-wrap">
        <header class="lp-rates__intro">
            <div class="lp-section__label">Pricing</div>
            <h1 id="rates-heading">A plan for the way<br><em>your business runs.</em></h1>
            <p class="lp-rates__lede">Two plans, priced in rand. No setup fees, and no add-on fee for WhatsApp.</p>

            <div class="lp-rates__billing-block">
                {{-- sliding switch, the same control as the Business / Personal switch in the header --}}
                <div class="lp-rates__billing" role="group" aria-label="Billing period" data-active="annual">
                    <span class="lp-rates__thumb" aria-hidden="true"></span>
                    <button type="button" aria-pressed="true" data-rate-billing="annual">Annual</button>
                    <button type="button" aria-pressed="false" data-rate-billing="monthly">Monthly</button>
                </div>
                {{-- team size: points to the right plan and shows the real total for that team --}}
                <div class="lp-rates__team">
                    <span id="team-size-label">Team size</span>
                    <div class="lp-rates__stepper" role="group" aria-labelledby="team-size-label">
                        <button type="button" data-team-step="-1" aria-label="Fewer people" disabled><i class="ph ph-minus" aria-hidden="true"></i></button>
                        <output data-team-count aria-live="polite">Just me</output>
                        <button type="button" data-team-step="1" aria-label="More people"><i class="ph ph-plus" aria-hidden="true"></i></button>
                    </div>
                </div>
                <p class="lp-rates__billing-note" data-rate-note aria-live="polite"
                   data-annual=""
                   data-monthly="Monthly billing, cancel with 30 days notice. Switch to annual for 2 months free.">Annual saves <strong>R998</strong> a year on Core. That's 2 months free.</p>
            </div>
        </header>

        <div class="lp-rates__plans">
            @foreach($businessPlans as $plan)
                <article class="lp-rates__plan lp-rates__plan--{{ $plan['key'] }}{{ $plan['key'] === 'core' ? ' is-recommended' : '' }}" aria-labelledby="plan-{{ $plan['key'] }}"
                    data-plan="{{ $plan['key'] }}" data-monthly="{{ $plan['monthly'] }}" data-annual="{{ $plan['annual'] }}" data-yearly="{{ $plan['yearly'] }}"
                    data-included="{{ $plan['included'] }}" data-extra-m="{{ $plan['extra_m'] }}" data-extra-a="{{ $plan['extra_a'] }}" data-extra-y="{{ $plan['extra_y'] }}">
                    <div class="lp-rates__plan-intro">
                        <span class="lp-rates__eyebrow">{{ $plan['for'] }}<span class="lp-rates__badge">Recommended</span></span>
                        <h2 id="plan-{{ $plan['key'] }}">{{ $plan['name'] }}</h2>
                        <p class="lp-rates__description">{{ $plan['description'] }}</p>
                    </div>
                    <div class="lp-rates__price-block">
                        <p class="lp-rates__was" data-rate-was><span class="sr-only">Monthly billing price: </span><s>R{{ $rand($plan['monthly']) }}</s></p>
                        <div class="lp-rates__price"><span>R</span><strong data-rate-num>{{ $rand($plan['annual']) }}</strong></div>
                        <p class="lp-rates__unit" data-rate-unit>{{ $plan['unit_annual'] }}</p>
                        @if($plan['extra_monthly'])
                            <p class="lp-rates__extra" data-rate-extra>{{ $plan['extra_annual'] }}</p>
                        @endif
                        @if($plan['key'] === 'core')
                            <p class="lp-rates__solo" data-rate-solo hidden></p>
                        @endif
                        <p class="lp-rates__setup" data-rate-swap data-monthly="{{ $plan['monthly_setup'] }}" data-annual="{{ $plan['annual_setup'] }}">{{ $plan['annual_setup'] }}</p>
                    </div>
                    <div class="lp-rates__features">
                        <span class="lp-rates__features-label">{{ $plan['features_label'] }}</span>
                        <ul>
                            @foreach($plan['features'] as $feature)
                                <li><i class="ph ph-check" aria-hidden="true"></i>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ url('/') }}?plan={{ $plan['key'] }}#booking" class="lp-rates__link" aria-label="Get started with {{ $plan['name'] }}">Get started<i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>
                </article>
            @endforeach
        </div>

        {{-- Plans include a lead form, not a website; new websites are a ShiftTech project --}}
        <p class="lp-rates__custom">Need a new website or a revamp? <a href="https://shifttechgs.com" target="_blank" rel="noopener">ShiftTech, our design studio<i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>, builds and redesigns sites, quoted per project. Your useLuminii form plugs straight in.</p>

        {{-- One closing line instead of two: larger operations and the undecided go to the same conversation --}}
        <div class="lp-rates__scale">
            <p><strong>Need custom workflows?</strong> Multiple teams or locations, custom integrations, a dedicated account manager and 4-hour SLA support: we scope it with you on a call.</p>
            <a href="{{ url('/') }}?plan=scale#booking">Talk to us <i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

@push('body-scripts')
<script>
(function () {
    var section = document.querySelector('[data-business-pricing]');
    if (!section) return;
    var group = section.querySelector('.lp-rates__billing');
    var buttons = section.querySelectorAll('[data-rate-billing]');
    var note = section.querySelector('[data-rate-note]');
    var still = window.matchMedia('(prefers-reduced-motion: reduce)');
    var fmt = function (n) { return String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, ','); };

    // Prices roll to the new figure, like a till. Instant when motion is reduced.
    function roll(el, to) {
        var from = Number(el.textContent.replace(/,/g, ''));
        if (still.matches || from === to) { el.textContent = fmt(to); return; }
        var start = null, dur = 520;
        function step(t) {
            if (start === null) start = t;
            var p = Math.min((t - start) / dur, 1), e = 1 - Math.pow(1 - p, 3);
            el.textContent = fmt(from + (to - from) * e);
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    var plans = section.querySelectorAll('[data-plan]');
    var countEl = section.querySelector('[data-team-count]');
    var minus = section.querySelector('[data-team-step="-1"]');
    var plus = section.querySelector('[data-team-step="1"]');
    var MAX = 25;
    var state = { period: 'annual', team: 1 };
    var num = function (el, k) { return Number(el.getAttribute('data-' + k)); };

    function render() {
        var period = state.period, team = state.team, annual = period === 'annual';
        group.setAttribute('data-active', period);
        section.setAttribute('data-period', period);
        buttons.forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-rate-billing') === period)); });
        section.querySelectorAll('[data-rate-swap]').forEach(function (el) { el.textContent = el.getAttribute('data-' + period); });
        document.querySelectorAll('[data-compare-setup]').forEach(function (el) { el.textContent = el.getAttribute('data-' + period); });

        countEl.textContent = team === 1 ? 'Just me' : (team >= MAX ? MAX + '+ people' : team + ' people');
        minus.disabled = team <= 1;
        plus.disabled = team >= MAX;

        var saving = 0;
        plans.forEach(function (card) {
            var core = card.getAttribute('data-plan') === 'core';
            var included = num(card, 'included');
            var users = core ? 1 : Math.max(team, included);
            var extra = core ? 0 : users - included;
            var monthly = num(card, 'monthly') + extra * num(card, 'extra-m');
            var perMonthAnnual = num(card, 'annual') + extra * num(card, 'extra-a');
            var yearly = num(card, 'yearly') + extra * num(card, 'extra-y');
            var price = annual ? perMonthAnnual : monthly;

            roll(card.querySelector('[data-rate-num]'), price);
            card.querySelector('[data-rate-was] s').textContent = 'R' + fmt(monthly);
            var who = users + (users === 1 ? ' user' : ' users');
            card.querySelector('[data-rate-unit]').textContent = annual ? '/ month, ' + who + ', billed R' + fmt(yearly) + ' yearly' : '/ month, ' + who;
            var extraEl = card.querySelector('[data-rate-extra]');
            if (extraEl) {
                extraEl.textContent = extra > 0
                    ? 'R' + fmt(num(card, 'monthly')) + ' for ' + included + ' users + ' + extra + ' extra at R' + fmt(num(card, annual ? 'extra-a' : 'extra-m')) + (annual ? ' / month' : '')
                    : '+ R' + fmt(num(card, annual ? 'extra-a' : 'extra-m')) + ' per extra user / month';
                if (extra > 0 && annual) extraEl.textContent = 'R' + fmt(num(card, 'annual')) + ' for ' + included + ' users + ' + extra + ' extra at R' + fmt(num(card, 'extra-a'));
            }
            var solo = card.querySelector('[data-rate-solo]');
            if (solo) {
                solo.hidden = team === 1;
                solo.textContent = 'Core is for one person. A team of ' + team + ' needs Business.';
            }
            card.classList.toggle('is-recommended', core ? team === 1 : team > 1);
            card.classList.toggle('is-muted', core && team > 1);
            if (core === (team === 1)) saving = monthly * 12 - yearly;
        });

        note.innerHTML = annual
            ? 'Annual saves <strong>R' + fmt(saving) + '</strong> a year on ' + (team === 1 ? 'Core' : 'Business for ' + team + ' people') + '. That\'s 2 months free.'
            : note.getAttribute('data-monthly');
    }

    buttons.forEach(function (b) { b.addEventListener('click', function () { state.period = b.getAttribute('data-rate-billing'); render(); }); });
    [minus, plus].forEach(function (b) {
        b.addEventListener('click', function () {
            state.team = Math.min(MAX, Math.max(1, state.team + Number(b.getAttribute('data-team-step'))));
            render();
        });
    });
})();
</script>
@endpush
