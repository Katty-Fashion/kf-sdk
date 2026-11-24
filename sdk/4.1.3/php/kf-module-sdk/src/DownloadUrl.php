<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/StorageClient.java (StorageClient.DownloadUrl). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk;

/** A presigned download: `GET url` before `expiresAt` (ISO-8601). */
final class DownloadUrl
{
    public function __construct(
        public readonly string $url,
        public readonly ?string $expiresAt,
    ) {
    }
}
