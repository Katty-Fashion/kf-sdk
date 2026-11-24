<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/StorageClient.java (StorageClient.UploadUrl). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk;

/**
 * A presigned upload: send the bytes with `method` to `url`, with `headers`, before `expiresAt` (ISO-8601). The body
 * must be exactly `size` bytes. A browser drops `Content-Length` (a forbidden header) and sets it from the body itself.
 */
final class UploadUrl
{
    /** @param array<string, string> $headers */
    public function __construct(
        public readonly string $key,
        public readonly string $url,
        public readonly string $method,
        public readonly array $headers,
        public readonly ?string $expiresAt,
    ) {
    }
}
