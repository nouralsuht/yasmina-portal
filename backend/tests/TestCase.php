<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // RefreshDatabase can drop tables. Check the active database first.
        if (!$app->environment('testing')
            || $app['db']->connection()->selectOne('SELECT DATABASE() AS db')->db !== 'yasmina_portal_testing') {
            throw new \RuntimeException('Tests require yasmina_portal_testing. Clear the Laravel config cache.');
        }

        return $app;
    }
}
