<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/Manifest.java (Manifest.Capabilities). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk\Manifest;

/**
 * The `capabilities` block; every list is never null. `providerOf` (protocol 2.4, sdk-protocol.md §15.11): the platform
 * domains this module declares it provides, as declared (one of `Manifest::PROVIDER_DOMAINS` each when the manifest is
 * valid).
 */
final class Capabilities
{
    public function __construct(
        public readonly array $fields,
        public readonly array $hooks,
        public readonly array $routes,
        public readonly array $surfaces,
        public readonly array $notifications,
        public readonly array $reads,
        public readonly array $audit,
        public readonly array $nav,
        public readonly array $settings,
        public readonly array $secrets,
        public readonly array $provides,
        /** @var list<StorageCapability> protocol 1.2: at most one element; two from 2.3 */
        public readonly array $storage = [],
        /** @var list<SlotCapability> protocol 2.0: the slots the module defines; [] when absent */
        public readonly array $slots = [],
        /** @var list<PeerReadCapability> protocol 2.0: the reads offered to other modules; [] when absent */
        public readonly array $peerReads = [],
        /** @var list<CommandCapability> protocol 2.0: the commands offered to other modules; [] when absent */
        public readonly array $commands = [],
        /** @var list<EventCapability> protocol 2.0: the events this module emits; [] when absent */
        public readonly array $events = [],
        /** @var list<PeerUseCapability> protocol 2.0: what this module calls of other modules; [] when absent */
        public readonly array $peers = [],
        /** @var list<FlowRuleCapability> protocol 2.0 (§16.4): the rules of the module's steps; [] when absent */
        public readonly array $flowRules = [],
        /** @var list<ServiceCapability> protocol 2.0 (§16.6): the platform services the module calls; [] when absent */
        public readonly array $services = [],
        /** @var list<FlowCapability> protocol 2.1 (§17): the module's baseline flows; [] when absent */
        public readonly array $flows = [],
        /** @var list<HelpCapability> protocol 2.2 (§7.13): the module's help notes; [] when absent */
        public readonly array $help = [],
        /** @var list<string> protocol 2.4 (§15.11): the platform domains this module provides; [] when absent */
        public readonly array $providerOf = [],
    ) {
    }
}
