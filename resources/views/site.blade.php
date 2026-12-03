@extends('layout')

@section('main')
    <article>
        @if ($show_title)
            <h1>{{ $title }}</h1>
        @endif

        @antlers
            {{ content | wrap_emoji }}
        @endantlers

        <x-button
            variant="dark"
            size="sm"
            href="https://github.com/noeldemartin/noeldemartin.com"
            target="_blank"
        >
            <s:partial src="icons/github" class="size-4 fill-current" />
            <span>Open in GitHub</span>
        </x-button>
    </article>
@endsection
