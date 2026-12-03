@props([
    'id',
    'slug' => null,
    'title',
    'client',
    'clientUrl',
    'link' => null,
    'linkLabel' => null,
    'logo' => null,
    'logoClasses' => null,
    'screenshot' => null,
    'date' => null,
    'partner' => null,
    'partnerUrl' => null,
    'partnerLogo' => null,
])

@php
    $projectSlug = (string) ($slug ?? '');
    $projectId = 'project-' . ($projectSlug !== '' ? $projectSlug : (string) ($id ?? ''));
    $projectLink = (string) ($link ?? '');
    $isExternal = str_starts_with($projectLink, 'http');
    $resolvedClientUrl = (string) ($clientUrl ?? '');
    $projectLogo = (string) ($logo ?? '');
    $projectLogoClasses = (string) ($logoClasses ?? '');
    $projectScreenshot = (string) ($screenshot ?? '');
    $projectDate = (string) ($date ?? '');
    $isOngoing = strtolower(trim($projectDate)) === 'ongoing';
    $partnerName = (string) ($partner ?? '');
    $resolvedPartnerUrl = (string) ($partnerUrl ?? '');
    $resolvedPartnerLogo = (string) ($partnerLogo ?? '');
@endphp

<div
    id="{{ $projectId }}"
    class="bg-grey-lightest border-grey-light {{ ! empty($projectScreenshot) ? 'grid grid-cols-1 md:grid-cols-12' : '' }} scroll-mt-8 overflow-hidden rounded-lg border"
>
    @if (! empty($projectScreenshot))
        <div
            class="border-grey-light flex items-center justify-center border-b bg-white p-6 md:col-span-5 md:border-r md:border-b-0"
        >
            <img
                src="{{ $projectScreenshot }}"
                alt="{{ $title }} screenshot"
                class="m-0 aspect-4/3 w-full rounded-md object-cover"
            />
        </div>
    @endif

    <div
        class="{{ ! empty($projectScreenshot) ? 'md:col-span-7' : '' }} flex flex-col justify-between gap-4 p-6"
    >
        <div class="space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    @if (! empty($projectLogo))
                        <div
                            class="border-grey-light flex size-11 shrink-0 items-center justify-center rounded-lg border bg-white p-2"
                            aria-hidden="true"
                        >
                            @if (str_starts_with($projectLogo, '/img/') || str_starts_with($projectLogo, 'https://'))
                                <img
                                    src="{{ $projectLogo }}"
                                    alt=""
                                    class="{{ $projectLogoClasses }} m-0 size-full object-contain"
                                />
                            @else
                                <s:partial
                                    :src="'icons/' . $projectLogo"
                                    :class="'size-full ' . $projectLogoClasses"
                                />
                            @endif
                        </div>
                    @else
                        <div
                            class="border-grey-light flex size-11 shrink-0 items-center justify-center rounded-lg border bg-white p-2"
                            aria-hidden="true"
                        >
                            <s:partial
                                src="icons/project"
                                class="text-grey-dark size-6 fill-current"
                            />
                        </div>
                    @endif

                    <div>
                        <h3 class="text-blue-darkest m-0 text-lg font-semibold">
                            {{ $title }}
                        </h3>
                        <p class="text-grey-darker m-0 text-xs">
                            <!-- prettier-ignore -->
                            <x-link :href="$resolvedClientUrl" class="text-grey-darker hover:text-blue-darkest visited:text-grey-darker" >{{ $client }}</x-link>
                        </p>
                    </div>
                </div>

                @if (! empty($projectDate))
                    <span
                        class="{{ $isOngoing ? 'bg-jade-lighter text-jade-darker' : 'border-grey-light text-grey-darker border bg-white' }} shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold tracking-wider uppercase"
                    >
                        {{ $projectDate }}
                    </span>
                @endif
            </div>

            <div
                class="text-black-light marker:text-grey-dark space-y-3 text-sm leading-relaxed [&_p]:my-2 [&_ul]:m-0 [&_ul]:ml-4 [&_ul]:space-y-1 [&_ul]:pl-2"
            >
                {{ $slot }}
            </div>
        </div>

        @if (! empty($partnerName) || ! empty($resolvedPartnerLogo) || ! empty($projectLink))
            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                @if (! empty($partnerName) || ! empty($resolvedPartnerLogo))
                    <div
                        class="text-grey-darker flex items-center gap-1.5 text-xs italic"
                    >
                        <span>In partnership with</span>

                        <x-link
                            :href="$resolvedPartnerUrl"
                            class="{{ ! empty($resolvedPartnerUrl) ? 'text-grey-darker hover:text-blue-darkest visited:text-grey-darker' : '' }} inline-flex items-center font-medium"
                        >
                            @if (! empty($resolvedPartnerLogo))
                                @if (str_starts_with($resolvedPartnerLogo, '/img/') || str_starts_with($resolvedPartnerLogo, 'https://'))
                                    <img
                                        src="{{ $resolvedPartnerLogo }}"
                                        alt="{{ $partnerName }}"
                                        class="m-0 h-5 w-auto max-w-24 object-contain"
                                    />
                                @else
                                    <s:partial
                                        :src="'icons/' . $resolvedPartnerLogo"
                                        class="h-5 w-auto"
                                    />
                                    @if (! empty($partnerName))
                                        <span class="sr-only">
                                            {{ $partnerName }}
                                        </span>
                                    @endif
                                @endif
                            @else
                                <span>{{ $partnerName }}</span>
                            @endif
                        </x-link>
                    </div>
                @endif

                @if (! empty($projectLink))
                    <x-link
                        :href="$projectLink"
                        class="text-blue-darker hover:text-blue-darkest visited:text-blue-darker ml-auto inline-flex items-center gap-1 text-sm font-medium no-underline"
                    >
                        <!-- prettier-ignore -->
                        <span class="underline">{{ (string) ($linkLabel ?? '') ?: 'Visit project' }}</span>
                        <span aria-hidden="true">
                            {!! $isExternal ? '&#8599;' : '&rarr;' !!}
                        </span>
                    </x-link>
                @endif
            </div>
        @endif
    </div>
</div>
