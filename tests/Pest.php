<?php

use AltDesign\AltSeo\Tests\EloquentTestCase;
use AltDesign\AltSeo\Tests\TestCase;

uses(TestCase::class)->in('Feature');
uses(EloquentTestCase::class)->in('Eloquent');

/** Skips a test on Statamic 4 and 5, which have no addon settings and keep the old content file. */
function onStatamic6(): void
{
    if (! \AltDesign\AltSeo\Helpers\Data::addonSettingsSupported()) {
        test()->markTestSkipped('Statamic 6 and up only.');
    }
}
