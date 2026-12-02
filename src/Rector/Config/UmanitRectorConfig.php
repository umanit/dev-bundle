<?php

declare(strict_types=1);

namespace Umanit\DevBundle\Rector\Config;

use Rector\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector;
use Rector\Config\RectorConfig;
use Rector\Configuration\RectorConfigBuilder;
use Rector\Php74\Rector\If_\IfToNullCoalescingAssignRector;
use Rector\Symfony\CodeQuality\Rector\Class_\EventSubscriberToAttributeRector;
use Rector\Symfony\Symfony34\Rector\Closure\ContainerGetNameToTypeInTestsRector;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector;
use Rector\ValueObject\PhpVersion;
use Umanit\DevBundle\Rector\Rules\MonologExceptionContextKeyRector;

/**
 * Standard UmanIT Rector configuration, to use from a project's rector.php.
 *
 * The returned builder is the one of Rector: the project still declares its own paths and can add or skip any rule.
 *
 * ```php
 * return UmanitRectorConfig::configure()
 *     ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
 *     ->withSymfonyContainerXml(__DIR__ . '/var/cache/dev/App_KernelDevDebugContainer.xml')
 * ;
 * ```
 */
final class UmanitRectorConfig
{
    private function __construct()
    {
    }

    public static function configure(): RectorConfigBuilder
    {
        $config = RectorConfig::configure();

        return $config
            ->withPhpVersion(PhpVersion::PHP_84)
            ->withPreparedSets(deadCode: true, codeQuality: true, phpunitCodeQuality: true, symfonyCodeQuality: true)
            ->withComposerBased()
            ->withPhpSets(php84: true)
            ->withAttributesSets(all: true)
            ->withImportNames(importShortClasses: false)
            ->withRules([
                MonologExceptionContextKeyRector::class,
            ])
            ->withConfiguredRule(TypedPropertyFromAssignsRector::class, [
                'inline_public' => true,
            ])
            ->withSkip([
                // Files generated or managed by Symfony, and tooling (same list as the shared PHP_CodeSniffer ruleset)
                '*/config/bundles.php',
                '*/config/preload.php',
                '*/config/reference.php',
                '*/mate/*',
                '*/tests/bootstrap.php',
                '*/tests/console-application.php',
                // Keep Event Subscribers rather than converting them to #[AsEventListener]
                EventSubscriberToAttributeRector::class,
                // Allow retrieving a service by its name from the container in tests
                ContainerGetNameToTypeInTestsRector::class,
                // Do not force the null coalescing assignment on "isset"/"if null" checks
                IfToNullCoalescingAssignRector::class,
                // Do not force usage of "instanceof" instead of "null !=="
                ExplicitNullableObjectInstanceRector::class,
            ])
        ;
    }
}
