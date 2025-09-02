<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Support\Arr;
use RuntimeException;

class EnrichmentService
{
    public function __construct(private ?ClientInterface $http = null) {}

    /**
     * Sends the PDF text to OpenAI and returns a structured JSON as an array.
     */
    public function enrich(string $plainText, string $lang = 'en'): array
    {
        $http = $this->http ?: new Client([
            'base_uri' => config('openai.base_url'),
            'timeout'  => 60,
        ]);

        $payload = [
            'model' => config('openai.model', 'gpt-4o-mini'),
            'temperature' => config('openai.temperature', 0.2),

            // Forcing the JSON output
            'response_format' => [ 'type' => 'json_object' ],

            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are a product content enrichment assistant. Reply ONLY with a JSON object. No prose, no markdown, no code fences."
                ],
                [
                    'role' => 'user',
                    'content' => $this->buildPrompt($lang, $plainText),
                ],
            ],
        ];

        $res = $http->request('POST', 'chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer '.config('openai.api_key'),
                'Content-Type'  => 'application/json',
            ],
            'json' => $payload,
        ]);

        $json = json_decode((string) $res->getBody(), true, flags: JSON_THROW_ON_ERROR);
        $content = Arr::get($json, 'choices.0.message.content');

        if (!is_string($content)) {
            throw new RuntimeException('Empty response from OpenAI.');
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            throw new RuntimeException('OpenAI did not return valid JSON.');
        }

        $this->assertValid($data);

        return $data;
    }

    private function buildPrompt(string $lang, string $plainText): string
    {
        return <<<PROMPT
            Language: {$lang}
            Given the following product PDF text, extract and enrich structured product data.
            Return ONLY a JSON object with this exact shape:

                {
                    "language": "{$lang}",
                    "product": {
                    "title": "string",
                    "short_description": "string (<= 200 chars)",
                    "description": "string (<= 1200 chars)"
                },
                    "attributes": [ {"name":"string","value":"string"} ],
                    "features": ["string", "string"]
                }

                    Constraints:
                    - No markdown, no backticks, no explanations.
                    - Enforce the length limits strictly.
                    - Infer a clear, accurate product title.

                    PDF_TEXT:
                    \"\"\"
            {$plainText}
                    \"\"\"
            PROMPT;
    }

    /**
     * Checking if the received JSON contains all the necessary fields
     */
    private function assertValid(array $data): void
    {
        foreach (['language','product','attributes','features'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new RuntimeException("Missing key: {$key}");
            }
        }

        foreach (['title','short_description','description'] as $k) {
            if (!isset($data['product'][$k]) || !is_string($data['product'][$k])) {
                throw new RuntimeException("Invalid product.{$k}");
            }
        }

        if (mb_strlen($data['product']['short_description']) > 200) {
            throw new RuntimeException('short_description > 200');
        }
        if (mb_strlen($data['product']['description']) > 1200) {
            throw new RuntimeException('description > 1200');
        }

        if (!is_array($data['attributes']) || !is_array($data['features'])) {
            throw new RuntimeException('attributes/features must be arrays');
        }

        foreach ($data['attributes'] as $i => $attr) {
            if (!is_array($attr) || !isset($attr['name'], $attr['value'])) {
                throw new RuntimeException("Invalid attribute at index {$i}");
            }
        }
    }
}
