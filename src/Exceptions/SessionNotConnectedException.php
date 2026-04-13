<?php

namespace MichoTech\WApi\Exceptions;

/**
 * Thrown when the WhatsApp session linked to the API key is not currently connected.
 * Maps to HTTP 422 with error code SESSION_NOT_CONNECTED.
 *
 * Resolution: Log into the MichoWAPI dashboard, go to Sessions,
 * and reconnect or re-scan the QR code for the relevant session.
 */
class SessionNotConnectedException extends MichoWapiException
{
    //
}
