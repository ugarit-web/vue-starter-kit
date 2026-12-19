<?php

/**
 * Pest bindings for the LevantC I18n module.
 *
 * Loaded by the host platform test runner (see platform phpunit.xml).
 */

use Ugarit\Artifacts\I18n\Tests\TestCase;

pest()->extend(TestCase::class)->in(__DIR__);
