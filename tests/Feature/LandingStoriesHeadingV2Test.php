<?php

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the V2 Stories heading and four latest database articles in section order', function (string $locale, string $heading, array $lines): void {
    foreach (range(1, 4) as $index) {
        Article::create(['title_id' => 'Cerita '.$index, 'title_en' => 'Story '.$index, 'title_ar' => 'قصة '.$index,
            'description_id' => 'Deskripsi sekolah '.$index, 'content_id' => '<p>Isi</p>',
            'cover_url' => config('media.static.school_life.labit')]);
    }
    $response = $this->withSession(['locale' => $locale])->get(route('home'));
    $response->assertOk()->assertSeeHtmlInOrder(['id="testimoni"', 'id="artikel"', 'id="kontak"']);
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    $headingLines = $xpath->query('//*[@data-stories-heading-line][@aria-hidden="true"]');
    expect($xpath->query('//*[@id="stories-title"]')->item(0)?->getAttribute('aria-label'))->toBe($heading)
        ->and($headingLines->length)->toBe(2)
        ->and(array_map(fn ($node) => $node->textContent, iterator_to_array($headingLines)))->toBe($lines)
        ->and($xpath->query('//*[@data-stories-feature]')->length)->toBe(4)
        ->and($xpath->query('//*[@data-stories-feature]//img[@data-stories-poster]')->length)->toBe(4)
        ->and($xpath->query('//*[@data-stories-feature]//video')->length)->toBe(0)
        ->and($xpath->query('//*[@data-stories-feature]//h3/a')->length)->toBe(4);
})->with([
    'id' => ['id', 'Cerita & Wawasan', ['Cerita &', 'Wawasan']],
    'en' => ['en', 'Stories & Insights', ['Stories &', 'Insights']],
    'ar' => ['ar', 'قصص ورؤى', ['قصص', 'ورؤى']],
]);

it('updates Stories from CRUD records and removes deleted articles without dummy fallback', function (): void {
    $article = Article::create(['title_id' => 'Artikel dari database', 'content_id' => '<p>Isi</p>']);
    $this->withSession(['locale' => 'id'])->get(route('home'))->assertSee('Artikel dari database')->assertSee(route('artikel'), false);
    $article->update(['title_id' => 'Judul berubah']);
    $this->get(route('home'))->assertSee('Judul berubah')->assertDontSee('Artikel dari database');
    $article->delete();
    $response = $this->get(route('home'))->assertDontSee('Judul berubah');
    expect($response->viewData('articles'))->toHaveCount(0);
});
