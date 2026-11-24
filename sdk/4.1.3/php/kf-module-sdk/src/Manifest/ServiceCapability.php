<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/Manifest.java (Manifest.ServiceCapability). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk\Manifest;

/** A platform service this module calls (`capabilities.services[]`, §16.6): `order.services.v1`. */
final class ServiceCapability
{
    public function __construct(
        public readonly ?string $port,
    ) {
    }
}
