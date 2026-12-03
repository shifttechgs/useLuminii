@extends('layouts.app')

{{-- One template for every article; the list lives in App\Support\Articles, the body in articles/posts/{slug}. --}}
@section('title', $article['title'] . ' | useLuminii')
@section('description', $article['excerpt'])
@section('og_title', $article['title'])
@section('og_description', $article['excerpt'])

@push('head-scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $article['title'],
    'description' => $article['excerpt'],
    'datePublished' => $article['date'],
    'url' => route('articles.show', $slug),
    'author' => ['@type' => 'Organization', 'name' => 'useLuminii'],
    'publisher' => ['@type' => 'Organization', 'name' => 'useLuminii'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
<div class="lp lp-ab">

    <section class="lp-fh lp-fh--copy lp-fh--legal" aria-labelledby="article-heading">
        <div class="lp-wrap lp-fh__wrap">
            <div class="lp-fh__copy">
                <div class="lp-fh__eyebrow"><a href="{{ route('articles.index') }}" class="lp-art-back">Articles</a> · {{ $article['topic'] }}</div>
                <h1 class="lp-fh__h1" id="article-heading">{{ $article['title'] }}</h1>
                <p class="lp-fh__trust">{{ \Illuminate\Support\Carbon::parse($article['date'])->format('j F Y') }} · {{ $article['minutes'] }} min read · By the useLuminii team</p>
            </div>
        </div>
    </section>

    <article class="lp-article">
        <div class="lp-wrap">
            <div class="lp-article__body">
                @include('articles.posts.' . $slug)
            </div>
        </div>
    </article>

    {{-- MORE ARTICLES --}}
    <section class="lp-ab-how" aria-labelledby="more-articles-heading">
        <div class="lp-wrap lp-sol-split">
            <header class="lp-sol-split__intro">
                <div class="lp-section__label">Keep reading</div>
                <h2 id="more-articles-heading">More<br><em>guides.</em></h2>
            </header>
            <ul class="lp-ab-more">
                @foreach($others as $otherSlug => $other)
                <li><a href="{{ route('articles.show', $otherSlug) }}">{{ $other['title'] }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a><p>{{ $other['excerpt'] }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('components.cta')
</div>
@endsection
