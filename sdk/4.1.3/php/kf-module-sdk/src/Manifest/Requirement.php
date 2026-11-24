<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/Manifest.java (Manifest.Requirement). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk\Manifest;

/**
 * One declared dependency. `optional` (protocol 2.0, `schemaVersion` 3): an optional dependency
 * blocks nothing in either direction -- absent, stopped or outside its range it counts as absent; a platform before
 * protocol 2.0 reads every dependency as mandatory. Absent or not `true` = mandatory (false = the shape before SDK
 * 0.10.0).
 */
final class Requirement
{
    public function __construct(
        public readonly ?string $slug,
        public readonly ?string $versionRange,
        public readonly bool $optional = false,
    ) {
    }
}
