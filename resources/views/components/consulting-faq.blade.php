@props([
    'id',
    'slug' => null,
    'title',
])

@php
    $faqSlug = (string) ($slug ?? '');
    $faqId = 'faq-' . ($faqSlug !== '' ? $faqSlug : (string) ($id ?? ''));
@endphp

<details
    id="{{ $faqId }}"
    x-data="{
        open() {
            if (window.location.hash === '#{{ $faqId }}') {
                this.$el.open = true
            }
        },
    }"
    x-init="open()"
    @hashchange.window="open()"
    class="group not-prose scroll-mt-8 rounded-lg border border-gray-200"
>
    <summary
        class="hover:text-blue-darkest focus:text-blue-darkest flex cursor-pointer list-none items-center gap-2 px-4 py-3 text-base font-medium [&::-webkit-details-marker]:hidden"
    >
        <s:partial
            src="icons/chevron-right"
            class="size-4 shrink-0 fill-current transition-transform group-open:rotate-90"
        />
        <span>{{ $title }}</span>
    </summary>

    <div
        class="text-black-light space-y-3 px-4 pt-0 pb-4 text-sm leading-relaxed [&_p]:my-2 [&_p:first-child]:mt-0 [&_p:last-child]:mb-0 [&_ul]:m-0 [&_ul]:ml-4 [&_ul]:space-y-1 [&_ul]:pl-2"
    >
        {{ $slot }}
    </div>
</details>
