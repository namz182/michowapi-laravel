<?php

namespace MichoTech\WApi\Exceptions;

/**
 * Thrown when the API key is missing, invalid, revoked, or not linked to a session.
 * Maps to HTTP 401 and 403 responses, and error codes UNAUTHORIZED, INVALID_API_KEY, NO_SESSION.
 */
class AuthenticationException extends MichoWapiException
{
    //
}
