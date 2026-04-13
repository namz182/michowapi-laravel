<?php

namespace MichoTech\WApi\Resources;

use MichoTech\WApi\MichoWapi;

class MessageResource
{
    public function __construct(protected MichoWapi $client) {}

    // -------------------------------------------------------------------------
    // Sending
    // -------------------------------------------------------------------------

    /**
     * Send a plain text message.
     *
     * @param  string  $to       Recipient phone number with country code (e.g. 260971000000)
     * @param  string  $message  Message text, max 4,096 characters
     *
     * @return array{data: array{message_id: string, status: string, to: string, created_at: string}}
     */
    public function sendText(string $to, string $message): array
    {
        return $this->client->post('api/v1/messages/text', [
            'to'      => $to,
            'message' => $message,
        ]);
    }

    /**
     * Send a media file (image, video, audio, document) to a recipient.
     *
     * Pass a local file path, an SplFileInfo object, or a resource stream.
     * The file is uploaded as multipart/form-data.
     *
     * @param  string                     $to            Recipient phone number with country code
     * @param  string|\SplFileInfo|resource  $file        File path, SplFileInfo, or stream resource
     * @param  string|null                $filename      Override the filename shown to the recipient
     * @param  string|null                $caption       Optional caption (images, videos, documents)
     * @param  bool                       $sendAsDocument  Force any media type to send as a document
     *
     * @return array{data: array{message_id: string, status: string, chat_id: string, type: string, created_at: string}}
     */
    public function sendMedia(
        string $to,
        mixed $file,
        ?string $filename = null,
        ?string $caption = null,
        bool $sendAsDocument = false,
    ): array {
        [$contents, $resolvedName] = $this->resolveFile($file, $filename);

        $multipart = [
            ['name' => 'to',   'contents' => $to],
            ['name' => 'file', 'contents' => $contents, 'filename' => $resolvedName],
        ];

        if ($caption !== null) {
            $multipart[] = ['name' => 'caption', 'contents' => $caption];
        }

        if ($sendAsDocument) {
            $multipart[] = ['name' => 'send_as_document', 'contents' => '1'];
        }

        return $this->client->postMultipart('api/v1/messages/media', $multipart);
    }

    /**
     * Convenience wrapper: send a file as a document attachment.
     *
     * @param  string                     $to       Recipient phone number with country code
     * @param  string|\SplFileInfo|resource  $file  File to send
     * @param  string|null                $filename  Filename the recipient sees
     * @param  string|null                $caption   Optional caption
     */
    public function sendDocument(
        string $to,
        mixed $file,
        ?string $filename = null,
        ?string $caption = null,
    ): array {
        return $this->sendMedia($to, $file, $filename, $caption, sendAsDocument: true);
    }

    /**
     * Send the same text message to multiple recipients.
     * Returns results keyed by phone number.
     *
     * @param  string[]  $recipients  List of phone numbers
     * @param  string    $message     Message text
     *
     * @return array<string, array>
     */
    public function sendBulk(array $recipients, string $message): array
    {
        $results = [];
        foreach ($recipients as $number) {
            $results[$number] = $this->sendText($number, $message);
        }
        return $results;
    }

    // -------------------------------------------------------------------------
    // Retrieval
    // -------------------------------------------------------------------------

    /**
     * List messages for the session linked to your API key.
     *
     * @param  array{
     *   chat_id?: string|null,
     *   from_me?: bool|null,
     *   type?: 'chat'|'image'|'video'|'audio'|'document'|null,
     *   page?: int
     * } $filters
     *
     * @return array Paginated message list with data, links, and meta keys
     */
    public function list(array $filters = []): array
    {
        return $this->client->get('api/v1/messages', [
            'chat_id' => $filters['chat_id'] ?? null,
            'from_me' => isset($filters['from_me']) ? ($filters['from_me'] ? 'true' : 'false') : null,
            'type'    => $filters['type']    ?? null,
            'page'    => $filters['page']    ?? null,
        ]);
    }

    /**
     * Get a single message by its ID.
     *
     * @param  string  $messageId  The message ID (from the data.id field in list/send responses)
     *
     * @return array{data: array{id: int, direction: string, recipient: string, message_type: string, content: string, whatsapp_message_id: string, status: string, created_at: string}}
     */
    public function find(string $messageId): array
    {
        return $this->client->get("api/v1/messages/{$messageId}");
    }

    /**
     * List only received (inbound) messages.
     *
     * @param  int  $page  Page number
     */
    public function received(int $page = 1): array
    {
        return $this->client->get('api/v1/messages/received', ['page' => $page]);
    }

    /**
     * Sync messages from WhatsApp into the MichoWAPI store.
     * Useful after a reconnection to pull in messages received while offline.
     */
    public function sync(): array
    {
        return $this->client->get('api/v1/messages/sync');
    }

    /**
     * Get all messages in a specific chat.
     *
     * @param  string  $chatId  The WhatsApp chat ID (e.g. 260971000000@c.us or group ID)
     * @param  int     $page    Page number
     */
    public function forChat(string $chatId, int $page = 1): array
    {
        return $this->client->get("api/v1/chats/{$chatId}/messages", ['page' => $page]);
    }

    // -------------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------------

    /**
     * Resolve a file argument into [stream/string contents, filename].
     */
    protected function resolveFile(mixed $file, ?string $filename): array
    {
        if ($file instanceof \SplFileInfo) {
            return [
                fopen($file->getPathname(), 'r'),
                $filename ?? $file->getFilename(),
            ];
        }

        if (is_string($file) && is_file($file)) {
            return [
                fopen($file, 'r'),
                $filename ?? basename($file),
            ];
        }

        if (is_resource($file)) {
            return [$file, $filename ?? 'file'];
        }

        throw new \InvalidArgumentException(
            'The $file argument must be a file path string, SplFileInfo, or an open resource stream.'
        );
    }
}
