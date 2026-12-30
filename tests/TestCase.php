<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected const API = 'https://whatsapp-api.test';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::preventStrayRequests();

        config([
            'whatsapp.driver' => 'http',
            'whatsapp.http.url' => self::API,
            'whatsapp.http.key' => 'test-key',
        ]);
    }
}
