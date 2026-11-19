<?php

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Inline\Link;
use League\CommonMark\Extension\DefaultAttributes\DefaultAttributesExtension;
use Statamic\Facades\Entry;
use Statamic\Facades\GlobalSet;
use Statamic\Facades\Markdown;
use Statamic\Globals\GlobalSet as GlobalSetModel;
use Statamic\Globals\Variables;
use Statamic\Statamic;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

if (! function_exists('sroute')) {

    /**
     * @param  string[]|string  $parameters
     */
    function sroute(string $name, array|string $parameters = [], bool $absolute = true)
    {
        $entry = empty($parameters) ? Entry::find($name) : null;

        if (is_null($entry)) {
            $path = '/' . implode('/', array_merge([$name], Arr::wrap($parameters)));
            $entry = Entry::findByUri($path);
        }

        if (is_null($entry)) {
            throw new RouteNotFoundException("Statamic Route [{$name}] not found.");
        }

        if ($absolute) {
            return strval(Statamic::tag('link')->to($entry->url())->absolute(true));
        }

        return $entry->url();
    }

}

if (! function_exists('sglobal')) {

    function sglobal(string $key)
    {
        [$namespace, $key] = explode('.', $key);
        $set = GlobalSet::findByHandle($namespace);

        if (is_null($set)) {
            throw new Exception("Statamic Global [{$key}] not found.");
        }

        $variables = $set->inCurrentSite();

        if (is_null($variables)) {
            throw new Exception("Statamic Global [{$key}] not found.");
        }

        if (! $variables->has($key)) {
            throw new Exception("Statamic Global [{$key}] not found.");
        }

        return $variables->get($key);
    }

}

if (! function_exists('parse_landmarks')) {

    function _parse_html_headings(string $html): array
    {
        preg_match_all('/<h(\d) id="([^"]+)"[^>]*>(.+?)<\/h\d>/sm', $html, $matches);

        return array_map(
            fn ($_, $level, $anchor, string $title): stdClass => (object) [
                'title' => trim(_remove_anchor_from_title($title)),
                'anchor' => "#{$anchor}",
                'level' => intval($level),
            ],
            ...$matches
        );
    }

    function _remove_anchor_from_title(string $title): string
    {
        return preg_replace('/<a href="#[^"]+"[^>]*>(.*?)<\/a>/sm', '$1', $title);
    }

    function _create_ancestor_landmark($previousLandmark, $header)
    {
        while ($previousLandmark->level !== $header->level) {
            $previousLandmark = $previousLandmark->parent;
        }

        $landmark = (object) [
            'level' => $header->level,
            'title' => $header->title,
            'anchor' => $header->anchor,
            'parent' => $previousLandmark->parent,
            'children' => [],
        ];

        return tap($landmark, function ($landmark) use ($previousLandmark): void {
            $previousLandmark->parent->children[] = $landmark;
        });
    }

    function _create_descendant_landmark($previousLandmark, $header)
    {
        while ($previousLandmark->level !== $header->level - 1) {
            $childLandmark = (object) [
                'level' => $previousLandmark->level + 1,
                'parent' => $previousLandmark,
                'children' => [],
            ];

            $previousLandmark->children[] = $childLandmark;
            $previousLandmark = $childLandmark;
        }

        $landmark = (object) [
            'level' => $header->level,
            'title' => $header->title,
            'anchor' => $header->anchor,
            'parent' => $previousLandmark,
            'children' => [],
        ];

        return tap($landmark, function ($landmark) use ($previousLandmark): void {
            $previousLandmark->children[] = $landmark;
        });
    }

    function _clean_landmark_tree($landmark)
    {
        while ($landmark->level !== 1) {
            $landmark = $landmark->parent;
        }

        _clean_landmark($landmark);

        return $landmark;
    }

    function _clean_landmark($landmark): void
    {
        unset($landmark->parent);

        if (empty($landmark->children)) {
            unset($landmark->children);
        } else {
            array_map(_clean_landmark(...), $landmark->children);
        }
    }

    /**
     * @return array<Landmark>
     */
    function parse_landmarks(string $html): array
    {
        $headings = _parse_html_headings($html);
        $currentLandmark = (object) [
            'level' => 1,
            'children' => [],
        ];

        foreach ($headings as $heading) {
            $currentLandmark = $currentLandmark->level >= $heading->level
                ? _create_ancestor_landmark($currentLandmark, $heading)
                : _create_descendant_landmark($currentLandmark, $heading);
        }

        return _clean_landmark_tree($currentLandmark)->children ?? [];
    }

}

if (! function_exists('antlers_icon')) {
    function antlers_icon(string $name, string $class = '', array $attrs = []): string
    {
        $attrsString = "class=\"{$class}\"";

        foreach ($attrs as $attr => $value) {
            $attrsString .= " {$attr}=\"{$value}\"";
        }

        return str_replace('class="{{ class ?? \'\' }}"', $attrsString, file_get_contents(resource_path("views/icons/{$name}.antlers.html")));
    }
}

if (! function_exists('carbon')) {

    function carbon(string $date): Carbon
    {
        return new Carbon($date);
    }

}

if (! function_exists('inline_markdown')) {

    function inline_markdown(string $content): string
    {
        return Str::inlineMarkdown($content, [
            'default_attributes' => [
                Link::class => [
                    'target' => '_blank',
                    'rel' => 'noopener noreferrer',
                ],
            ],
        ], [new DefaultAttributesExtension]);
    }

}

if (! function_exists('clean_markdown')) {

    function clean_markdown(string $content): string
    {
        $contact = GlobalSet::findByHandle('contact');
        $contactSite = $contact instanceof GlobalSetModel ? $contact->inDefaultSite() : null;
        $email = $contactSite instanceof Variables ? $contactSite->get('email') : null;
        $contactEmail = is_string($email) ? $email : config()->string('mail.from.address', 'hey@noeldemartin.com');

        $content = str_replace(
            ['{{contact.email}}', '{{contact:email}}'],
            $contactEmail,
            $content,
        );

        $content = str_replace(
            ["{{ noparse }}\n", '{{ noparse }}', "{{ /noparse }}\n", '{{ /noparse }}'],
            '',
            $content,
        );

        $content = str_replace('@{{', '{{', $content);

        $content = preg_replace('/\{\{\s*partial[:\s][^}]+\/\}\}/', '', $content) ?? $content;

        return preg_replace('/\{\{\s*partial[:\s][^}]+\}\}[\s\S]*?\{\{\s*\/partial:[^}]+\}\}/', '', $content) ?? $content;
    }

}

if (! function_exists('clean_entry_html')) {

    function clean_entry_html(\Statamic\Entries\Entry $entry): string
    {
        $content = $entry->value('content') ?? $entry->get('content');

        if (! is_string($content) || $content === '') {
            return '';
        }

        $cleaned = clean_markdown($content);

        return (string) Markdown::parse($cleaned);
    }

}

if (! function_exists('is_secondary_fatal_error')) {

    /**
     * Check if the error is a secondary fatal error when Laravel tries to render a 500
     * response for exceptions thrown post-response (e.g. after fastcgi_finish_request()).
     *
     * See https://github.com/symfony/symfony/issues/60603
     * See https://github.com/laravel/framework/issues/55894
     */
    function is_secondary_fatal_error(Throwable $e): bool
    {
        do {
            if (
                str_contains($e->getMessage(), 'Cannot modify header information - headers already sent')
                && str_contains($e->getMessage(), 'Response.php')
            ) {
                return true;
            }
        } while ($e = $e->getPrevious());

        return false;
    }

}
