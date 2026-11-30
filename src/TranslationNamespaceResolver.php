<?php

namespace Osama\LaravelEnums;

class TranslationNamespaceResolver
{
    /**
     * Resolve the translation namespace for an enum class
     */
    public function resolve(string $enumClass): ?string
    {
        if (! config('laravel-enums.modular_enabled', false)) {
            return null;
        }

        return $this->resolveModuleNamespace($enumClass);
    }

    /**
     * Resolve the module namespace from enum class
     * Override this method to customize module detection
     */
    protected function resolveModuleNamespace(string $enumClass): ?string
    {
        // Default implementation for nWidart/laravel-modules
        // Pattern: Modules\{ModuleName}\...  (with or without a leading backslash,
        // since ::class returns the name without one).
        if (preg_match('/(?:^|\\\\)Modules\\\\([^\\\\]+)\\\\/', $enumClass, $matches)) {
            return strtolower($matches[1]);
        }

        return null;
    }
}
