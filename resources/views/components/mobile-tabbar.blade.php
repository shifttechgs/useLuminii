{{--
    Phone tab bar: app-style navigation at the bottom of the screen (shown at 760px and below).
    Styles: lp.css "MOBILE TAB BAR". Behaviour: the script at the end of this file.
    The Menu tab opens the header's existing mobile menu, so both stay in sync.
--}}
@php
    $isPersonal = ($audience ?? 'business') === 'personal';
    $tabs = $isPersonal ? [
        ['home',    'Home',    'ph-house',          route('personal'), request()->routeIs('personal')],
        ['about',   'About',   'ph-info',           route('about'),    request()->routeIs('about')],
        ['cta',     'Quote',   'ph-plus',           route('crm.quotes.create'), false],
        ['contact', 'Contact', 'ph-chat-circle',    route('contact.page'), request()->routeIs('contact.page')],
    ] : [
        ['home',    'Home',    'ph-house',          url('/'),            request()->routeIs('home')],
        ['product', 'Product', 'ph-squares-four',   route('features'),   request()->routeIs('features', 'solutions.*', 'industries.*')],
        ['cta',     'Start',   'ph-arrow-up-right', url('/') . '#booking', false],
        ['pricing', 'Pricing', 'ph-tag',            route('pricing'),    request()->routeIs('pricing')],
    ];
@endphp
<nav class="lp-tabbar" id="lp-tabbar" aria-label="Quick navigation">
    <div class="lp-tabbar__bar">
        <span class="lp-tabbar__pill" aria-hidden="true"></span>
        @foreach($tabs as [$key, $label, $icon, $href, $active])
            @if($key === 'cta')
                <a href="{{ $href }}" class="lp-tabbar__cta" data-tab="cta" aria-label="{{ $isPersonal ? 'Create a quote' : 'Get started' }}">
                    <span class="lp-tabbar__cta-disc"><i class="ph {{ $icon }}" aria-hidden="true"></i></span>
                    <span class="lp-tabbar__label">{{ $label }}</span>
                </a>
            @else
                <a href="{{ $href }}" class="lp-tabbar__tab{{ $active ? ' is-active' : '' }}" data-tab="{{ $key }}" @if($active) aria-current="page" @endif>
                    <i class="ph {{ $icon }}" aria-hidden="true"></i>
                    <span class="lp-tabbar__label">{{ $label }}</span>
                </a>
            @endif
        @endforeach
        <button type="button" class="lp-tabbar__tab lp-tabbar__menu" data-tab="menu" aria-controls="lp-menu-mobile" aria-expanded="false">
            <span class="lp-tabbar__burger" aria-hidden="true"><span></span><span></span><span></span></span>
            <span class="lp-tabbar__label">Menu</span>
        </button>
    </div>
</nav>

<script>
(function () {
    var nav = document.getElementById('lp-tabbar');
    if (!nav) return;
    var phone = window.matchMedia('(max-width: 760px)');
    var calm = window.matchMedia('(prefers-reduced-motion: reduce)');
    // pages with their own bottom action bar (the quote builder) keep the screen to themselves
    if (document.querySelector('.qb__actions')) { nav.remove(); return; }

    var bar = nav.querySelector('.lp-tabbar__bar');
    var pill = nav.querySelector('.lp-tabbar__pill');
    var tabs = [].slice.call(nav.querySelectorAll('.lp-tabbar__tab'));
    var menuTab = nav.querySelector('.lp-tabbar__menu');
    var hdr = document.getElementById('lp-nav');
    var burger = document.getElementById('lp-menu-btn');
    var active = nav.querySelector('.lp-tabbar__tab.is-active');
    var pillX = 0, pillW = 0;

    document.documentElement.classList.add('has-tabbar');

    // ---- the sliding pill: sits behind the active tab, stretches like liquid on the way
    function place(tab, animate) {
        if (!tab) { pill.style.opacity = '0'; return; }
        var b = bar.getBoundingClientRect(), t = tab.getBoundingClientRect();
        var x = t.left - b.left, w = t.width;
        pill.style.opacity = '1';
        if (animate && !calm.matches && pillW) {
            var from = pillX, mid = (from + x) / 2, travel = Math.abs(x - from);
            pill.animate([
                { transform: 'translateX(' + from + 'px)', width: pillW + 'px' },
                { transform: 'translateX(' + (Math.min(from, x)) + 'px)', width: (Math.max(pillW, w) + travel * 0.9) + 'px', offset: 0.45 },
                { transform: 'translateX(' + x + 'px)', width: w + 'px' }
            ], { duration: 560, easing: 'cubic-bezier(.22, 1, .36, 1)' });
        }
        pill.style.transform = 'translateX(' + x + 'px)';
        pill.style.width = w + 'px';
        pillX = x; pillW = w;
    }

    function bounce(el) {
        if (calm.matches || !el) return;
        el.animate([
            { transform: 'translateY(0) scale(1)' },
            { transform: 'translateY(-5px) scale(1.14)', offset: 0.35 },
            { transform: 'translateY(1px) scale(.96)', offset: 0.7 },
            { transform: 'translateY(0) scale(1)' }
        ], { duration: 520, easing: 'cubic-bezier(.34, 1.56, .64, 1)' });
    }

    function buzz() { if (navigator.vibrate) { try { navigator.vibrate(8); } catch (e) {} } }

    function select(tab) {
        tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
        place(tab, true);
        bounce(tab.querySelector('i, .lp-tabbar__burger'));
    }

    // ---- taps
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            buzz();
            if (tab === menuTab) {
                e.preventDefault();
                if (burger) burger.click();
                return;
            }
            // same page: just slide the pill and go to the top
            if (tab === active) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: calm.matches ? 'auto' : 'smooth' });
                bounce(tab.querySelector('i'));
                return;
            }
            select(tab);   // the pill moves now; the next page keeps the bar in place (view transition)
        });
    });
    nav.querySelector('.lp-tabbar__cta').addEventListener('click', function () {
        buzz();
        bounce(nav.querySelector('.lp-tabbar__cta-disc'));
    });

    // ---- the Menu tab follows the header menu (opened from here or from anywhere else)
    if (hdr) {
        new MutationObserver(function () {
            var open = hdr.classList.contains('is-open') && burger && burger.getAttribute('aria-expanded') === 'true';
            nav.classList.toggle('is-menu-open', open);
            menuTab.setAttribute('aria-expanded', String(open));
            if (open) { nav.classList.remove('is-tucked'); select(menuTab); }
            else if (menuTab.classList.contains('is-active')) { if (active) select(active); else { menuTab.classList.remove('is-active'); place(null); } }
        }).observe(hdr, { attributes: true, attributeFilter: ['class'] });
    }

    // ---- tuck away while reading down, come back on the way up or at the end of the page
    var lastY = window.scrollY, ticking = false;
    function onScroll() {
        var y = window.scrollY, dy = y - lastY;
        var atEnd = window.innerHeight + y >= document.documentElement.scrollHeight - 40;
        if (nav.classList.contains('is-menu-open') || atEnd || y < 120) nav.classList.remove('is-tucked');
        else if (dy > 6) nav.classList.add('is-tucked');
        else if (dy < -6) nav.classList.remove('is-tucked');
        if (Math.abs(dy) > 6) lastY = y;
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });

    // ---- out of the way while the keyboard is up
    document.addEventListener('focusin', function (e) {
        if (e.target.matches('input, textarea, select, [contenteditable]')) nav.classList.add('is-typing');
    });
    document.addEventListener('focusout', function () { nav.classList.remove('is-typing'); });

    // ---- arrive: the bar rises in, then the pill settles under the current page
    function start() {
        place(active, false);
        requestAnimationFrame(function () { nav.classList.add('is-ready'); });
    }
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(start); else start();
    window.addEventListener('resize', function () { place(nav.querySelector('.lp-tabbar__tab.is-active'), false); });
    phone.addEventListener && phone.addEventListener('change', function () { place(nav.querySelector('.lp-tabbar__tab.is-active'), false); });
    window.addEventListener('pageshow', function (e) { if (e.persisted) { tabs.forEach(function (t) { t.classList.toggle('is-active', t === active); }); place(active, false); } });
})();
</script>
