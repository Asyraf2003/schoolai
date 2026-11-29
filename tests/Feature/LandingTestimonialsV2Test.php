<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders one localized testimonial wall after Gallery and before Stories', function (string $locale): void {
    $response = $this->withSession(['locale' => $locale])->get(route('home'));

    $response->assertOk()->assertSee(__('testimonials.title'))->assertSee(__('testimonials.description'));
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $dom = new DOMXPath($document);
    expect($dom->query('//*[@data-testimonials]')->length)->toBe(1);
    expect($dom->query('//*[@data-gallery]/following-sibling::*[1][@data-testimonials]')->length)->toBe(1);
    expect($dom->query('//*[@data-testimonials]/following-sibling::*[1][@data-stories]')->length)->toBe(1);
    expect($dom->query('//*[main/*[last()][@data-stories]]/main/following-sibling::*[1][@data-footer-v2]')->length)->toBe(1);
    expect($dom->query('//*[@data-testimonials][@aria-labelledby="testimonials-title"]//h2[@id="testimonials-title"]')->length)->toBe(1);
    expect($dom->query('//*[@data-testimonials]/descendant::header[1]/p[@class="sr-only"]')->length)->toBe(1);
    expect($dom->query('//*[@data-testimonials-wall]/*[@data-testimonials-row][@aria-label]')->length)->toBe(3);
    expect($dom->query('(//*[@data-testimonials-row])[1]/*[@data-testimonials-track]/article[.//blockquote/p]')->length)->toBe(7);
    expect($dom->query('(//*[@data-testimonials-row])[2]/*[@data-testimonials-track]/article[.//blockquote/p]')->length)->toBe(7);
    expect($dom->query('(//*[@data-testimonials-row])[3]/*[@data-testimonials-track]/article[.//blockquote/p]')->length)->toBe(7);
    expect($dom->query('//*[@data-testimonials-wall]//img[@loading="lazy"][@width="40"][@height="40"][@alt=""]')->length)->toBe(21);
    $links = $dom->query('//*[@data-testimonials]//*[@data-testimonial-link]');
    expect($links->length)->toBe(21);
    foreach ($links as $link) {
        expect($link->getAttribute('href'))->toStartWith('https://www.instagram.com/');
    }

    $avatarFiles = [
        1 => 'rahardian', 2 => 'alqarana', 3 => 'wulan', 4 => 'heydar', 5 => 'zetira',
        7 => 'devira', 9 => 'dewikartika', 10 => 'ghea', 12 => 'maylina',
    ];
    foreach (trans('testimonials.rows', [], 'id') as $index => $row) {
        $cards = $dom->query('(//*[@data-testimonials-row])['.($index + 1).']//*[@data-testimonial-card]');
        foreach ($row['cards'] as $position => $card) {
            $rendered = $cards->item($position);

            $avatarFile = $avatarFiles[$card['code']] ?? 'cwe';
            expect($dom->evaluate('string(.//img/@src)', $rendered))
                ->toBe(config('media.public_url').'/site/testimonials/'.$avatarFile.'-v1.webp');
            expect($dom->evaluate('string(.//bdi)', $rendered))->toBe($card['name']);
            expect($dom->evaluate('string(.//blockquote[@lang="id"][@dir="ltr"]/p)', $rendered))->toBe($card['quote']);
            expect($dom->evaluate('string(.//*[@data-testimonial-link]/@href)', $rendered))->toBe($card['source_url']);

            $buttons = $dom->query('.//blockquote/following-sibling::button[@data-testimonial-translate]', $rendered);
            expect($buttons->length)->toBe($locale === 'id' ? 0 : 1);
            if ($locale !== 'id') {
                $button = $buttons->item(0);
                expect($button->hasAttribute('hidden'))->toBeTrue();
                expect($button->textContent)->toBe(__('testimonials.translate'));
                expect($button->getAttribute('data-testimonial-translate'))
                    ->toBe(__('testimonials.translations.'.$card['code']));
            }
        }
    }
    $response->assertSee(__('testimonials.source_types.story'))
        ->assertSee(__('testimonials.source_types.reel'));
})->with(['id', 'en', 'ar']);

it('renders native links and source labels only for supported Instagram URLs', function (): void {
    $cards = trans('testimonials.rows', [], 'id')[0]['cards'];
    $sources = [
        ['story', 'https://www.instagram.com/s/aGlnaGxpZ2h0OjE3OTE4MTQ0NDgzNjc0NTAx?story_media_id=2923425447761219628_4478400237&lqvp=emszbnpqNTFmNG54'],
        ['comment', 'https://instagram.com/p/TEST_FIXTURE/?comment_id=4321'],
        ['story', 'https://instagram.com.evil.example/stories/test_fixture/1234/'],
        ['comment', 'javascript:alert(1)'],
        ['story', 'https://instagram.com/'],
        ['comment', 'https://fake@instagram.com/p/TEST_FIXTURE/'],
        ['reel', null],
    ];
    foreach ($sources as $index => [$type, $url]) {
        $cards[$index]['source_type'] = $type;
        $cards[$index]['source_url'] = $url;
    }
    app('translator')->addLines(['testimonials.rows.0.cards' => $cards], 'id');
    app('translator')->addLines(['testimonials.rows.1.cards' => []], 'id');
    app('translator')->addLines(['testimonials.rows.2.cards' => []], 'id');

    $response = $this->withSession(['locale' => 'en'])->get(route('home'))->assertOk();
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $links = (new DOMXPath($document))->query('//*[@data-testimonial-link]');
    expect($links->length)->toBe(2);
    foreach (array_slice($sources, 0, 2) as $index => [$type, $url]) {
        $link = $links->item($index);
        expect($link->getAttribute('href'))->toBe($url);
        expect($link->getAttribute('aria-label'))->toContain($cards[$index]['name']);
        expect($link->parentNode->textContent)->toContain(__('testimonials.source_types.'.$type));
    }
});
