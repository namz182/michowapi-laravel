<?php

namespace MichoTech\WApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use MichoTech\WApi\Exceptions\AuthenticationException;
use MichoTech\WApi\Exceptions\MichoWapiException;
use MichoTech\WApi\Exceptions\RateLimitException;
use MichoTech\WApi\Exceptions\SessionNotConnectedException;
use MichoTech\WApi\Exceptions\ValidationException;
use MichoTech\WApi\Resources\MessageResource;
use MichoTech\WApi\Resources\WebhookResource;

class MichoWapi
{
    protected Client $http;
    protected Client $mediaHttp;

    public function __construct(
        protected string $baseUrl,
        protected string $apiKey,
        protected int $timeout = 30,
        protected int $mediaTimeout = 120,
    ) {
        $headers = [
            'Authorization' => "Bearer {$apiKey}",
            'Accept'        => 'application/json',
        ];

        $this->http = new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'timeout'  => $timeout,
            'headers'  => array_merge($headers, ['Content-Type' => 'application/json']),
        ]);

        // Media client uses a longer timeout and no Content-Type (multipart sets its own)
        $this->mediaHttp = new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'timeout'  => $mediaTimeout,
            'headers'  => $headers,
        ]);
    }

    /**
     * Access message sending and retrieval methods.
     */
    public function messages(): MessageResource
    {
        return new MessageResource($this);
    }

    /**
     * Access webhook verification and parsing utilities.
     */
    public function webhooks(): WebhookResource
    {
        return new WebhookResource($this);
    }

    /**
     * Send a POST request with a JSON body.
     */
    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    /**
     * Send a GET request with optional query parameters.
     */
    public function get(string $endpoint, array $query = []): array
    {
        $options = [];
        if (! empty($query)) {
            $options['query'] = array_filter($query, fn($v) => $v !== null);
        }
        return $this->request('GET', $endpoint, $options);
    }

    /**
     * Send a multipart/form-data POST request (used for media uploads).
     */
    public function postMultipart(string $endpoint, array $multipart): array
    {
        return $this->request('POST', $endpoint, ['multipart' => $multipart], useMediaClient: true);
    }

    /**
     * Execute an HTTP request and map errors to typed exceptions.
     */
    protected function request(
        string $method,
        string $endpoint,
        array $options = [],
        bool $useMediaClient = false,
    ): array {
        $client = $useMediaClient ? $this->mediaHttp : $this->http;

        try {
            $response = $client->request($method, $endpoint, $options);
            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (RequestException $e) {
            $status = $e->hasResponse() ? $e->getResponse()->getStatusCode() : 0;
            $body   = [];

            if ($e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true) ?? [];
            }

            $this->throwTypedException($status, $body, $e);
        }
    }

    /**
     * Map HTTP status codes and error codes to specific exception types.
     */
    protected function throwTypedException(int $status, array $body, RequestException $previous): never
    {
        $code    = $body['error']['code']    ?? null;
        $message = $body['error']['message'] ?? $body['message'] ?? $previous->getMessage();

        match (true) {
            $status === 429                         => throw new RateLimitException($message, $status, $previous),
            $code === 'SESSION_NOT_CONNECTED'       => throw new SessionNotConnectedException($message, $status, $previous),
            in_array($status, [401, 403])           => throw new AuthenticationException($message, $status, $previous),
            $status === 422 && isset($body['errors']) => throw new ValidationException($message, $body['errors'], $status, $previous),
            default                                 => throw new MichoWapiException($message, $status, $previous),
        };
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }
}
