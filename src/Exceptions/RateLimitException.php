<?php

namespace MichoTech\WApi\Exceptions;

/**
 * Thrown when you have exceeded the request rate limit for your plan.
 * Maps to HTTP 429 with error code RATE_LIMITED.
 *
 * Limits:
 *   Free:       60 requests/minute
 *   Pro:       300 requests/minute
 *   Enterprise: custom
 */
class RateLimitException extends MichoWapiException
{
    //
}
