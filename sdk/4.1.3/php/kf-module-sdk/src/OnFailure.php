<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/ModelHooks.java (ModelHooks.OnFailure). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk;

/**
 * What the platform does when this module's before hook fails (timeout, error, unreadable answer): `allow` lets the
 * mutation through (the default: a module that is down must not stop every tenant from saving), `block` refuses it.
 */
enum OnFailure: string
{
    case ALLOW = 'allow';
    case BLOCK = 'block';

    public function wire(): string
    {
        return $this->value;
    }
}
