<?php

namespace Osama\LaravelEnums\Concerns;

use BackedEnum;

trait EnumWrappable
{
    public static function wrap(BackedEnum|int|string|null $enum, bool $strict = true): ?static
    {
        if ($enum === null || $enum === '') {
            return null;
        }

        if ($enum instanceof static) {
            return $enum;
        }

        if ($enum instanceof BackedEnum) {
            $enum = $enum->value;
        }

        return $strict ? static::from($enum) : static::tryFrom($enum);
    }

    /**
     * Normalize a backing value or enum instance to a string for comparison.
     *
     * Backed enum values are only ever int or string, and casting both sides to
     * a string gives a single, predictable comparison rule: the int 1 and the
     * string "1" are treated as equal (so request input matches integer-backed
     * cases), while PHP's loose-comparison pitfalls (e.g. "1e1" == "10") are
     * avoided. The same rule is used by is(), only(), except() and randomCase().
     */
    protected static function toComparable(BackedEnum|int|string $value): string
    {
        return (string) ($value instanceof BackedEnum ? $value->value : $value);
    }

    /**
     * Check if the current enum instance matches the given enum or backing value.
     *
     * Comparison is by backing value, so a case matches an equal value regardless
     * of type ("1" matches an int case 1) or of the enum class it came from.
     */
    public function is(BackedEnum|int|string $value): bool
    {
        return (string) $this->value === static::toComparable($value);
    }

    /**
     * Check if the current enum instance does NOT match the given enum or backing value.
     */
    public function isNot(BackedEnum|int|string $value): bool
    {
        return ! $this->is($value);
    }

    /**
     * Check if the current enum instance matches any of the given values.
     */
    public function isAny(array $values): bool
    {
        foreach ($values as $value) {
            if ($this->is($value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the current enum instance does NOT match any of the given values.
     */
    public function isNotAny(array $values): bool
    {
        return ! $this->isAny($values);
    }
}
