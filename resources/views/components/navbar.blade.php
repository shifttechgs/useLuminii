@php
    $aud = $audience ?? 'business';
    $isPersonal = $aud === 'personal';
    $home = $isPersonal ? route('personal') : url('/');
    $ctaLabel = $isPersonal ? 'Create a quote' : 'Get started';
    $ctaHref = $isPersonal ? route('crm.quotes.create') : url('/') . '#booking';

    // Platform menu: the four stages of the flow [title, description, link]
    $platformTiles = $isPersonal ? [
        ['Get found', 'A website, Google reviews and WhatsApp that bring work to you.', url('/') . '#features'],
        ['Win the job', 'Reply first on WhatsApp and send a quote in two minutes.', url('/') . '#features'],
        ['Get paid', 'Invoice in one tap, online payments and polite auto-reminders.', url('/') . '#features'],
        ['Stay sorted', 'Expenses and SARS-ready reports, handled as you go.', url('/') . '#features'],
    ] : [
        ['Get noticed', 'A lead form, shareable link and QR code that catch every enquiry.', route('features')],
        ['Win jobs', 'A CRM and quotes that land before competitors reply.', route('features')],
        ['Work smarter', 'Scheduling, team management and client updates in one flow.', route('features')],
        ['Boost profits', 'Invoicing, expense tracking and SARS-ready compliance.', route('features')],
    ];
    // Product menu (business): features grouped by what they help you do, each linking to
    // its section on the features page. Only what the product does today.
    $ft = route('features');
    $productGroups = [
        ['Win the work', [
            ['ph-chat-circle-text', 'Lead management', 'Every lead on one list, with a next step', $ft . '#enquiries'],
            ['ph-kanban', 'Sales pipeline', 'Drag leads from new to converted', $ft . '#extras'],
            ['ph-file-text', 'Quoting', 'Built from your prices, accepted online', $ft . '#quotes'],
        ]],
        ['Run the jobs', [
            ['ph-calendar-check', 'Job scheduling', 'Book the work, see the week', $ft . '#jobs'],
            ['ph-address-book', 'Client management', 'History and notes on every client', $ft . '#clients'],
            ['ph-users-three', 'Team management', 'Add your people, assign the work', $ft . '#extras'],
            ['ph-package', 'Stock management', 'Parts come off stock as jobs finish', $ft . '#stock'],
        ]],
        ['Get paid', [
            ['ph-receipt', 'Invoicing', 'Straight from the job, in a click', $ft . '#invoices'],
            ['ph-credit-card', 'Online payments', 'Clients pay by card', $ft . '#invoices'],
            ['ph-wallet', 'Expense tracking', 'Logged with the slip', $ft . '#expenses'],
        ]],
        ['Stay on top', [
            ['ph-chart-line-up', 'Reporting', 'What came in, what went out', $ft . '#reports'],
            ['ph-bell', 'Notifications', 'Payments and accepted quotes, as they happen', $ft . '#extras'],
            ['ph-device-mobile', 'Client hub', 'Clients accept and pay from their phone', $ft . '#client-hub'],
        ]],
    ];
    // Resources menu (business): things to learn from and try, all live on the site today
    $resourceGroups = [
        ['Learn', [
            ['ph-play-circle', 'Live demo', 'Run a job from enquiry to paid', route('solutions.business-operating-system') . '#demo'],
            ['ph-path', 'How setup works', 'From sign-up to your first quote', url('/') . '#process'],
            ['ph-article', 'Articles', 'Guides on quoting, follow-up and getting paid', route('articles.index')],
            ['ph-book-open-text', 'Case studies', 'Stories from businesses using useLuminii', route('case-studies')],
        ]],
        ['Free tools', [
            ['ph-file-plus', 'Quote & invoice maker', 'Make a quote or invoice free, no sign-up', route('personal')],
        ]],
        ['Help', [
            ['ph-question', 'FAQ', 'Straight answers on pricing and setup', url('/') . '#faq'],
            ['ph-shield-check', 'Security & privacy', 'How we look after your data', route('security')],
            ['ph-lifebuoy', 'Support', 'Call, WhatsApp or email the team', route('contact.page')],
        ]],
        ['Company', [
            ['ph-info', 'About us', 'Why we built useLuminii', route('about')],
            ['ph-envelope-simple', 'Contact', 'Questions, partnerships or a call', route('contact.page')],
            ['ph-globe', 'Websites by ShiftTech', 'New sites and revamps, by our studio', 'https://shifttechgs.com'],
        ]],
    ];
    $platformSide = [
        ['Lead capture', 'Every enquiry lands in your CRM.', url('/') . '#features'],
        ['WhatsApp leads', 'Capture and quote in the chat.', url('/') . '#features'],
        ['Client Hub', 'Clients approve quotes and pay online.', url('/') . '#features'],
    ];

    // Industries we serve: each has a page (App\Support\Industries), linked from the Solutions menu and the footer
    $industries = \App\Support\Industries::all();

    $menus = [
        'platform' => $isPersonal ? 'Platform' : 'Product',
        'solutions' => 'Solutions',
        'industries' => 'Industries',
        'resources' => 'Resources',
        'company' => 'Company',
    ];
    if ($isPersonal) unset($menus['industries'], $menus['resources']);
    else unset($menus['solutions'], $menus['company']);   // business: who it's for lives in Industries, company links in Resources
@endphp
<header class="lp-hdr{{ request()->routeIs('home', 'personal', 'pricing', 'features', 'about', 'industries.show', 'articles.index', 'articles.show', 'contact.page', 'case-studies', 'security', 'privacy-policy', 'terms', 'solutions.business-operating-system') ? ' lp-hdr--light' : '' }}{{ $isPersonal ? ' lp-hdr--switch-only' : '' }}" id="lp-nav" data-audience="{{ $aud }}">
    {{-- Audience switch, Stitch-style: small pill above the bar, hides on scroll --}}
    <div class="lp-hdr__aud-row">
        @if($isPersonal)
            <a href="{{ route('personal') }}" class="lp-hdr__mini-logo" aria-label="useLuminii Personal home">
                <img src="{{ asset('assets/images/logo/useluminii_logos/useluminii_dark.png') }}" alt="useLuminii" width="385" height="109">
            </a>
        @endif
        <div class="lp-aud" data-active="{{ $aud }}" aria-label="Choose who useLuminii is for">
            <span class="lp-aud__thumb" aria-hidden="true"></span>
            <a href="{{ url('/') }}" class="lp-aud__opt{{ $isPersonal ? '' : ' is-active' }}" data-aud="business" @unless($isPersonal) aria-current="page" @endunless>Business</a>
            <a href="{{ route('personal') }}" class="lp-aud__opt{{ $isPersonal ? ' is-active' : '' }}" data-aud="personal" @if($isPersonal) aria-current="page" @endif>Personal</a>
        </div>
    </div>

    {{-- Personal is a single-purpose tool page: only the Business | Personal switch, no menu bar --}}
    @unless($isPersonal)
    <div class="lp-hdr__shell">
        <div class="lp-hdr__bar" id="lp-hdr-bar">
            <div class="lp-hdr__row">
                <a href="{{ $home }}" class="lp-hdr__logo" aria-label="useLuminii home">
                    <img src="{{ asset('assets/images/logo/useluminii_logos/useluminii_dark.png') }}" alt="useLuminii" width="385" height="109" class="lp-hdr__logo-img lp-hdr__logo-img--dark">
                    <img src="{{ asset('assets/images/logo/useluminii_logos/useluminii_light.png') }}" alt="" aria-hidden="true" width="385" height="109" class="lp-hdr__logo-img lp-hdr__logo-img--light">
                </a>

                <nav class="lp-hdr__links" aria-label="Main">
                    @foreach($menus as $key => $label)
                        <button type="button" class="lp-hdr__link lp-hdr__trigger" data-menu="{{ $key }}" aria-expanded="false" aria-controls="lp-menu-{{ $key }}">
                            {{ $label }}
                            <svg class="lp-hdr__chev" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    @endforeach
                    @unless($isPersonal)<a href="{{ route('pricing') }}" class="lp-hdr__link">Pricing</a>@endunless
                </nav>

                <div class="lp-hdr__actions">
                    <a href="{{ route('crm.login') }}" class="lp-hdr__login">Sign in</a>
                    @unless($isPersonal)<a href="{{ $ctaHref }}" class="lp-hdr__cta" id="lp-nav-cta">{{ $ctaLabel }}</a>@endunless
                    <button type="button" class="lp-hdr__burger" id="lp-menu-btn" aria-label="Open menu" aria-expanded="false" aria-controls="lp-menu-mobile">
                        <span></span><span></span>
                    </button>
                </div>
            </div>

            {{-- Mega menu panel: the bar itself grows to reveal it --}}
            <div class="lp-hdr__panel" id="lp-hdr-panel">
                <div class="lp-hdr__panel-clip">
                    <div class="lp-hdr__panel-inner">

                        {{-- PRODUCT (business): four groups of features with icons, and a strip of links --}}
                        @unless($isPersonal)
                        <div class="lp-menu lp-menu--product" id="lp-menu-platform" data-menu-panel="platform" hidden>
                            <div class="lp-px">
                                @foreach($productGroups as [$group, $items])
                                <div class="lp-px__col">
                                    <p class="lp-px__label">{{ $group }}</p>
                                    <ul>
                                        @foreach($items as [$icon, $title, $desc, $href])
                                        <li><a href="{{ $href }}" class="lp-px__item">
                                            <i class="ph {{ $icon }}" aria-hidden="true"></i>
                                            <span><span class="lp-px__title">{{ $title }}</span><span class="lp-px__desc">{{ $desc }}</span></span>
                                        </a></li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endforeach
                            </div>
                            <div class="lp-px__foot">
                                <a href="{{ route('features') }}">See all features <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ route('solutions.business-operating-system') }}">How it all fits together <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ route('solutions.business-operating-system') }}#demo">Try the live demo <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ route('pricing') }}">Pricing <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                        @else
                        {{-- PLATFORM (personal): numbered index of the four stages, what is included, and one quiet panel --}}
                        <div class="lp-menu lp-menu--platform" id="lp-menu-platform" data-menu-panel="platform" hidden>
                            <ol class="lp-mx">
                                @foreach($platformTiles as $i => [$title, $desc, $href])
                                    <li><a href="{{ $href }}" class="lp-mx__row">
                                        <span class="lp-mx__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="lp-mx__text"><span class="lp-mx__title">{{ $title }}</span><span class="lp-mx__desc">{{ $desc }}</span></span>
                                        <i class="ph ph-arrow-right lp-mx__go" aria-hidden="true"></i>
                                    </a></li>
                                @endforeach
                            </ol>
                            <div class="lp-mx-side">
                                <p class="lp-mx-side__label">Included</p>
                                <ul>
                                    @foreach($platformSide as [$title, $desc, $href])
                                        <li><a href="{{ $href }}"><span>{{ $title }}</span><small>{{ $desc }}</small></a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <a href="{{ url('/') }}#workflow" class="lp-mx-panel">
                                <span class="lp-mx-panel__title">One record, start to finish</span>
                                <span class="lp-mx-panel__desc">{{ $isPersonal ? 'From first enquiry to money in the bank, live in 48 hours.' : 'Every enquiry, quote, job and invoice in one connected flow.' }}</span>
                                <span class="lp-mx-panel__link">See how it works <i class="ph ph-arrow-right" aria-hidden="true"></i></span>
                            </a>
                        </div>
                        @endunless

                        @if($isPersonal)
                        {{-- SOLUTIONS (personal only): two flat panels --}}
                        <div class="lp-menu lp-menu--solutions" id="lp-menu-solutions" data-menu-panel="solutions" hidden>
                            <a href="{{ route('solutions.business-operating-system') }}" class="lp-mx-sol">
                                <span class="lp-mx-sol__kicker">Business</span>
                                <span class="lp-mx-sol__title">Service businesses</span>
                                <span class="lp-mx-sol__desc">For growing teams that want leads, quotes, jobs, invoices and reports connected in one operating system.</span>
                                <span class="lp-mx-sol__meta">From R1,799 / month, 3 users included <i class="ph ph-arrow-right" aria-hidden="true"></i></span>
                            </a>
                            <a href="{{ route('personal') }}" class="lp-mx-sol">
                                <span class="lp-mx-sol__kicker">Personal</span>
                                <span class="lp-mx-sol__title">Solo operators</span>
                                <span class="lp-mx-sol__desc">For freelancers and sole traders who want to get found, quote fast and get paid on time, from their phone.</span>
                                <span class="lp-mx-sol__meta">Free to start, no sign-up <i class="ph ph-arrow-right" aria-hidden="true"></i></span>
                            </a>
                            <div class="lp-mx-side">
                                <p class="lp-mx-side__label">See it working</p>
                                <ul class="lp-mx-industries">
                                    <li><a href="{{ route('solutions.business-operating-system') }}#demo">Try the live demo</a></li>
                                    <li><a href="{{ route('features') }}">All features</a></li>
                                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                                </ul>
                                <a href="{{ route('case-studies') }}" class="lp-mx-side__more">Read case studies <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </div>

                        @endif

                        {{-- INDUSTRIES (business): every industry page, with an icon and who it covers --}}
                        @unless($isPersonal)
                        <div class="lp-menu lp-menu--product" id="lp-menu-industries" data-menu-panel="industries" hidden>
                            <ul class="lp-px lp-px--industries">
                                @foreach($industries as $indSlug => $ind)
                                <li><a href="{{ route('industries.show', $indSlug) }}" class="lp-px__item">
                                    <i class="ph {{ $ind['icon'] }}" aria-hidden="true"></i>
                                    <span><span class="lp-px__title">{{ $ind['name'] }}</span><span class="lp-px__desc">{{ $ind['short'] }}</span></span>
                                </a></li>
                                @endforeach
                            </ul>
                            <div class="lp-px__foot">
                                <a href="{{ route('solutions.business-operating-system') }}">All service businesses <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                                <span class="lp-px__note">Don't see your industry? If you quote, book and bill your work, useLuminii fits.</span>
                                <a href="{{ route('contact.page') }}">Talk to us <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                        @endunless

                        {{-- RESOURCES (business): learn, free tools, help --}}
                        @unless($isPersonal)
                        <div class="lp-menu lp-menu--product" id="lp-menu-resources" data-menu-panel="resources" hidden>
                            <div class="lp-px lp-px--resources">
                                @foreach($resourceGroups as [$group, $items])
                                <div class="lp-px__col">
                                    <p class="lp-px__label">{{ $group }}</p>
                                    <ul>
                                        @foreach($items as [$icon, $title, $desc, $href])
                                        <li><a href="{{ $href }}" class="lp-px__item"@if(str_starts_with($href, 'https://shifttechgs')) target="_blank" rel="noopener"@endif>
                                            <i class="ph {{ $icon }}" aria-hidden="true"></i>
                                            <span><span class="lp-px__title">{{ $title }}</span><span class="lp-px__desc">{{ $desc }}</span></span>
                                        </a></li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endunless

                        @if($isPersonal)
                        {{-- COMPANY (personal only): numbered index and the talk-to-a-person panel --}}
                        <div class="lp-menu lp-menu--company" id="lp-menu-company" data-menu-panel="company" hidden>
                            <ol class="lp-mx">
                                @foreach([
                                    ['About', 'Why we built an operating system for service businesses.', route('about')],
                                    ...($isPersonal ? [
                                        ['Case studies', 'Stories from businesses using useLuminii.', route('case-studies')],
                                        ['Security', 'How we protect your business and client data.', route('security')],
                                    ] : []),
                                    ['Contact', 'Questions, partnerships or support.', route('contact.page')],
                                ] as $i => [$title, $desc, $href])
                                    <li><a href="{{ $href }}" class="lp-mx__row">
                                        <span class="lp-mx__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="lp-mx__text"><span class="lp-mx__title">{{ $title }}</span><span class="lp-mx__desc">{{ $desc }}</span></span>
                                        <i class="ph ph-arrow-right lp-mx__go" aria-hidden="true"></i>
                                    </a></li>
                                @endforeach
                                {{-- websites are a ShiftTech project, so this row leaves the site --}}
                                <li><a href="https://shifttechgs.com" target="_blank" rel="noopener" class="lp-mx__row">
                                    <span class="lp-mx__num">{{ $isPersonal ? '05' : '03' }}</span>
                                    <span class="lp-mx__text"><span class="lp-mx__title">Websites by ShiftTech</span><span class="lp-mx__desc">New sites and revamps, built by our design studio.</span></span>
                                    <i class="ph ph-arrow-up-right lp-mx__go" aria-hidden="true"></i>
                                </a></li>
                            </ol>
                            <div class="lp-talk">
                                <span class="lp-talk__title">Talk to a person</span>
                                <span class="lp-talk__desc">Real people, not a bot. Usually replies in minutes.</span>
                                <a href="https://wa.me/27814303023" target="_blank" rel="noopener" class="lp-talk__row"><i class="ph ph-whatsapp-logo" aria-hidden="true"></i> WhatsApp us</a>
                                <a href="tel:+27814303023" class="lp-talk__row"><i class="ph ph-phone" aria-hidden="true"></i> +27 81 430 3023</a>
                            </div>
                        </div>

                        @endif

                        {{-- MOBILE (all menus in one accordion) --}}
                        <div class="lp-menu lp-menu--mobile" id="lp-menu-mobile" data-menu-panel="mobile" hidden>
                            <details class="lp-macc">
                                <summary>{{ $isPersonal ? 'Platform' : 'Product' }} <i class="ph ph-caret-down" aria-hidden="true"></i></summary>
                                @if($isPersonal)
                                @foreach($platformTiles as [$title, $desc, $href])
                                    <a href="{{ $href }}" class="lp-macc__link">{{ $title }}</a>
                                @endforeach
                                @else
                                @foreach($productGroups as [$group, $items])
                                    <p class="lp-macc__note">{{ $group }}</p>
                                    @foreach($items as [$icon, $title, $desc, $href])<a href="{{ $href }}" class="lp-macc__link lp-macc__link--sub"><i class="ph {{ $icon }}" aria-hidden="true"></i> {{ $title }}</a>@endforeach
                                @endforeach
                                <a href="{{ route('features') }}" class="lp-macc__link">See all features</a>
                                @endif
                            </details>
                            @if($isPersonal)
                            <details class="lp-macc">
                                <summary>Solutions <i class="ph ph-caret-down" aria-hidden="true"></i></summary>
                                <a href="{{ route('solutions.business-operating-system') }}" class="lp-macc__link">Service businesses</a>
                                <a href="{{ route('personal') }}" class="lp-macc__link">Solo operators</a>
                                <a href="{{ route('case-studies') }}" class="lp-macc__link">Case studies</a>
                            </details>
                            @endif
                            @unless($isPersonal)
                            <details class="lp-macc">
                                <summary>Industries <i class="ph ph-caret-down" aria-hidden="true"></i></summary>
                                @foreach($industries as $indSlug => $ind)<a href="{{ route('industries.show', $indSlug) }}" class="lp-macc__link lp-macc__link--sub"><i class="ph {{ $ind['icon'] }}" aria-hidden="true"></i> {{ $ind['name'] }}</a>@endforeach
                            </details>
                            <details class="lp-macc">
                                <summary>Resources <i class="ph ph-caret-down" aria-hidden="true"></i></summary>
                                @foreach($resourceGroups as [$group, $items])
                                    @foreach($items as [$icon, $title, $desc, $href])<a href="{{ $href }}" class="lp-macc__link lp-macc__link--sub"><i class="ph {{ $icon }}" aria-hidden="true"></i> {{ $title }}</a>@endforeach
                                @endforeach
                            </details>
                            @endunless
                            @if($isPersonal)
                            <details class="lp-macc">
                                <summary>Company <i class="ph ph-caret-down" aria-hidden="true"></i></summary>
                                <a href="{{ route('about') }}" class="lp-macc__link">About</a>
                                <a href="{{ route('security') }}" class="lp-macc__link">Security</a>
                                <a href="{{ route('contact.page') }}" class="lp-macc__link">Contact</a>
                                <a href="https://shifttechgs.com" target="_blank" rel="noopener" class="lp-macc__link">Websites by ShiftTech</a>
                            </details>
                            @endif
                            @unless($isPersonal)<a href="{{ route('pricing') }}" class="lp-macc__top">Pricing</a>@endunless
                            @unless($isPersonal)<a href="{{ $home }}#faq" class="lp-macc__top">FAQ</a>@endunless
                            <div class="lp-macc__actions">
                                @unless($isPersonal)<a href="{{ $ctaHref }}" class="lp-hdr__cta lp-hdr__cta--block">{{ $ctaLabel }}</a>@endunless
                                <a href="{{ route('crm.login') }}" class="lp-hdr__login lp-hdr__login--block">Sign in</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @endunless
</header>
<div class="lp-hdr__scrim" id="lp-hdr-scrim" aria-hidden="true"></div>
