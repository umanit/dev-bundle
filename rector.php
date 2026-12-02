<?php

declare(strict_types=1);

use Rector\DeadCode\Rector\Node\RemoveNonExistingVarAnnotationRector;
use Umanit\DevBundle\Rector\Config\UmanitRectorConfig;

$config = UmanitRectorConfig::configure();

return $config
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
    ->withSkip([
        // False positive: the "@var" without variable name before "return" is needed by PHPStan (list<mixed>)
        RemoveNonExistingVarAnnotationRector::class => [__DIR__ . '/src/Foundry/Factory/FactoryStore.php'],
    ])
;
