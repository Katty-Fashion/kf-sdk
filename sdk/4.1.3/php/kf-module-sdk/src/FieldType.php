<?php // kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/FieldType.java. Do not edit by hand: fix Java, then re-derive.

declare(strict_types=1);

namespace Kf\Sdk;

/** Extension field types (mirror KF's AasFieldType). Stored as text / numeric / date / boolean / jsonb columns. */
enum FieldType: string
{
    case STRING = 'STRING';
    case NUMBER = 'NUMBER';
    case DATE = 'DATE';
    case BOOLEAN = 'BOOLEAN';
    case LIST = 'LIST';
}
