<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withSkip([
        Rector\CodeQuality\Rector\ClassMethod\ExplicitReturnNullRector::class,
        Rector\Strict\Rector\BooleanNot\BooleanInBooleanNotRuleFixerRector::class,
        Rector\Strict\Rector\Ternary\DisallowedShortTernaryRuleFixerRector::class,
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
        earlyReturn: true,
        strictBooleans: true,
    )
    ->withPhpSets();
