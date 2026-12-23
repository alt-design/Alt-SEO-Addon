<?php

use AltDesign\AltSeo\Helpers\Data;
use Illuminate\Support\Facades\File;
use Statamic\Fields\Blueprint;
use Statamic\Fields\BlueprintRepository;

afterEach(fn () => File::deleteDirectory(storage_path('other-addon')));

/**
 * Another addon's own blueprint, also in a file called settings.yaml, loaded from its own folder.
 */
function otherAddonSettingsBlueprint(): Blueprint
{
    $directory = storage_path('other-addon/blueprints');

    File::ensureDirectoryExists($directory);
    File::put($directory.'/settings.yaml', "tabs:\n  main:\n    sections:\n      -\n        fields:\n          -\n            handle: other_field\n            field:\n              type: text\n");

    return (new BlueprintRepository)->setDirectory($directory)->find('settings');
}

it('keeps its own fields when another addon has loaded a settings blueprint first', function () {
    otherAddonSettingsBlueprint()->fields();

    $fields = (new Data('settings'))->getBlueprint(true)->fields()->all();

    expect($fields->has('alt_seo_meta_title_default'))->toBeTrue()
        ->and($fields->has('other_field'))->toBeFalse();
});

it('leaves another addon its own settings blueprint after loading ours', function () {
    (new Data('settings'))->getBlueprint(true)->fields();

    expect(otherAddonSettingsBlueprint()->fields()->all()->keys()->all())->toBe(['other_field']);
});
