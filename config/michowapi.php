<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MichoWAPI Base URL
    |--------------------------------------------------------------------------
    | The base URL for the MichoWAPI gateway. You can override this if you are
    | self-hosting a MichoWAPI instance.
    */
    'base_url' => env('MICHOWAPI_URL', 'https://wapi.michotech.me'),

    /*
    |--------------------------------------------------------------------------
    | API Key
    |--------------------------------------------------------------------------
    | Your MichoWAPI API key (format: mw_xxxxxxxxxxxxxxxx...).
    | Each key is bound to one WhatsApp session automatically.
    | Generate keys from your MichoWAPI dashboard under API Keys.
    */
    'api_key' => env('MICHOWAPI_KEY'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Timeout
    |--------------------------------------------------------------------------
    | How many seconds to wait for a response. Media uploads may need longer.
    */
    'timeout' => env('MICHOWAPI_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Media Upload Timeout
    |--------------------------------------------------------------------------
    | Separate timeout for media uploads, which take longer than text messages.
    */
    'media_timeout' => env('MICHOWAPI_MEDIA_TIMEOUT', 120),

    /*
    |--------------------------------------------------------------------------
    | Webhook Secret
    |--------------------------------------------------------------------------
    | Used to verify the HMAC signature on incoming webhook payloads.
    | Set the same value in your MichoWAPI dashboard session settings.
    */
    'webhook_secret' => env('MICHOWAPI_WEBHOOK_SECRET'),

];
