@props([
    "href" => null,
])

@if (! empty($href))
    @php
        $isExternal = str_starts_with($href, "http");
    @endphp

    <a
        href="{{ $href }}"
        @if ($isExternal)
            target="_blank"
            rel="noopener noreferrer"
        @endif
        {{ $attributes }}
    >
        {{ $slot }}
    </a>
@else
    <span {{ $attributes }}>
        {{ $slot }}
    </span>
@endif
