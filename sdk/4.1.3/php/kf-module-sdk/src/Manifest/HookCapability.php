<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/Manifest.java (Manifest.HookCapability). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk\Manifest;

/**
 * A hook point; `onFailure` `allow` (default) or `block`, only on before points.
 */
final class HookCapability
{
    public function __construct(
        public readonly ?string $point,
        public readonly ?string $onFailure,
    ) {
    }
}
