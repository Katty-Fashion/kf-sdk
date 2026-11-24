<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/EventsClient.java (EventsClient.Emitted). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk;

/** What the platform answered an emission: the event's `eventId` and its `type`. */
final class EmittedEvent
{
    public function __construct(
        public readonly string $eventId,
        public readonly string $type,
    ) {
    }
}
