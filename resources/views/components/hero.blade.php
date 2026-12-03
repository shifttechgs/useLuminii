@php
    // Business hero copy, then a tabbed product stage (GrowthBook-style): centred copy, a pill tab
    // switcher and a product window cropped by the bottom of a navy stage.
    $h = [
        'eyebrow' => null,   // e.g. 'The operating system for service businesses'; null hides it
        'line1'   => 'Stop losing jobs and money',
        'pre'     => 'between ',
        'accent'  => 'enquiry and invoice',
        'sub'     => 'Keep every lead, quote, job and invoice connected. Know what needs attention, follow up on opportunities and stay in control from first contact to final payment.',
        'primary' => ['Get started', url('/') . '#booking'],
        'ghost'   => ['See pricing', route('pricing')],
        // Risk reducers under the buttons: only promises we can keep
        'trust'   => ['Live within days', 'Guided setup and team handover', 'No credit card needed'],
        // Tabs reuse the Platform section's screens (components.partials.platform-screen)
        'tabs'    => [
            'enquiries' => ['title' => 'Enquiries', 'icon' => 'ph-chat-circle-text'],
            'quotes'    => ['title' => 'Quotes',    'icon' => 'ph-file-text'],
            'jobs'      => ['title' => 'Jobs',      'icon' => 'ph-calendar-check'],
            'payments'  => ['title' => 'Payments',  'icon' => 'ph-receipt'],
            'reports'   => ['title' => 'Business reports', 'icon' => 'ph-chart-line-up'],
        ],
    ];
@endphp
<!-- HERO / BUSINESS: centred copy, then a tabbed product stage -->
<section class="lp-fh" id="top" aria-labelledby="hero-heading">
    <div class="lp-wrap lp-fh__wrap">
        <div class="lp-fh__copy">
            @if($h['eyebrow'])
            <div class="lp-fh__eyebrow">{{ $h['eyebrow'] }}</div>
            @endif

            <h1 class="lp-fh__h1" id="hero-heading">
                <span class="lp-fh__h1-line">{{ $h['line1'] }}</span>
                <span class="lp-fh__h1-line">{{ $h['pre'] }}<span class="lp-fh__accent">{{ $h['accent'] }}</span></span>
            </h1>

            <p class="lp-fh__sub">{{ $h['sub'] }}</p>

            <div class="lp-fh__ctas">
                <a href="{{ $h['primary'][1] }}" class="lp-fh__btn lp-fh__btn--solid">{{ $h['primary'][0] }}</a>
                @if($h['ghost'])<a href="{{ $h['ghost'][1] }}" class="lp-fh__btn lp-fh__btn--ghost">{{ $h['ghost'][0] }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a>@endif
            </div>
            <p class="lp-fh__trust">{{ implode(' · ', $h['trust']) }}</p>
        </div>

        {{-- Product stage: pill tabs over a product window that runs off the bottom edge. --}}
        <div class="lp-fh__stage" data-fh-tabs>
            <div class="lp-fh__tabs" role="tablist" aria-label="Product preview">
                @foreach($h['tabs'] as $key => $tab)
                <button type="button" role="tab" class="lp-fh__tab{{ $loop->first ? ' is-active' : '' }}"
                        id="fh-tab-{{ $key }}" aria-controls="fh-panel-{{ $key }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}">
                    <i class="ph {{ $tab['icon'] }}" aria-hidden="true"></i><span>{{ $tab['title'] }}</span>
                </button>
                @endforeach
            </div>

            <figure class="lp-pf-window lp-fh__window">
                <div class="lp-pf-window__bar">
                    <span class="lp-pf-wordmark">use<strong>Luminii</strong></span>
                    <span>Workspace / <b data-fh-crumb>{{ reset($h['tabs'])['title'] }}</b></span>
                    <span class="lp-pf-avatar">TN</span>
                </div>
                {{-- Same app frame as the Built different section: sidebar + screen. The sidebar mirrors
                     the pill tabs (mouse only; the pill tabs are the accessible control). --}}
                <div class="lp-pf-window__body lp-fh__body">
                    <nav class="lp-pf-nav lp-fh__nav" aria-hidden="true">
                        @foreach($h['tabs'] as $key => $tab)
                        <button type="button" tabindex="-1" class="lp-pf-nav__item{{ $loop->first ? ' is-active' : '' }}" data-fh-nav="{{ $key }}">
                            <i class="ph {{ $tab['icon'] }}"></i><span>{{ $tab['title'] }}</span>
                        </button>
                        @endforeach
                    </nav>
                    <div class="lp-pf-screens lp-fh__screens">
                        @foreach($h['tabs'] as $key => $tab)
                        <div class="lp-pf-screen lp-fh__screen{{ $loop->first ? ' is-active' : '' }}" role="tabpanel"
                             id="fh-panel-{{ $key }}" aria-labelledby="fh-tab-{{ $key }}" @unless($loop->first) hidden @endunless>
                            @include('components.partials.platform-screen', ['key' => $key, 'view' => $tab])
                        </div>
                        @endforeach
                    </div>
                </div>
            </figure>
            <p class="lp-fh__caption">Illustrative preview · sample business and client data</p>
        </div>
    </div>
</section>

@push('body-scripts')
<script>
// Hero tabs: click or arrow keys switch the product screen (all screens are server-rendered; the first shows without JS).
(function () {
    var root = document.querySelector('[data-fh-tabs]');
    if (!root) return;
    var tabs = [].slice.call(root.querySelectorAll('[role="tab"]'));
    var crumb = root.querySelector('[data-fh-crumb]');
    var navs = [].slice.call(root.querySelectorAll('[data-fh-nav]'));
    function select(tab, focus) {
        var key = tab.id.replace('fh-tab-', '');
        navs.forEach(function (n) { n.classList.toggle('is-active', n.getAttribute('data-fh-nav') === key); });
        tabs.forEach(function (t) {
            var on = t === tab, panel = document.getElementById(t.getAttribute('aria-controls'));
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            panel.hidden = !on;
            panel.classList.toggle('is-active', on);
        });
        if (crumb) crumb.textContent = tab.textContent.trim();
        if (focus) tab.focus();
    }
    navs.forEach(function (n) {
        n.addEventListener('click', function () { select(document.getElementById('fh-tab-' + n.getAttribute('data-fh-nav'))); });
    });
    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { select(t); });
        t.addEventListener('keydown', function (e) {
            var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : null;
            if (n === null) return;
            e.preventDefault();
            select(tabs[(n + tabs.length) % tabs.length], true);
        });
    });
})();
</script>
@endpush
