<?php

use Osama\LaravelEnums\TranslationNamespaceResolver;

it('returns null when modular support is disabled', function () {
    config()->set('laravel-enums.modular_enabled', false);

    $resolver = new TranslationNamespaceResolver;

    expect($resolver->resolve('Modules\\Blog\\Enums\\StatusEnum'))->toBeNull();
});

it('resolves a module namespace from a class without a leading backslash', function () {
    config()->set('laravel-enums.modular_enabled', true);

    $resolver = new TranslationNamespaceResolver;

    expect($resolver->resolve('Modules\\Blog\\Enums\\StatusEnum'))->toBe('blog');
});

it('resolves a module namespace from a fully qualified class name', function () {
    config()->set('laravel-enums.modular_enabled', true);

    $resolver = new TranslationNamespaceResolver;

    expect($resolver->resolve('\\Modules\\Shop\\Enums\\OrderStatusEnum'))->toBe('shop');
});

it('returns null for a non-module class when modular support is enabled', function () {
    config()->set('laravel-enums.modular_enabled', true);

    $resolver = new TranslationNamespaceResolver;

    expect($resolver->resolve('App\\Enums\\OrderStatusEnum'))->toBeNull();
});

it('binds the namespace resolver as a shared singleton', function () {
    $first = resolve('laravel-enums.namespace_resolver');
    $second = resolve('laravel-enums.namespace_resolver');

    expect($first)
        ->toBeInstanceOf(TranslationNamespaceResolver::class)
        ->toBe($second);
});
