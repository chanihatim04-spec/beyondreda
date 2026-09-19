@props(['eyebrow' => null, 'title', 'text' => null, 'light' => false])

<div {{ $attributes->class(['section-heading', 'light' => $light]) }}>
    @if($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
    <h2>{!! $title !!}</h2>
    @if($text)<p>{{ $text }}</p>@endif
</div>
