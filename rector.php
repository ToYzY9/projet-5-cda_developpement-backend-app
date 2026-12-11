<?php

declare(strict_types=1);

use phpDocumentor\Reflection\PseudoTypes\True_;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withPhpSets(php85: true)
    ->withTypeCoverageLevel(0);
