<?php

use AltDesign\AltSeo\Helpers\Data;
use AltDesign\AltSeo\UpdateScripts\CopySettingsToResources;
use Statamic\Facades\User;
use Statamic\Facades\YAML;

// Statamic 6 has addon settings; 4 and 5 do not, and carry on with the old content file.
function onStatamic6(): void
{
    if (! Data::addonSettingsSupported()) {
        test()->markTestSkipped('Statamic 6 and up only.');
    }
}

function saveThroughControlPanel(array $values)
{
    return test()
        ->actingAs(User::make()->id('seo-tester')->email('seo@example.com')->makeSuper())
        ->post(cp_route('alt-seo.update'), $values);
}

it('reads the settings from resources/addons', function () {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_meta_title_default' => 'From addon settings']);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('From addon settings');
});

it('falls back to the old content file while the site has no addon settings', function () {
    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('From the old file');
});

it('has no settings at all on a fresh install', function () {
    expect((new Data('settings'))->all())->toBe([]);
});

it('prefers addon settings over the old content file', function () {
    onStatamic6();

    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);
    $this->writeAddonSettings(['alt_seo_meta_title_default' => 'From addon settings']);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('From addon settings');
});

it('gives back title templates and Antlers-looking text exactly as saved', function (string $text) {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_meta_description_default' => $text]);

    expect((new Data('settings'))->get('alt_seo_meta_description_default'))->toBe($text);
})->with([
    'a title template' => '{title} | {site_name}',
    'a variable' => 'Call {{ config:app:name }} today',
    'an unclosed tag' => 'Prices from {{ 20',
    'a tag Antlers cannot run' => '{{ if }}',
]);

it('turns away text Statamic could not save, against its field, and keeps what was there', function () {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_meta_title_default' => 'Kept']);

    saveThroughControlPanel([
        'alt_seo_meta_title_default' => 'Fine',
        'alt_seo_meta_description_default' => 'Prices from {{ 20',
    ])->assertSessionHasErrors(['alt_seo_meta_description_default'])
        ->assertSessionDoesntHaveErrors(['alt_seo_meta_title_default']);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('Kept');
});

it('saves from the control panel into resources/addons and leaves the old file alone', function () {
    onStatamic6();

    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);
    $before = file_get_contents($this->legacySettingsPath());

    saveThroughControlPanel(['alt_seo_meta_title_default' => '{title} | Saved'])->assertOk();

    expect(YAML::file($this->addonSettingsPath())->parse()['alt_seo_meta_title_default'])->toBe('{title} | Saved')
        ->and(file_get_contents($this->legacySettingsPath()))->toBe($before)
        ->and((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('{title} | Saved');
});

it('reads a save back within the same request', function () {
    onStatamic6();

    $this->writeAddonSettings(['alt_seo_meta_title_default' => 'Before']);

    $data = new Data('settings');
    expect($data->get('alt_seo_meta_title_default'))->toBe('Before');

    $data->setAll(['alt_seo_meta_title_default' => 'After']);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('After');
});

it('does not bring the old values back when every field is cleared', function () {
    onStatamic6();

    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);

    saveThroughControlPanel(['alt_seo_meta_title_default' => ''])->assertOk();

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBeEmpty();
});

it('copies the old settings file to resources/addons when a site updates', function () {
    onStatamic6();

    $this->writeSettings(['alt_seo_meta_title_default' => '{title} | Copied']);

    (new CopySettingsToResources('alt-design/alt-seo'))->update();

    expect(file_get_contents($this->addonSettingsPath()))->toBe(file_get_contents($this->legacySettingsPath()))
        ->and(file_exists($this->legacySettingsPath()))->toBeTrue();
});

it('never overwrites addon settings that already exist when a site updates', function () {
    onStatamic6();

    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);
    $this->writeAddonSettings(['alt_seo_meta_title_default' => 'Already here']);

    (new CopySettingsToResources('alt-design/alt-seo'))->update();

    expect(YAML::file($this->addonSettingsPath())->parse()['alt_seo_meta_title_default'])->toBe('Already here');
});

it('does nothing on update when the site has no old settings file', function () {
    (new CopySettingsToResources('alt-design/alt-seo'))->update();

    expect(file_exists($this->addonSettingsPath()))->toBeFalse();
});

it('carries on saving to the old content file on Statamic 4 and 5', function () {
    if (Data::addonSettingsSupported()) {
        $this->markTestSkipped('Statamic 4 and 5 only.');
    }

    $this->writeSettings(['alt_seo_meta_title_default' => 'Before']);

    saveThroughControlPanel(['alt_seo_meta_title_default' => '{title} | Saved']);

    expect(YAML::file($this->legacySettingsPath())->parse()['alt_seo_meta_title_default'])->toBe('{title} | Saved')
        ->and(file_exists($this->addonSettingsPath()))->toBeFalse()
        ->and((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('{title} | Saved');
});

it('does not ask to run the update script before Statamic 6', function () {
    if (Data::addonSettingsSupported()) {
        $this->markTestSkipped('Statamic 4 and 5 only.');
    }

    expect((new CopySettingsToResources('alt-design/alt-seo'))->shouldUpdate('1.7.0', '1.6.0'))->toBeFalse();
});
