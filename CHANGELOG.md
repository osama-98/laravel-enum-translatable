# Changelog

## 2.6.1 - 2026-12-14

### What's Changed

* Quality/infra: drop unused dependency, dedupe config merge, cache resolver, test Laravel 13 by @osama-98 in https://github.com/osama-98/laravel-enum-translatable/pull/18

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/2.6.0...2.6.1

## 2.6.0 - 2026-11-30

### Bug fixes

- **`allTrans()`** no longer throws when `supported_locales` is empty; it now returns an empty array instead of `null`.
- **Module namespace resolver** — `TranslationNamespaceResolver` now matches `Modules\{Name}\...` class names with or without a leading backslash, so nWidart module translations resolve correctly (previously they silently fell back to the default namespace).

### Changes

- **Unified value comparison.** `is()`, `isNot()`, `isAny()`, `only()`, `except()` and `randomCase()` now share a single comparison rule based on the backing value. `is('1')` now matches an integer-backed case `1`, and loose-comparison pitfalls (e.g. `'1e1' == '10'`) are avoided.
  - **Behavior change:** `is()` now compares by backing value, so it matches an equal value regardless of the enum class it came from. Previously `is()` returned `false` when the argument was an instance of a different enum class. This aligns `is()` with `wrap()` and `only()`, which already matched by value.
  

**Full Changelog:** https://github.com/osama-98/laravel-enum-translatable/compare/2.5.1...2.6.0

## 2.5.1 - 2026-11-10

Fixed

- trans() with a $context now falls back to the raw enum value when that translation is missing, instead of returning the untranslated key.
  
  - Before: Status::PENDING->trans(context: 'description') → 'enums.statuses.pending_description'
  - After: Status::PENDING->trans(context: 'description') → 'pending'
  
- trans() now behaves the same with or without a context, as the README already describes.
  

Upgrade note

- Code that compared the result against the key string to detect a missing translation should use Lang::has($status->transKey().'_description') instead.

## 2.5.0 - 2026-11-09

### What's Changed

* Bugfix/enum trans name by @osama-98 in https://github.com/osama-98/laravel-enum-translatable/pull/15

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/2.4...2.5.0

## Unreleased

### Fixed

- `trans()` with a `$context` whose translation is missing now returns the raw enum value, as it does without a context, instead of the untranslated key (e.g. `enums.statuses.pending_invalid`).
- Int-backed enums are now supported across the traits:
  - `wrap()`, `is()`, `isNot()`, `isAny()` and `isNotAny()` accept `int` values, and `wrap(0)` resolves the int `0` case.
  - `randomCase()` and `randomValue()` accept `int` values in `$except`, and `except: 0` is no longer ignored.
  - `matching()`, `notMatching()`, `startsWith()`, `endsWith()` and `contains()` compare int values as text instead of passing an `int` to `preg_match()`.
  

### Changed

- `randomValue()` return type widened from `string` to `int|string`, so int-backed enums return an `int` instead of a numeric string. Callers that rely on a `string` must handle `int`.

## 2.4 - 2026-08-15

### Breaking Changes

- `EnumWrappable::wrap()` no longer passes foreign enum instances through unchanged. Previously `Status::wrap(Role::ADMIN)` returned the `Role` case as-is; it now unwraps to `->value` and re-resolves against the calling enum, so it returns the matching `Status` case, throws `ValueError` when there is no match in strict mode, or returns `null` in non-strict mode.

### Fixed

- `wrap()` returned `null` for a case backed by the string `'0'` because the emptiness check used `empty()`. It now only short-circuits on `null` and `''`.

### Changed

- `wrap()` return type narrowed from `?BackedEnum` to `?static`, so `Status::wrap($value)` is typed as `?Status` for static analysis and IDE completion. Callers typed against `BackedEnum` are unaffected; any subclass overriding `wrap()` with a wider return type must be updated.

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/2.3...2.4

## 2.3 - 2026-07-07

### What's Changed

* chore(deps): bump actions/checkout from 6 to 7 by @dependabot\[bot\] in https://github.com/osama-98/laravel-enum-translatable/pull/13
* \[FIX\] Issues with using rtrim function by @devhammed in https://github.com/osama-98/laravel-enum-translatable/pull/14

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/2.2.1...2.3

## 2.2.1 - 2026-05-31

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/2.2.0...2.2.1

## 2.1.0 - 2026-03-23

- Add Laravel13 support

## 2.0.0 - 2026-03-16

### Breaking Changes

- Dropped Laravel 10 support. Minimum required version is now Laravel 11.

## 1.5.2 - 2026-03-14

- enhance composer.json keywords

## 1.5.1 - 2026-03-14

- enhance composer keywords

## 1.5.0 - 2026-02-24

### Added

- Added `make:enum` artisan command to scaffold enum classes with `EnumTranslatable` by default
  
  - `--int` flag to generate an integer backed enum
  - `--arrayable` flag to use `EnumArrayable` instead of `EnumTranslatable`
  - `--wrappable` flag to use `EnumWrappable` instead of `EnumTranslatable`
  - Supports nested namespaces via `/` separator (e.g. `Admin/UserStatus`)
  - Auto-appends the `Enum` suffix if omitted
  - Prompts interactively for the name if not provided
  
- Added `toCollection()` static method to `EnumArrayable` — Collection equivalent of `toArray()`
  
- Added `toTransCollection(?string $locale = null)` static method to `EnumTranslatable` — Collection equivalent of `toArrayTrans()`
  

### Updated

- `toArrayTrans()` now accepts an optional `?string $locale = null` parameter to translate into a specific locale without changing the app locale

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/1.4.0...1.5.0

## 1.4.0 - 2026-02-09

### Added

- Added `matching()` static method for wildcard pattern matching on enum values
- Added `notMatching()` static method for inverse wildcard pattern matching
- Added `startsWith()` static method to filter enum cases by prefix
- Added `endsWith()` static method to filter enum cases by suffix
- Added `contains()` static method to filter enum cases by substring

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/1.3.0...1.4.0

## 1.3.0 - 2026-01-17

Return the enum name as a fallback instead of dotted notation translation path

## 1.2.0 - 2025-12-29

### Added

- Added `isNot()` method to check if enum does NOT match a value
- Added `isAny()` method to check if enum matches any of the given values
- Added `isNotAny()` method to check if enum does NOT match any of the given values
- Added `only()` static method to filter enum cases to only include specified values
- Added `except()` static method to filter enum cases excluding specified values

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/1.1.0...1.2.0

## 1.1.0 - 2025-11-26

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/compare/1.0.0...1.1.0

## 1.0.0 - 2025-11-25

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot\[bot\] in https://github.com/osama-98/laravel-enum-translatable/pull/2
* Bump actions/checkout from 4 to 6 by @dependabot\[bot\] in https://github.com/osama-98/laravel-enum-translatable/pull/5
* Bump stefanzweifel/git-auto-commit-action from 5 to 7 by @dependabot\[bot\] in https://github.com/osama-98/laravel-enum-translatable/pull/4

### New Contributors

* @dependabot\[bot\] made their first contribution in https://github.com/osama-98/laravel-enum-translatable/pull/2

**Full Changelog**: https://github.com/osama-98/laravel-enum-translatable/commits/1.0.0
