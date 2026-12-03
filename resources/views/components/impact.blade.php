{{-- THE COST: a calculator on the navy band. The visitor's own numbers, not claims we can't source.
     monthly = enquiries a week × 4.33 weeks × share missed or answered too late × 1 in 3 won × average job value --}}
<section class="lp-impact" id="impact" aria-labelledby="impact-heading">
    <div class="lp-wrap lp-impact__layout">
        <header class="lp-impact__intro">
            <div class="lp-section__label">The cost</div>
            <h2 id="impact-heading">What a slow reply<br><em>is costing you.</em></h2>
            <p>Most enquiries go to whoever answers first. Move the sliders to your numbers and see what the ones you miss are worth.</p>
        </header>

        <form class="lp-calc" data-calc aria-label="Missed enquiry calculator" onsubmit="return false">
            <div class="lp-calc__fields">
                <label class="lp-calc__field">
                    <span class="lp-calc__label">Enquiries a week <output data-calc-out="enquiries">20</output></span>
                    <input type="range" min="2" max="150" step="1" value="20" data-calc-in="enquiries">
                </label>
                <label class="lp-calc__field">
                    <span class="lp-calc__label">Average job value <output data-calc-out="value">R3,500</output></span>
                    <input type="range" min="500" max="50000" step="500" value="3500" data-calc-in="value">
                </label>
                <label class="lp-calc__field">
                    <span class="lp-calc__label">Missed or answered too late <output data-calc-out="missed">20%</output></span>
                    <input type="range" min="5" max="60" step="5" value="20" data-calc-in="missed">
                </label>
            </div>

            <div class="lp-calc__result">
                <span class="lp-calc__result-label">Work you could be losing</span>
                <strong class="lp-calc__total" aria-live="polite"><span data-calc-total>R20,207</span><small>a month</small></strong>
                <p class="lp-calc__assume">Assumes you would win 1 in 3 of those enquiries. <span data-calc-year>R242,480</span> a year.</p>
                <a href="{{ url('/') }}#booking" class="lp-calc__cta">Stop losing it <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
            </div>
        </form>
    </div>
</section>
