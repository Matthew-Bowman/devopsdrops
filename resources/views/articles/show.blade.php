@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->excerpt)
@section('og_title', $article->title)
@section('og_description', $article->excerpt)
@section('og_type', 'article')
@section('og_image', url(Storage::url($article->coverImage->url('N'))))
@section('published_time', $article->published_at->toISOString())

@section('content')

<!-- Article Styling -->
<style>
    .article-content h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .article-content h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .article-content p {
        margin-bottom: 1rem;
        line-height: 1.8;
        color: #d1d5db;
    }

    .article-content ul,
    .article-content ol {
        margin: 1rem 0;
        padding-left: 2rem;
    }

    .article-content li {
        margin-bottom: .5rem;
    }

    /* Inline code */
    .article-content :not(pre)>code {
        background: #1f2937;
        padding: .2rem .4rem;
        border-radius: .25rem;
        font-size: .9em;
    }

    /* Prism code blocks */
    .article-content pre[class*="language-"] {
        background: #111827;
        border-radius: .5rem;
        overflow-x: auto;
        margin: 1rem 0;
    }

    /* Reset inline styles only for block code */
    .article-content pre code {
        background: transparent;
        border-radius: 0;
        font-size: inherit;
    }


    /* Article tables */
    .article-content table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 1.5rem 0 2rem;
        background: #111827;
        border: 1px solid #374151;
        border-radius: 0.6rem;
        overflow: hidden;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* Table headings */
    .article-content thead {
        background: #1f2937;
    }

    .article-content th {
        color: #f9fafb;
        font-weight: 600;
        text-align: left;
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #4b5563;
        white-space: nowrap;
    }

    /* Table cells */
    .article-content td {
        color: #d1d5db;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #374151;
        vertical-align: top;
    }

    /* Alternating rows */
    .article-content tbody tr:nth-child(even) {
        background: #172033;
    }

    /* Hover effect */
    .article-content tbody tr:hover {
        background: #1e293b;
    }

    /* Remove border from final row */
    .article-content tbody tr:last-child td {
        border-bottom: none;
    }

    /* First column emphasis */
    .article-content tbody td:first-child {
        color: #93c5fd;
        font-weight: 600;
    }

    /* Inline code inside tables */
    .article-content table code {
        background: #1f2937;
        color: #7dd3fc;
        padding: 0.15rem 0.4rem;
        border-radius: 0.25rem;
        font-size: 0.9em;
    }

    /* Responsive tables */
    @media (max-width: 640px) {
        .article-content table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
            font-size: 0.875rem;
        }

        .article-content th,
        .article-content td {
            padding: 0.7rem 0.8rem;
        }
    }
</style>

<script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "TechArticle",
        "headline": "{{ $article->title }}",
        "datePublished": "{{ $article->published_at }}",
        "author": {
            "@type": "Person",
            "name": "{{ config('app.name') }}"
        }
    }
</script>

<article>

    @section('breadcrumbs')

    <x-breadcrumbs :items="[
    [
        'label' => 'Home',
        'url' => '/'
    ],
    [
        'label' => 'Topics',
        'url' => '/topics'
    ],
    [
        'label' => $article->primaryTopic->name,
        'url' => route('topics.show', $article->primaryTopic)
    ],
    [
        'label' => $article->title
    ]
]" />

    @endsection

    <h1 class="text-5xl font-bold mb-4">
        {{ $article->title }}
    </h1>

    @can('update', $article)

    <div class="mb-6">

        <a href="{{ route('filament.admin.resources.articles.edit', $article) }}"
            class="
                inline-flex
                items-center
                rounded-lg
                border
                border-gray-700
                bg-gray-900
                px-4
                py-2
                text-sm
                text-gray-300
                hover:text-white
                hover:border-gray-500
                transition">
            Edit Article
        </a>

    </div>

    @endcan

    <p class="text-xl text-gray-400 leading-relaxed max-w-3xl mb-6">
        {{ $article->excerpt }}
    </p>

    <p class="text-gray-400 mb-8">
        Published {{ $article->published_at->format('d M Y') }} · {{ $article->reading_time }} min read
    </p>

    <div class="flex flex-wrap gap-2 mb-4">

        @foreach($article->tags as $tag)

        <x-tag>
            {{ $tag->name }}
        </x-tag>

        @endforeach

    </div>

    <img style="aspect-ratio: 16/9; object-fit: cover;" src="{{ $article->coverImage->url('N') }}" alt="{{ $article->coverImage->alt_text }}">

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6441721765128274"
        crossorigin="anonymous"></script>
    <!-- Article - In Content -->
    <ins class="adsbygoogle"
        style="display:block"
        data-ad-client="ca-pub-6441721765128274"
        data-ad-slot="1109173625"
        data-ad-format="auto"
        data-full-width-responsive="true"></ins>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>

    <div class="article-content max-w-none">
        {!! $article->content !!}
    </div>

    @if($relatedArticles->count())

    <section class="mt-20 border-t border-gray-800 pt-12">

        <div class="rounded-xl bg-gray-900/40 border border-gray-800 p-8">

            <h2 class="text-3xl font-bold mb-2">
                Related Articles
            </h2>

            <p class="text-gray-400 mb-8">
                Continue exploring similar topics and guides.
            </p>

            <div class="grid md:grid-cols-3 gap-8">

                @foreach($relatedArticles as $relatedArticle)

                <x-article-card :article="$relatedArticle" />

                @endforeach

            </div>

        </div>

    </section>

    @endif

</article>

@endsection