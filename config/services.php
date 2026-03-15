<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

<<<<<<< Updated upstream
    'rapidapi' => [
        'key' => env('RAPIDAPI_KEY'),
        'host' => env('RAPIDAPI_HOST', 'chatgpt-42.p.rapidapi.com'),
        'url' => env('RAPIDAPI_URL', 'https://chatgpt-42.p.rapidapi.com/conversationgpt4-2'),
=======
    'flextoken_gateway' => [
        'base_url' => env('FLEXTOKEN_BASE_URL', 'https://aiworkshopapi.flexinfra.com.my/v1'),
        'bearer_token' => env('FLEXTOKEN_BEARER_TOKEN'),
        'model' => env('FLEXTOKEN_MODEL', 'qwen2.5'),
        'chat_path' => env('FLEXTOKEN_CHAT_PATH', '/chat/completions'),
        'timeout' => env('FLEXTOKEN_TIMEOUT', 60),
        'verify_ssl' => env('FLEXTOKEN_VERIFY_SSL', true),
        'ca_bundle' => env('FLEXTOKEN_CA_BUNDLE'),
        'mock' => env('FLEXTOKEN_GATEWAY_MOCK', false),
>>>>>>> Stashed changes
    ],

];
