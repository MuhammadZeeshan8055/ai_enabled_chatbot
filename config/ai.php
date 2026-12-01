<?php

return [
    'api_key' => env('GROQ_API_KEY'),
    'base_uri' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
    'chat_model' => env('GROQ_CHAT_MODEL', 'openai/gpt-oss-20b'),
    'request_timeout' => env('GROQ_REQUEST_TIMEOUT', 30),
];
