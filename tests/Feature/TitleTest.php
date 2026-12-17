<?php

use AltDesign\AltSeo\Tags\AltSeo;
use Statamic\Facades\Site;

beforeEach(function () {
    Site::setSites([
        'default' => ['name' => 'Harbour Sailing', 'url' => '/', 'locale' => 'en_GB'],
    ]);
});

function seoTagFor(array $context): AltSeo
{
    return (new AltSeo)->setContext(array_merge(['site' => Site::default()], $context));
}

it('adds the site name to a page title that does not contain it', function () {
    expect(seoTagFor(['title' => 'Charter a yacht'])->getTitle())
        ->toBe('Charter a yacht | Harbour Sailing');
});

it('leaves the site name off a page title that already contains it', function (string $title) {
    expect(seoTagFor(['title' => $title])->getTitle())->toBe($title);
})->with([
    'same case' => 'Summer regatta with Harbour Sailing',
    'different case' => 'Sailing with harbour sailing',
]);

it('shares a page with no social title under its SEO title', function () {
    $tag = seoTagFor(['title' => 'Home', 'alt_seo_meta_title' => 'Yacht charter in the Mediterranean']);

    expect($tag->getSocialTitle())->toBe('Yacht charter in the Mediterranean');
});

it('shares a page with no social or SEO title under its title and the site name', function () {
    expect(seoTagFor(['title' => 'Charter a yacht'])->getSocialTitle())
        ->toBe('Charter a yacht | Harbour Sailing');
});

it('leaves the site name off a share title that already contains it', function () {
    $title = 'Summer regatta with Harbour Sailing';

    expect(seoTagFor(['title' => $title])->getSocialTitle())->toBe($title);
});

it('still prefers the social title and its default over the SEO title', function () {
    $this->writeSettings(['alt_seo_social_title_default' => '{title} on {site_name}']);

    $withDefault = seoTagFor(['title' => 'Home', 'alt_seo_meta_title' => 'Yacht charter']);
    $withOwn = seoTagFor(['title' => 'Home', 'alt_seo_meta_title' => 'Yacht charter', 'alt_seo_social_title' => 'Come sailing']);

    expect($withDefault->getSocialTitle())->toBe('Home on Harbour Sailing')
        ->and($withOwn->getSocialTitle())->toBe('Come sailing');
});
