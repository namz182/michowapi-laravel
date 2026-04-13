<?php

namespace MichoTech\WApi\Resources;

use MichoTech\WApi\MichoWapi;

class SessionResource
{
    public function __construct(protected MichoWapi $client) {}

    /**
     * Get the current connection status of the WhatsApp instance.
     */
    public function status(): array
    {
        return $this->client->get(
            "api/{$this->client->getInstance()}/status"
        );
    }

    /**
     * Retrieve the QR code for scanning to connect a WhatsApp session.
     */
    public function qrCode(): array
    {
        return $this->client->get(
            "api/{$this->client->getInstance()}/qr"
        );
    }

    /**
     * Restart the WhatsApp instance.
     */
    public function restart(): array
    {
        return $this->client->post(
            "api/{$this->client->getInstance()}/restart"
        );
    }

    /**
     * Disconnect / log out the WhatsApp instance.
     */
    public function disconnect(): array
    {
        return $this->client->post(
            "api/{$this->client->getInstance()}/disconnect"
        );
    }

    /**
     * List all instances available under your API key.
     */
    public function all(): array
    {
        return $this->client->get('api/instances');
    }
}
