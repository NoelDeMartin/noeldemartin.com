<?php

test('Link headers', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertHeader('Link');
    expect($response->headers->all('Link'))->toEqual([
        '</llms.txt>; rel="alternate"; type="text/markdown"',
        '</sitemap.xml>; rel="sitemap"',
        '</llms.txt>; rel="describedby"; type="text/markdown"',
        '</blog/rss.xml>; rel="alternate"; type="application/atom+xml"',
        '</now/rss.xml>; rel="alternate"; type="application/atom+xml"',
        '</.well-known/ard.json>; rel="ard"',
        '</.well-known/ard.json>; rel="ai-catalog"',
        '</.well-known/agent-skills/index.json>; rel="agent-skills"',
    ]);
});

test('LLMs.txt', function () {
    $response = $this->get('/llms.txt');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
    $response->assertHeaderMissing('Vary');
    $response->assertSee('# Noel De Martin', false);
    $response->assertSee('## Main Pages', false);
    $response->assertSee('## Blog posts', false);
    $response->assertSee('## Talks & Presentations', false);
    $response->assertSee('## Projects', false);
    $response->assertSee('/blog/starting-something-new.md', false);
    $response->assertSee('/talks/interoperable-serendipity.md', false);
    $response->assertSee('/work-with-me', false);
    $response->assertSee('https://umai.noeldemartin.com', false);
    $response->assertSee('https://soukai.js.org', false);
    $response->assertSee('/projects/geemba.md', false);
});

test('Robots.txt', function () {
    $content = file_get_contents(public_path('robots.txt'));

    expect($content)->toContain('/llms.txt');
    expect($content)->toContain('Content-Signal: search=yes, ai-input=yes, ai-train=yes');
});

test('Agent discovery files', function () {
    $ard = json_decode(file_get_contents(public_path('.well-known/ard.json')), true);
    expect($ard)->toBeArray();
    expect($ard['specVersion'])->toBe('1.0');

    $skillsIndex = json_decode(file_get_contents(public_path('.well-known/agent-skills/index.json')), true);
    expect($skillsIndex)->toBeArray();

    $skill = $skillsIndex['skills'][0];
    $skillContent = file_get_contents(public_path('.well-known/agent-skills/noeldemartin-skills/SKILL.md'));
    expect($skill['digest'])->toBe('sha256:' . hash('sha256', $skillContent));
});

test('Sitemap', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200);
    $response->assertSee('/blog');
    $response->assertSee('/work-with-me');
    $response->assertSee('/projects/geemba');
    $response->assertSee('/slides/interoperable-serendipity');
    $response->assertSee('/tasks/reading-musashi-by-eiji-yoshikawa');
});

test('Blog RSS', function () {
    $response = $this->get('/blog/rss.xml');
    $content = preg_replace('/&lt;code[\s\S]*?&lt;\/code&gt;/', '', (string) $response->getContent());

    $response->assertStatus(200);
    $response->assertSee('<feed xmlns="http://www.w3.org/2005/Atom">', false);
    $response->assertSee('Starting Something New');
    $response->assertSee('Programming Patterns: Self-hosting');
    $response->assertSee('I have been self-hosting for more than a decade');
    $response->assertSee('hey@noeldemartin.com');
    $response->assertDontSee('&lt;aside', false);
    $response->assertDontSee('<aside');
    $response->assertDontSee('{{ partial:components/callout');
    $response->assertDontSee('{{ noparse');
    $response->assertDontSee('{{ /noparse');
    $response->assertDontSee('{{contact.email}}');
    $response->assertDontSee('@{{');
    $this->assertDoesNotMatchRegularExpression('/\{\{.*?\}\}/', $content);
    $this->assertDoesNotMatchRegularExpression('/@\{\{.*?\}\}/', $content);
});

test('Now RSS', function () {
    $response = $this->get('/now/rss.xml');

    $response->assertStatus(200);
    $response->assertSee('<feed xmlns="http://www.w3.org/2005/Atom">', false);
    $response->assertSee('Starting Something New');
    $response->assertSee('2014');
    $response->assertSee('Published');
    $response->assertSee('Started');
    $response->assertSee('Commented');
    $response->assertSee('Completed');
    $response->assertSee('Starting Something New');
    $response->assertSee('Reading Musashi by Eiji Yoshikawa');
    $response->assertSee('Solid Unleashed');
    $response->assertSee('I\'ve wanted to grow vegetables at home for a long time');
    $response->assertDontSee('@{{');
    $response->assertDontSee('{{contact:email}}');
});

test('Health', function () {
    $response = $this->get('/health');

    $response->assertStatus(200);
    $response->assertSee('Everything is OK');
});

test('Podcast feed', function () {
    $response = $this->get('/podcast/feed.xml');

    $response->assertStatus(200);
    $response->assertSee('Umai Development Journal');
});

test('Home SEO', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('<title>Noel De Martin</title>', false);
    $response->assertSee('In this website you\'ll find information about me', false);
    $response->assertSee('<meta property="og:site_name" content="Noel De Martin">', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('<meta name="twitter:card" content="summary">', false);
    $response->assertSee('<script type="application/ld+json">', false);
    $response->assertSee('"@type":"AboutPage"', false);
    $response->assertSee('"@type":"Blog"', false);
    $response->assertSee('"@type":"Person"', false);
});

test('Talk slides SEO', function () {
    $response = $this->get('/slides/interoperable-serendipity');

    $response->assertStatus(200);
    $response->assertSee('<title>Interoperable Serendipity | Noel De Martin</title>', false);
    $response->assertSee('I talk about Interoperable Serendipity', false);
    $response->assertSee('"@type":"PresentationDigitalDocument"', false);
});

test('Blog SEO', function () {
    $response = $this->get('/blog');

    $response->assertStatus(200);
    $response->assertSee('<title>Blog | Noel De Martin</title>', false);
    $response->assertSee('Noel De Martin\'s blog on software', false);
    $response->assertSee('<meta property="og:site_name" content="Noel De Martin">', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('<meta name="twitter:card" content="summary">', false);
    $response->assertSee('<script type="application/ld+json">', false);
    $response->assertSee('"@type":"Article"', false);
});

test('Blog post SEO', function () {
    $response = $this->get('/blog/starting-something-new');

    $response->assertStatus(200);
    $response->assertSee('<title>Starting Something New | Noel De Martin</title>', false);
    $response->assertSee('There is a feeling I enjoy a lot', false);
    $response->assertSee('<meta property="og:type" content="article">', false);
    $response->assertSee('"@type":"Article"', false);
});

test('Now SEO', function () {
    $response = $this->get('/now');

    $response->assertStatus(200);
    $response->assertSee('<title>What I\'m doing now | Noel De Martin</title>', false);
    $response->assertSee('A page where you can find out what I\'m up to now', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('"@type":"WebPage"', false);
});

test('Task comments SEO', function () {
    $response = $this->get('/tasks/reading-musashi-by-eiji-yoshikawa');

    $response->assertStatus(200);
    $response->assertSee('<title>Reading Musashi by Eiji Yoshikawa | Noel De Martin</title>', false);
    $response->assertSee('I first heard about this book on Jocko Willink\'s podcast', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('"@type":"Action"', false);
    $response->assertSee('"actionStatus":"https:\/\/schema.org\/CompletedActionStatus"', false);
});

test('Work with me SEO', function () {
    $response = $this->get('/work-with-me');

    $response->assertStatus(200);
    $response->assertSee('<title>Work with me | Noel De Martin</title>', false);
    $response->assertSee('How to work with Noel De Martin.', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('"@type":"WebPage"', false);
});
