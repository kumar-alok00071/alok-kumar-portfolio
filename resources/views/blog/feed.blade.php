{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0">
    <channel>
        <title>{{ config('portfolio.name') }} — Writing &amp; Technical Notes</title>
        <link>{{ route('blog.index') }}</link>
        <description>{{ config('portfolio.summary') }}</description>
        <language>en</language>
        @foreach ($posts as $post)
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ route('blog.show', $post) }}</link>
                <guid isPermaLink="true">{{ route('blog.show', $post) }}</guid>
                <description>{{ $post->excerpt }}</description>
                @if ($post->published_at)
                    <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
                @endif
            </item>
        @endforeach
    </channel>
</rss>
