@extends('layout', ['minimal' => true])

@php
    $email = sglobal('contact.email');
    $contactUrl = "mailto:{$email}?subject=Consulting";
@endphp

@section('main')
    <article class="space-y-12 pb-8">
        <header class="space-y-6">
            <div>
                <h1>{{ $title }}</h1>

                <div>
                    @antlers
                        {{ content | wrap_emoji }}
                    @endantlers
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <x-button :href="$contactUrl">
                    <s:partial src="icons/email" class="size-4 fill-current" />
                    <span>Get in touch</span>
                </x-button>

                <a
                    href="#faqs"
                    data-turbo="false"
                    class="text-blue-darker hover:text-blue-darkest visited:text-blue-darker text-sm"
                >
                    Read the FAQs
                </a>
            </div>
        </header>

        <section id="work" aria-labelledby="work-heading" class="scroll-mt-8">
            <h2
                id="work-heading"
                class="text-blue-darkest mt-0 mb-1.5 text-2xl font-bold"
            >
                Work
            </h2>

            <div class="space-y-4">
                <s:collection from="consulting-projects">
                    <x-consulting-project-card
                        :id="$id"
                        :slug="$slug"
                        :title="$title"
                        :client="$client"
                        :client-url="$client_url"
                        :link="$link"
                        :link-label="$link_label"
                        :logo="$logo"
                        :logo-classes="$logo_classes"
                        :screenshot="$screenshot"
                        :date="$date"
                        :partner="$partner"
                        :partner-url="$partner_url"
                        :partner-logo="$partner_logo"
                    >
                        @antlers
                            {{ content }}
                        @endantlers
                    </x-consulting-project-card>
                </s:collection>
            </div>

            <p class="mt-4 mb-0 text-sm">
                <a
                    href="{{ route('cv') }}"
                    class="text-blue-darker hover:text-blue-darkest visited:text-blue-darker inline-flex items-center gap-1 font-medium no-underline"
                >
                    <span class="underline">See previous experience</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </p>
        </section>

        <section id="faqs" aria-labelledby="faqs-heading" class="scroll-mt-8">
            <h2
                id="faqs-heading"
                class="text-blue-darkest mt-0 mb-5 text-2xl font-bold"
            >
                FAQs
            </h2>

            <div class="space-y-3">
                <s:collection from="consulting-faqs">
                    <x-consulting-faq
                        :id="$id"
                        :slug="$slug"
                        :title="$title"
                    >
                        @antlers
                            {{ content | wrap_emoji }}
                        @endantlers
                    </x-consulting-faq>
                </s:collection>
            </div>
        </section>
    </article>
@endsection
