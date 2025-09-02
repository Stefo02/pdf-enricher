<?php

use Tests\Fakes\FakeOpenAiClient;
use App\Services\EnrichmentService;

it('returns fake json from api', function () {
    $this->app->bind(EnrichmentService::class, fn () => new EnrichmentService(new FakeOpenAiClient()));

    $response = $this->postJson('/api/enrich-pdfs', [
        'lang' => 'en',
        'dry'  => true,
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'scanned_files',
        'language',
        'results',
    ]);
});