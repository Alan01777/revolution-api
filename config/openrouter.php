<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OpenRouter API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for OpenRouter API integration used for generating
    | natural messages in the EvoHeater system.
    |
    */

    'api_endpoint' => env('OPENROUTER_API_ENDPOINT', 'https://openrouter.ai/api/v1/chat/completions'),
    'api_key' => env('OPENROUTER_API_KEY'),
    'default_model' => env('OPENROUTER_DEFAULT_MODEL', 'openai/gpt-3.5-turbo'),

    /*
    |--------------------------------------------------------------------------
    | Default Generation Parameters
    |--------------------------------------------------------------------------
    |
    | Default parameters for message generation to ensure natural,
    | varied responses that avoid repetition.
    |
    */

    'default_temperature' => env('OPENROUTER_TEMPERATURE', 0.8),
    'default_top_p' => env('OPENROUTER_TOP_P', 0.9),
    'default_presence_penalty' => env('OPENROUTER_PRESENCE_PENALTY', 0.4),
    'default_frequency_penalty' => env('OPENROUTER_FREQUENCY_PENALTY', 0.6),
];
