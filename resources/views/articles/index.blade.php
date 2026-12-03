@extends('layouts.app')

@section('title', 'Articles | useLuminii')
@section('description', 'Practical guides for service businesses on quoting, replying to enquiries, getting paid and keeping records.')
@section('og_title', 'Articles | useLuminii')
@section('og_description', 'Practical guides for service businesses on quoting, enquiries, invoicing and records.')

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Blog',
    'name' => 'useLuminii articles',
    'url' => route('articles.index'),
    'blogPost' => collect($articles)->map(fn ($a, $slug) => [
        '@type' => 'BlogPosting',
        'headline' => $a['title'],
        'url' => route('articles.show', $slug),
        'datePublished' => $a['date'],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    <section class="lp-fh lp-fh--copy" id="articles-top" aria-labelledby="articles-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow">Articles</div>
                <h1 class="lp-fh__h1" id="articles-heading">
                    <span class="lp-fh__h1-line">Run a tighter business,</span>
                    <span class="lp-fh__h1-line"><span class="lp-fh__accent">one habit at a time</span></span>
                </h1>
                <p class="lp-fh__sub">Practical guides on quoting, replying to enquiries, getting paid and keeping your records straight. Short enough to read between jobs.</p>
            </div>
        </div>
    </section>

    <section class="lp-art-list" aria-label="All articles">
        <div class="lp-wrap">
            <ul class="lp-art-grid">
                @foreach($articles as $slug => $a)
                <li>
                    <a href="{{ route('articles.show', $slug) }}" class="lp-art-card">
                        <span class="lp-art-card__meta"><i class="ph {{ $a['icon'] }}" aria-hidden="true"></i>{{ $a['topic'] }} · {{ $a['minutes'] }} min read</span>
                        <span class="lp-art-card__title">{{ $a['title'] }}</span>
                        <span class="lp-art-card__excerpt">{{ $a['excerpt'] }}</span>
                        <span class="lp-art-card__more">Read the guide <i class="ph ph-arrow-right" aria-hidden="true"></i></span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
