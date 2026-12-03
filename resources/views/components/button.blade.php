@props([
    "variant" => "primary",
    "size" => "md",
    "href" => null,
    "target" => null,
    "rel" => null,
    "type" => "button",
])

@php
    $resolvedRel = $rel ?? ($target === "_blank" ? "noopener noreferrer" : null);

    $baseClasses = "inline-flex items-center justify-center gap-1.5 rounded-md font-medium no-underline transition-colors focus-visible:outline-2 focus-visible:outline-offset-2";

    $sizeClasses = match ($size) {
        "sm" => "px-2.5 py-1.5 text-sm",
        default => "px-4 py-2 text-sm",
    };

    $variantClasses = match ($variant) {
        "rss" => "bg-rss focus-visible:outline-rss text-white opacity-80 visited:text-white hover:text-white hover:opacity-100 focus:opacity-100",
        "dark" => "hover:bg-grey-darkest bg-black text-white visited:text-white hover:text-white focus-visible:outline-black",
        "youtube" => "bg-grey-lightest border-grey-light focus-visible:outline-blue-darkest border text-gray-900 visited:text-gray-900 hover:bg-red-50 hover:text-gray-900",
        default => "bg-blue-darkest hover:bg-blue-darker focus-visible:outline-blue-darkest text-white visited:text-white hover:text-white",
    };

    $classes = "{$baseClasses} {$sizeClasses} {$variantClasses}";
@endphp

@if (! empty($href))
    <a
        href="{{ $href }}"
        @if (! empty($target))
            target="{{ $target }}"
        @endif
        @if (! empty($resolvedRel))
            rel="{{ $resolvedRel }}"
        @endif
        {{ $attributes->merge(["class" => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(["class" => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif
