<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OpenAI API configuration
    |--------------------------------------------------------------------------
    */

    // API key (retrieved from the .env file)
    'api_key' => env('OPENAI_API_KEY'),

    // Model to be used (default: gpt-4o-mini)
    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),

    // Temperature (lower = more consistent JSON, higher = more creative)
    'temperature' => (float) env('OPENAI_TEMPERATURE', 0.2),

    // Base URL
    'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1/'),
];