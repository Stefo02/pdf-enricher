<?php

use Tests\Fakes\FakeOpenAiClient;
use App\Services\EnrichmentService;

it('runs the command successfully with fake json', function () {
    $this->app->bind(EnrichmentService::class, fn () => new EnrichmentService(new FakeOpenAiClient()));

    $this->artisan('products:enrich-pdfs --lang=en --dry')
         ->assertExitCode(0);
});