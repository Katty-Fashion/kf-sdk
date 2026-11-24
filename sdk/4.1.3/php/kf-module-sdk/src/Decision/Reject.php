<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/Decision.java (Decision.Reject). Do not edit by hand.

declare(strict_types=1);

namespace Kf\Sdk\Decision;

use Kf\Sdk\Decision;
use Kf\Sdk\Json;

/** `{"decision":"reject","key":…,"params":{…}}`; `params` is always sent (`{}`). */
final class Reject extends Decision
{
    public function __construct(public readonly string $key, public readonly array $params = [])
    {
    }

    public function toJson(): array
    {
        return ['decision' => 'reject', 'key' => $this->key, 'params' => Json::obj($this->params)];
    }
}
