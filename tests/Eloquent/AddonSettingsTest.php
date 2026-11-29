<?php

use AltDesign\AltSeo\Helpers\Data;
use Statamic\Eloquent\AddonSettings\AddonSettingsModel;
use Statamic\Facades\User;

it('stores addon settings in the database on this site', function () {
    expect(app(\Statamic\Contracts\Addons\SettingsRepository::class))
        ->toBeInstanceOf(\Statamic\Eloquent\AddonSettings\AddonSettingsRepository::class);
});

it('reads the settings from the database', function () {
    AddonSettingsModel::create(['addon' => 'alt-design/alt-seo', 'settings' => ['alt_seo_meta_title_default' => '{title} | Database']]);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('{title} | Database');
});

it('falls back to the old content file while the database has no row', function () {
    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('From the old file');
});

it('saves from the control panel into the database, not to disk', function () {
    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);

    $this->actingAs(User::make()->id('seo-tester')->email('seo@example.com')->makeSuper())
        ->post(cp_route('alt-seo.update'), ['alt_seo_meta_title_default' => '{title} | Saved'])
        ->assertOk();

    expect(AddonSettingsModel::find('alt-design/alt-seo')->settings['alt_seo_meta_title_default'])->toBe('{title} | Saved')
        ->and(file_exists($this->addonSettingsPath()))->toBeFalse()
        ->and((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('{title} | Saved');
});

it('does not bring the old values back when every field is cleared', function () {
    $this->writeSettings(['alt_seo_meta_title_default' => 'From the old file']);

    $this->actingAs(User::make()->id('seo-tester')->email('seo@example.com')->makeSuper())
        ->post(cp_route('alt-seo.update'), ['alt_seo_meta_title_default' => ''])
        ->assertOk();

    expect(AddonSettingsModel::find('alt-design/alt-seo'))->not->toBeNull()
        ->and((new Data('settings'))->get('alt_seo_meta_title_default'))->toBeEmpty();
});

it('takes the committed resources/addons file into the database with the driver\'s import command', function () {
    $this->writeAddonSettings(['alt_seo_meta_title_default' => '{title} | Imported']);

    $this->artisan('statamic:eloquent:import-addon-settings')->assertExitCode(0);
    unlink($this->addonSettingsPath());

    // The command reads through the file repository and leaves it bound, which only matters
    // here because the test carries on in the same process. Put the site's own back.
    \Statamic\Statamic::repository(
        \Statamic\Contracts\Addons\SettingsRepository::class,
        \Statamic\Eloquent\AddonSettings\AddonSettingsRepository::class
    );
    app()->forgetInstance(Data::BINDING);

    expect((new Data('settings'))->get('alt_seo_meta_title_default'))->toBe('{title} | Imported');
});
