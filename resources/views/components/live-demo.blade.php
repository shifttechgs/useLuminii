{{-- LIVE DEMO: the visitor runs one job from enquiry to paid, playing both sides.
     Left is the business workspace, right is the client's phone. Sample data only; nothing is
     saved or sent. The flow mirrors the product: enquiry -> quote from your services -> client
     accepts by link -> one click to a job -> book a slot -> invoice from the job -> client pays. --}}
@php $bare = $bare ?? false; @endphp
{{-- bare: no section or heading, used as a hero visual (solutions page) --}}
@if($bare)
<div class="lp-demo lp-demo--bare" id="demo" role="region" aria-label="Interactive demo: run one job from enquiry to paid" data-demo>
    <div>
@else
<section class="lp-demo" id="demo" aria-labelledby="demo-heading" data-demo>
    <div class="lp-wrap">
@endif
        @unless($bare)
        <header class="lp-demo__intro">
            <div>
                <div class="lp-section__label">Try it</div>
                <h2 id="demo-heading">Run a job from enquiry to paid.<br><em>Right here.</em></h2>
            </div>
            <p>You run the business on the left. You're the client on the phone. It takes about a minute, and nothing is saved or sent.</p>
        </header>
        @endunless

        <ol class="lp-demo__rail" aria-label="Demo progress">
            <li data-rail="0"><span>01</span>Enquiry</li>
            <li data-rail="1"><span>02</span>Quote</li>
            <li data-rail="2"><span>03</span>Accepted</li>
            <li data-rail="3"><span>04</span>Job</li>
            <li data-rail="4"><span>05</span>Paid</li>
        </ol>

        <div class="lp-demo__stage">
            <div class="lp-demo__app">
                <div class="lp-pf-window__bar">
                    <span class="lp-pf-wordmark">use<strong>Luminii</strong></span>
                    <span>Workspace / <b data-demo-crumb>Enquiries</b></span>
                    <span class="lp-demo__timer" data-demo-timer aria-hidden="true">0:00</span>
                </div>
                <dl class="lp-demo__stats">
                    <div><dt>New enquiries</dt><dd data-stat="enq">1</dd></div>
                    <div><dt>Quotes waiting</dt><dd data-stat="quotes">0</dd></div>
                    <div><dt>Jobs booked</dt><dd data-stat="jobs">4</dd></div>
                    <div><dt>Paid this month</dt><dd data-stat="paid">R31,200</dd></div>
                </dl>
                <div class="lp-demo__pane" data-demo-pane>
                    <p class="lp-demo__nojs">Turn on JavaScript to try the demo.</p>
                </div>
                <div class="lp-demo__toast" data-demo-toast role="status" aria-live="polite"></div>
            </div>

            <div class="lp-demo__phone" data-demo-phone-wrap>
                <div class="lp-demo__phone-frame">
                    <div class="lp-demo__phone-top"><span>Amina's phone</span></div>
                    <div class="lp-demo__phone-screen" data-demo-phone></div>
                </div>
            </div>
        </div>

        <div class="lp-demo__foot">
            <p>{{ $bare ? 'Try it: you run the business, then you are the client on the phone. Sample data, nothing is saved or sent.' : 'Interactive demo with a sample business and client. Nothing is saved or sent.' }}</p>
            <button type="button" class="lp-demo__reset" data-act="reset"><i class="ph ph-arrow-counter-clockwise" aria-hidden="true"></i> Start over</button>
        </div>
        <p class="lp-pf-sr" data-demo-status aria-live="polite"></p>
    </div>
@if($bare)
</div>
@else
</section>
@endif

@push('body-scripts')
<script>
(function () {
    var root = document.querySelector('[data-demo]');
    if (!root) return;
    var $ = function (s) { return root.querySelector(s); };
    var pane = $('[data-demo-pane]'), phone = $('[data-demo-phone]'), toastEl = $('[data-demo-toast]');
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var SERVICES = [
        { k: 'supply', n: '150L water heater supply', p: 5500 },
        { k: 'install', n: 'Installation & fittings', p: 3000 },
        { k: 'callout', n: 'Call-out fee', p: 450 }
    ];
    var SLOTS = [
        ['Thu', '09:00', 'Thabo', true], ['Thu', '11:00', 'Thabo', false], ['Thu', '14:00', 'Lerato', false],
        ['Fri', '09:00', 'Lerato', false], ['Fri', '11:00', 'Thabo', true], ['Fri', '14:00', 'Thabo', false]
    ];
    var BASE_PAID = 31200, BASE_JOBS = 4;
    var S, timerId, shownPaid = BASE_PAID;

    function money(n) { return 'R' + String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
    function total() { return SERVICES.reduce(function (t, s) { return t + (S.items[s.k] ? s.p : 0); }, 0); }
    function lines() { return SERVICES.filter(function (s) { return S.items[s.k]; }); }
    function clock() { var s = S.t0 ? Math.floor(((S.t1 || Date.now()) - S.t0) / 1000) : 0; return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); }

    function reset() {
        S = { step: 0, items: { supply: true, install: true, callout: false }, slot: null, t0: null, t1: null };
        shownPaid = BASE_PAID;
        clearInterval(timerId); timerId = null;
        render();
    }
    function start() { if (!S.t0) { S.t0 = Date.now(); timerId = setInterval(function () { $('[data-demo-timer]').textContent = clock(); }, 500); } }
    function toast(msg) {
        toastEl.textContent = msg;
        toastEl.classList.remove('is-on'); void toastEl.offsetWidth; toastEl.classList.add('is-on');
        clearTimeout(toast.t); toast.t = setTimeout(function () { toastEl.classList.remove('is-on'); }, 2800);
    }
    function say(msg) { $('[data-demo-status]').textContent = msg; }
    // on narrow screens the phone sits below the app: bring it into view when it's the client's turn
    function showPhone() {
        if (window.innerWidth > 900) return;
        var r = phone.getBoundingClientRect();
        if (r.top < 80 || r.bottom > window.innerHeight) phone.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'center' });
    }
    function countPaid(to) {
        var el = $('[data-stat="paid"]'), from = shownPaid, t0 = performance.now(), d = still ? 0 : 900;
        shownPaid = to;
        (function step(now) {
            var k = d ? Math.min(1, (now - t0) / d) : 1, e = 1 - Math.pow(1 - k, 3);
            el.textContent = money(from + (to - from) * e);
            if (k < 1) requestAnimationFrame(step);
        })(t0);
    }

    // ---------- views ----------
    var rows = function () {
        return '<table class="lp-pf-table"><thead><tr><th>Client</th><th>Status</th><th>Next action</th></tr></thead><tbody>' +
            '<tr class="is-focus"><td><strong>Amina Dlamini</strong><small>Water heater replacement · via website form</small></td><td><span class="lp-pf-pill">New</span></td><td>Send a quote</td></tr>' +
            '<tr class="is-dim"><td><strong>Oakwood Offices</strong><small>Maintenance · Northside</small></td><td><span class="lp-pf-pill lp-pf-pill--amber">Contacted</span></td><td>Qualify request</td></tr>' +
            '<tr class="is-dim"><td><strong>David Jacobs</strong><small>Leak repair · Lakeview</small></td><td><span class="lp-pf-pill">Qualified</span></td><td>Send proposal</td></tr>' +
            '</tbody></table>';
    };
    var quoteDoc = function (status, pillClass, editable) {
        var list = SERVICES.map(function (s) {
            if (editable) return '<label class="lp-demo__line"><input type="checkbox" data-act="toggle" data-k="' + s.k + '"' + (S.items[s.k] ? ' checked' : '') + '><span>' + s.n + '</span><b>' + money(s.p) + '</b></label>';
            return S.items[s.k] ? '<div class="lp-demo__line is-static"><span>' + s.n + '</span><b>' + money(s.p) + '</b></div>' : '';
        }).join('');
        return '<div class="lp-demo__doc"><div class="lp-demo__doc-head"><span>QUOTE / QUO-1042</span><span class="lp-pf-pill ' + pillClass + '">' + status + '</span></div>' +
            '<strong class="lp-demo__doc-title">Water heater replacement</strong><small>For Amina Dlamini · Riverside</small>' +
            (editable ? '<p class="lp-demo__hint">From your services list. Tick what this job needs.</p>' : '') +
            '<div class="lp-demo__lines">' + list + '</div>' +
            '<div class="lp-demo__total"><span>Total</span><b>' + money(total()) + '</b></div></div>';
    };
    var btn = function (act, label, cue) { return '<button type="button" class="lp-demo__btn' + (cue ? ' is-cue' : '') + '" data-act="' + act + '">' + label + ' <i class="ph ph-arrow-right" aria-hidden="true"></i></button>'; };
    var wait = function (msg) { return '<p class="lp-demo__wait"><span class="lp-demo__dot" aria-hidden="true"></span>' + msg + '</p>'; };

    function appView() {
        switch (S.step) {
            case 0: return ['Enquiries', rows() + '<div class="lp-demo__actions">' + btn('quote', 'Create a quote for Amina', true) + '</div>'];
            case 1: return ['Quotes', quoteDoc('Draft', '', true) + '<div class="lp-demo__actions">' + btn('send', 'Send quote by link', total() > 0) + '</div>'];
            case 2: return ['Quotes', quoteDoc('Sent', 'lp-pf-pill--amber', false) + wait('Waiting for Amina. Your turn: be the client and open the quote on her phone.')];
            case 3: return ['Quotes', quoteDoc('Accepted', 'lp-pf-pill--green', false) + '<div class="lp-demo__actions">' + btn('job', 'Turn it into a job', true) + '</div>'];
            case 4:
                var grid = '<div class="lp-demo__cal" role="group" aria-label="Pick a slot">' + SLOTS.map(function (s, i) {
                    var picked = S.slot === i;
                    var label = s[0] + ' ' + s[1] + ' · ' + s[2];
                    if (s[3]) return '<span class="lp-demo__slot is-busy"><b>' + s[0] + ' ' + s[1] + '</b><small>' + s[2] + ' · booked</small></span>';
                    return '<button type="button" class="lp-demo__slot' + (picked ? ' is-picked' : '') + (S.slot === null ? ' is-cue' : '') + '" data-act="slot" data-i="' + i + '" aria-pressed="' + picked + '" aria-label="Book ' + label + '"><b>' + s[0] + ' ' + s[1] + '</b><small>' + s[2] + (picked ? ' · Amina' : ' · free') + '</small></button>';
                }).join('') + '</div>';
                return ['Jobs', '<div class="lp-pf-screen__head"><p class="lp-pf-screen__h"><i class="ph ph-calendar-check" aria-hidden="true"></i> JOB-2290 · Water heater</p><span>' + (S.slot === null ? 'Pick a slot' : 'Booked') + '</span></div>' + grid +
                    '<div class="lp-demo__actions">' + (S.slot === null ? '' : btn('invoice', 'Job done: send the invoice', true)) + '</div>'];
            case 5:
                return ['Invoices', invoiceDoc('Sent', 'lp-pf-pill--amber') + wait('Invoice sent with the job\'s lines. Your turn: pay it on Amina\'s phone.')];
            default:
                return ['Invoices', invoiceDoc('Paid', 'lp-pf-pill--green') +
                    '<div class="lp-demo__done"><strong>Enquiry to paid in ' + clock() + '.</strong><span>One record the whole way. Nothing typed twice.</span>' +
                    '<div class="lp-demo__done-actions"><a href="{{ url('/') }}#booking" class="lp-demo__btn">Get started <i class="ph ph-arrow-right" aria-hidden="true"></i></a><button type="button" class="lp-demo__ghost" data-act="reset">Run it again</button></div></div>'];
        }
    }
    function invoiceDoc(status, pill) {
        var list = lines().map(function (s) { return '<div class="lp-demo__line is-static"><span>' + s.n + '</span><b>' + money(s.p) + '</b></div>'; }).join('');
        var s = SLOTS[S.slot] || SLOTS[1];
        return '<div class="lp-demo__doc"><div class="lp-demo__doc-head"><span>INVOICE / INV-1042</span><span class="lp-pf-pill ' + pill + '">' + status + '</span></div>' +
            '<strong class="lp-demo__doc-title">Water heater replacement</strong><small>From JOB-2290 · ' + s[0] + ' ' + s[1] + ' with ' + s[2] + '</small>' +
            '<div class="lp-demo__lines">' + list + '</div><div class="lp-demo__total"><span>' + (status === 'Paid' ? 'Paid' : 'Balance due') + '</span><b>' + money(total()) + '</b></div></div>';
    }

    function phoneView() {
        var head = function (t) { return '<div class="lp-demo__chat-head"><span>TN</span><div><b>TN Plumbing</b><small>' + t + '</small></div></div>'; };
        var s = SLOTS[S.slot] || SLOTS[1];
        switch (S.step) {
            case 0:
                return head('Website form') + '<div class="lp-demo__form"><small>Request a quote</small><p><b>Name</b>Amina Dlamini</p><p><b>Service</b>Water heater replacement</p><p><b>Area</b>Riverside</p><span class="lp-demo__sent"><i class="ph ph-check" aria-hidden="true"></i> Request sent</span></div>';
            case 1:
                return head('Online') + '<div class="lp-demo__bubble is-them">Thanks Amina, we got your request. A quote is on its way.</div>';
            case 2:
                return head('Online') + '<div class="lp-demo__bubble is-them">Hi Amina, here is your quote for the water heater.</div>' +
                    '<div class="lp-demo__card"><small>QUO-1042</small><strong>' + money(total()) + '</strong><span>' + lines().length + ' items · valid 30 days</span>' +
                    '<div class="lp-demo__card-actions"><button type="button" class="lp-demo__btn is-cue" data-act="accept">Accept quote</button><button type="button" class="lp-demo__ghost" data-act="decline">Ask a question</button></div></div>';
            case 3:
                return head('Online') + '<div class="lp-demo__bubble is-me"><i class="ph ph-check-circle" aria-hidden="true"></i> Quote accepted</div><div class="lp-demo__bubble is-them">Great, we\'ll book you in.</div>';
            case 4:
                return head('Online') + '<div class="lp-demo__bubble is-me"><i class="ph ph-check-circle" aria-hidden="true"></i> Quote accepted</div>' +
                    (S.slot === null ? '<div class="lp-demo__bubble is-them">Finding you a slot…</div>' : '<div class="lp-demo__bubble is-them">You\'re booked: <b>' + s[0] + ' ' + s[1] + '</b>. ' + s[2] + ' is coming.</div>');
            case 5:
                return head('Online') + '<div class="lp-demo__bubble is-them">All done. Here is your invoice.</div>' +
                    '<div class="lp-demo__card"><small>INV-1042</small><strong>' + money(total()) + '</strong><span>Due on completion</span>' +
                    '<div class="lp-demo__card-actions"><button type="button" class="lp-demo__btn is-cue" data-act="pay"><i class="ph ph-credit-card" aria-hidden="true"></i> Pay by card</button></div></div>';
            default:
                return head('Online') + '<div class="lp-demo__card is-paid"><i class="ph ph-check-circle" aria-hidden="true"></i><strong>Paid ' + money(total()) + '</strong><span>Thank you, Amina. Your receipt is on its way.</span></div>';
        }
    }

    function render() {
        var v = appView();
        $('[data-demo-crumb]').textContent = v[0];
        pane.innerHTML = v[1];
        phone.innerHTML = phoneView();
        if (!still) { pane.classList.remove('is-in'); phone.classList.remove('is-in'); void pane.offsetWidth; pane.classList.add('is-in'); phone.classList.add('is-in'); }
        $('[data-stat="enq"]').textContent = S.step === 0 ? '1' : '0';
        $('[data-stat="quotes"]').textContent = S.step === 2 ? '1' : '0';
        $('[data-stat="jobs"]').textContent = String(BASE_JOBS + (S.step >= 4 && S.slot !== null ? 1 : 0));
        if (S.step < 6) { $('[data-stat="paid"]').textContent = money(BASE_PAID); shownPaid = BASE_PAID; }
        $('[data-demo-timer]').textContent = clock();
        var railAt = [0, 1, 1, 2, 3, 4, 4][S.step];
        root.querySelectorAll('[data-rail]').forEach(function (li) {
            var i = +li.getAttribute('data-rail');
            li.classList.toggle('is-done', i < railAt || S.step === 6);
            li.classList.toggle('is-active', i === railAt && S.step !== 6);
        });
    }

    root.addEventListener('click', function (e) {
        var b = e.target.closest('[data-act]'); if (!b || !root.contains(b)) return;
        var act = b.getAttribute('data-act');
        if (act !== 'toggle' && act !== 'reset') start();
        switch (act) {
            case 'reset': reset(); say('Demo reset.'); return;
            case 'quote': S.step = 1; say('Quote draft opened from your services list.'); break;
            case 'toggle': S.items[b.getAttribute('data-k')] = b.checked; render(); return;
            case 'send': if (!total()) return; S.step = 2; toast('Quote sent to Amina by link'); showPhone(); say('Quote sent. Now accept it on the client phone.'); break;
            case 'decline': toast('Amina asked: "Can you do Thursday?" You\'d reply right here.'); return;
            case 'accept': S.step = 3; toast('Amina accepted QUO-1042'); say('Quote accepted. Turn it into a job.'); break;
            case 'job': S.step = 4; say('Job created with the quote lines. Pick a slot.'); break;
            case 'slot': S.slot = +b.getAttribute('data-i'); toast('Booked ' + SLOTS[S.slot][0] + ' ' + SLOTS[S.slot][1] + ' with ' + SLOTS[S.slot][2]); say('Slot booked. Send the invoice when the job is done.'); break;
            case 'invoice': S.step = 5; toast('Invoice INV-1042 sent from the job'); showPhone(); say('Invoice sent. Pay it on the client phone.'); break;
            case 'pay':
                S.step = 6; S.t1 = Date.now(); clearInterval(timerId);
                render(); countPaid(BASE_PAID + total()); toast('Payment received: ' + money(total()));
                say('Paid. Enquiry to paid in ' + clock() + '.');
                if (window.innerWidth <= 900) pane.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'center' });
                return;
        }
        render();
    });

    reset();
})();
</script>
@endpush
