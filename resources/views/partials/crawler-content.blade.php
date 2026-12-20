{{--
    Text version of the page for crawlers and AI assistants that don't run JavaScript
    (App\Services\CrawlerContent): the page's heading, texts and facts, the contact
    details and links to every public page in the same language. Hidden by the
    .crawler-content rule in <head> and removed by app.js once Vue has mounted.
    Not `hidden` / inline style on purpose: text extractors skip such elements.
--}}
@php($crawler = app(\App\Services\CrawlerContent::class)->forPage((string) ($page['component'] ?? ''), (array) ($page['props'] ?? [])))
@if ($crawler)
<div id="crawler-content" class="crawler-content">
<main>
<h1>{{ $crawler['heading'] }}</h1>
@foreach ($crawler['intro'] as $paragraph)
<p>{{ $paragraph }}</p>
@endforeach
@foreach ($crawler['sections'] as $section)
<section>
@if ($section['heading'])
<h2>{{ $section['heading'] }}</h2>
@endif
@foreach ($section['paragraphs'] as $paragraph)
<p>{{ $paragraph }}</p>
@endforeach
@if ($section['items'])
<ul>
@foreach ($section['items'] as $item)
<li>
@if ($item['url'])
<a href="{{ $item['url'] }}">{{ $item['label'] }}</a>{{ $item['text'] ? ': '.$item['text'] : '' }}
@else
{{ $item['label'] }}{{ $item['text'] ? ': '.$item['text'] : '' }}
@endif
</li>
@endforeach
</ul>
@endif
</section>
@endforeach
</main>
<footer>
@php($contact = $crawler['contact'])
<h2>{{ $contact['heading'] }}</h2>
<address>
<p>{{ $contact['name'] }}@if ($contact['address']), {{ $contact['address'] }}@endif</p>
@if ($contact['phone'])
<p>{{ $contact['phone_label'] }}: <a href="{{ $contact['phone_href'] }}">{{ $contact['phone'] }}</a>@if ($contact['reception_hours']) ({{ $contact['reception_hours'] }})@endif</p>
@endif
@if ($contact['emails'])
<p>{{ $contact['email_label'] }}: @foreach ($contact['emails'] as $email)@if (! $loop->first), @endif<a href="mailto:{{ $email }}">{{ $email }}</a>@endforeach</p>
@endif
@if ($contact['map_url'])
<p><a href="{{ $contact['map_url'] }}">{{ $contact['map_label'] }}</a></p>
@endif
@foreach ($contact['social'] as $url)
<p><a href="{{ $url }}">{{ $url }}</a></p>
@endforeach
</address>
<nav>
<ul>
@foreach ($crawler['links'] as $link)
<li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
@endforeach
</ul>
@if ($crawler['languages'])
<ul>
@foreach ($crawler['languages'] as $language)
<li><a href="{{ $language['url'] }}" hreflang="{{ $language['code'] }}" lang="{{ $language['code'] }}">{{ $language['label'] }}</a></li>
@endforeach
</ul>
@endif
</nav>
</footer>
</div>
@endif
