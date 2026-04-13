<?php

namespace MichoTech\WApi\Facades;

use Illuminate\Support\Facades\Facade;
use MichoTech\WApi\MichoWapi;

/**
 * @method static \MichoTech\WApi\Resources\MessageResource messages()
 * @method static \MichoTech\WApi\Resources\WebhookResource webhooks()
 * @method static array post(string $endpoint, array $data = [])
 * @method static array get(string $endpoint, array $query = [])
 * @method static array postMultipart(string $endpoint, array $multipart)
 *
 * @see \MichoTech\WApi\MichoWapi
 */
class WApi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MichoWapi::class;
    }
}
