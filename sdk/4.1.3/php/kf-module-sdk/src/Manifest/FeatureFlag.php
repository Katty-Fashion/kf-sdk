<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/Manifest.java (Manifest.FeatureFlag). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk\Manifest;

/**
 * One declared feature flag; `default` is false when omitted.
 */
final class FeatureFlag
{
    public function __construct(
        public readonly ?string $key,
        public readonly ?string $label,
        public readonly ?string $description,
        public readonly bool $defaultValue,
        /**
         * @var list<string> protocol 2.0 (`schemaVersion` 3): the flag is on for a tenant only while
         * each of these modules (declared in `requires`) is live there; never null ([] = the shape before SDK 0.10.0)
         */
        public readonly array $requiresModules = [],
    ) {
    }
}
