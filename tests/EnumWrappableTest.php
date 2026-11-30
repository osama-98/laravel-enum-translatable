<?php

use Osama\LaravelEnums\Tests\Enums\MirrorEnum;
use Osama\LaravelEnums\Tests\Enums\PatternEnum;
use Osama\LaravelEnums\Tests\Enums\PriorityEnum;
use Osama\LaravelEnums\Tests\Enums\SimpleEnum;
use Osama\LaravelEnums\Tests\Enums\ZeroBackedEnum;

it('can wrap an enum instance', function () {
    $enum = SimpleEnum::FIRST;
    $wrapped = SimpleEnum::wrap($enum);

    expect($wrapped)->toBe($enum);
    expect($wrapped)->toBeInstanceOf(SimpleEnum::class);
});

it('can wrap a string value to enum', function () {
    $wrapped = SimpleEnum::wrap('first');

    expect($wrapped)->toBe(SimpleEnum::FIRST);
    expect($wrapped)->toBeInstanceOf(SimpleEnum::class);
});

it('returns null when wrapping null value', function () {
    $wrapped = SimpleEnum::wrap(null);

    expect($wrapped)->toBeNull();
});

it('returns null when wrapping empty string', function () {
    $wrapped = SimpleEnum::wrap('');

    expect($wrapped)->toBeNull();
});

it('throws exception when wrapping invalid value in strict mode', function () {
    expect(fn () => SimpleEnum::wrap('invalid', true))
        ->toThrow(ValueError::class);
});

it('returns null when wrapping invalid value in non-strict mode', function () {
    $wrapped = SimpleEnum::wrap('invalid', false);

    expect($wrapped)->toBeNull();
});

it('resolves a foreign enum with a matching value to its own case', function () {
    $wrapped = SimpleEnum::wrap(MirrorEnum::FIRST);

    expect($wrapped)->toBe(SimpleEnum::FIRST);
    expect($wrapped)->toBeInstanceOf(SimpleEnum::class);
});

it('throws exception when wrapping a foreign enum with an unknown value in strict mode', function () {
    expect(fn () => SimpleEnum::wrap(PatternEnum::ACTIVE_USER, true))
        ->toThrow(ValueError::class);
});

it('returns null when wrapping a foreign enum with an unknown value in non-strict mode', function () {
    $wrapped = SimpleEnum::wrap(PatternEnum::ACTIVE_USER, false);

    expect($wrapped)->toBeNull();
});

it('wraps a zero backed value instead of treating it as empty', function () {
    $wrapped = ZeroBackedEnum::wrap('0');

    expect($wrapped)->toBe(ZeroBackedEnum::ZERO);
});

it('returns true when comparing enum instance with same enum', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->is(SimpleEnum::FIRST))->toBeTrue();
});

it('returns false when comparing enum instance with different enum', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->is(SimpleEnum::SECOND))->toBeFalse();
});

it('returns true when comparing enum instance with matching string value', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->is('first'))->toBeTrue();
});

it('returns false when comparing enum instance with non-matching string value', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->is('second'))->toBeFalse();
});

it('returns true when enum does not match different enum', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNot(SimpleEnum::SECOND))->toBeTrue();
});

it('returns false when enum does not match same enum', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNot(SimpleEnum::FIRST))->toBeFalse();
});

it('returns true when enum does not match different string value', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNot('second'))->toBeTrue();
});

it('returns true when enum matches any of given enum values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isAny([SimpleEnum::FIRST, SimpleEnum::SECOND]))->toBeTrue();
});

it('returns false when enum does not match any of given enum values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isAny([SimpleEnum::SECOND, SimpleEnum::THIRD]))->toBeFalse();
});

it('returns true when enum matches any of given string values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isAny(['first', 'second']))->toBeTrue();
});

it('returns false when enum does not match any of given string values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isAny(['second', 'third']))->toBeFalse();
});

it('returns true when enum does not match any of given enum values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNotAny([SimpleEnum::SECOND, SimpleEnum::THIRD]))->toBeTrue();
});

it('returns false when enum matches any of given enum values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNotAny([SimpleEnum::FIRST, SimpleEnum::SECOND]))->toBeFalse();
});

it('returns true when enum does not match any of given string values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNotAny(['second', 'third']))->toBeTrue();
});

it('returns false when enum matches any of given string values', function () {
    $enum = SimpleEnum::FIRST;

    expect($enum->isNotAny(['first', 'second']))->toBeFalse();
});

it('can wrap an integer value to an int backed enum', function () {
    expect(PriorityEnum::wrap(1))->toBe(PriorityEnum::LOW)
        ->and(PriorityEnum::wrap(0))->toBe(PriorityEnum::NONE);
});

it('returns null when wrapping an invalid integer in non-strict mode', function () {
    expect(PriorityEnum::wrap(99, strict: false))->toBeNull();
});

it('compares an int backed enum with integer values', function () {
    expect(PriorityEnum::LOW->is(1))->toBeTrue()
        ->and(PriorityEnum::LOW->is(2))->toBeFalse()
        ->and(PriorityEnum::NONE->isNot(0))->toBeFalse()
        ->and(PriorityEnum::HIGH->isAny([0, 2]))->toBeTrue();
});

it('matches a numeric string against an int backed enum', function () {
    expect(PriorityEnum::LOW->is('1'))->toBeTrue()
        ->and(PriorityEnum::LOW->isNot('1'))->toBeFalse()
        ->and(PriorityEnum::HIGH->isAny(['0', '2']))->toBeTrue();
});

it('matches by value across different enum classes', function () {
    // Consistent with wrap() and only(), is() compares by backing value.
    expect(SimpleEnum::FIRST->is(MirrorEnum::FIRST))->toBeTrue()
        ->and(SimpleEnum::FIRST->is(MirrorEnum::SECOND))->toBeFalse();
});
