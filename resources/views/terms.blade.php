@extends('layouts.app')

@section('title', 'Terms of Service - useLuminii')
@section('description', 'Read the basic terms of service for useLuminii website use, demo requests, and platform engagement.')
@section('robots', 'index, follow')

@section('content')
<div class="lp">
    <section class="lp-fh lp-fh--copy lp-fh--legal" aria-labelledby="legal-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">Legal</div>
                <h1 class="lp-fh__h1" id="legal-heading">Terms of Service</h1>
                <p class="lp-fh__sub">Basic terms governing use of the useLuminii website, demo requests, and service engagement.</p>
            </div>
        </div>
    </section>

    <section class="lp-legal-doc" aria-label="Terms of Service">
        <div class="lp-wrap lp-legal-doc__grid">
            <nav class="lp-legal-doc__toc" aria-label="On this page">
                <p>On this page</p>
                <ol>
                    <li><a href="#website-use">Website use</a></li>
                    <li><a href="#information-submitted">Information submitted</a></li>
                    <li><a href="#service-discussions">Service discussions</a></li>
                    <li><a href="#intellectual-property">Intellectual property</a></li>
                    <li><a href="#no-guarantee-of-results">No guarantee of results</a></li>
                    <li><a href="#availability">Availability</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ol>
            </nav>
            <div class="lp-legal">
                <h2 id="website-use">Website use</h2>
                <p>By using this website, you agree to use it lawfully and not to interfere with its operation, security, or availability.</p>

                <h2 id="information-submitted">Information submitted</h2>
                <p>When you submit a form or book a demo, you confirm that the information you provide is accurate to the best of your knowledge and that you are authorized to share it.</p>

                <h2 id="service-discussions">Service discussions</h2>
                <p>Demo calls, proposals, onboarding discussions, and pricing conversations are provided for evaluation and planning purposes. Final deliverables, scope, timing, pricing, and support commitments are confirmed separately in writing.</p>

                <h2 id="intellectual-property">Intellectual property</h2>
                <p>All content, branding, design elements, and platform materials on this website remain the property of useLuminii or its licensors unless otherwise stated.</p>

                <h2 id="no-guarantee-of-results">No guarantee of results</h2>
                <p>Operational and financial results depend on your business model, responsiveness, team adoption, and implementation scope. We do not guarantee specific revenue, profit, or growth outcomes.</p>

                <h2 id="availability">Availability</h2>
                <p>We may update, suspend, or change parts of the website or service offering from time to time as the business evolves.</p>

                <h2 id="contact">Contact</h2>
                <p>If you have questions about these terms, contact useLuminii at <a href="mailto:hello@useluminii.com">hello@useluminii.com</a> or <a href="tel:+27814303023">+27 81 430 3023</a>.</p>
            </div>
        </div>
    </section>
</div>
@endsection

