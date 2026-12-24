<?php

use Illuminate\Support\Facades\File;
use Statamic\Facades\AssetContainer;
use Statamic\Facades\Stache;
use Statamic\Facades\User;

function openSettingsPage()
{
    return test()
        ->actingAs(User::make()->id('seo-tester')->email('seo@example.com')->makeSuper())
        ->get(cp_route('alt-seo.index'));
}

function settingsFields($response): \Illuminate\Support\Collection
{
    return collect($response->inertiaProps('blueprint')['tabs'])
        ->flatMap(fn ($tab) => collect($tab['sections'])->flatMap(fn ($section) => $section['fields']))
        ->keyBy('handle');
}

function withoutTheAssetsContainer(): void
{
    $directory = storage_path('framework/testing/only-cdn');

    File::ensureDirectoryExists($directory);
    File::copy(__DIR__.'/../__fixtures__/content/assets/cdn.yaml', $directory.'/cdn.yaml');

    Stache::store('asset-containers')->directory($directory);
    Stache::clear();

    expect(AssetContainer::all()->map->handle()->all())->toBe(['cdn']);
}

it('uses the chosen container for the default social image', function () {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_asset_container' => 'cdn']);

    $field = settingsFields(openSettingsPage()->assertOk())->get('alt_seo_social_image_default');

    expect($field['container'])->toBe('cdn');
});

it('opens on a site that has no container called assets', function () {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_asset_container' => 'cdn']);
    withoutTheAssetsContainer();

    openSettingsPage()->assertOk();
});

it('leaves the default social image out when the container does not exist', function () {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_asset_container' => 'missing']);

    $fields = settingsFields(openSettingsPage()->assertOk());

    expect($fields->has('alt_seo_social_image_default'))->toBeFalse()
        ->and($fields->has('alt_seo_social_title_default'))->toBeTrue();
});
