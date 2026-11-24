<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/ManifestCheck.java (ManifestCheck.Result). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk;

/**
 * What the check found.
 * - `errors`: blocking findings, nothing is sent
 * - `warnings`: non-blocking findings, logged
 */
final class ManifestCheckResult
{
    /**
     * @param list<string> $errors
     * @param list<string> $warnings
     */
    public function __construct(public readonly array $errors, public readonly array $warnings)
    {
    }

    public function ok(): bool
    {
        return $this->errors === [];
    }
}
