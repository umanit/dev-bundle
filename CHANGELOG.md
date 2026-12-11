# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres
to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [3.3.8] - 2026-12-11

### Fixed

- The shared GrumPHP `phpcs` task now ignores `config/bundles.php`, `config/preload.php` and `config/reference.php`,
  matching the ruleset's `exclude-pattern`: a commit touching only these files no longer fails with
  "No files were checked"

## [3.3.7] - 2026-12-09

### Changed

- The shared PHP_CodeSniffer ruleset now enforces the alignment of `=>` in multiline arrays
  (`Squiz.Arrays.ArrayDeclaration.DoubleArrowNotAligned`) and their trailing comma
  (`SlevomatCodingStandard.Arrays.TrailingArrayComma`, which handles heredoc/nowdoc values correctly, unlike
  `Squiz.Arrays.ArrayDeclaration.NoComma`); `phpcbf` fixes both

## [3.3.6] - 2026-12-08

### Added

- Support for PHPArkitect 1.3

## [3.3.5] - 2026-12-08

### Added

- Support for PHPUnit 13
- Support for Symfony 8.2

## [3.3.4] - 2026-12-02

### Changed

- `UmanitRectorConfig` no longer uses the deprecated `instanceOf` prepared set (no longer applied by Rector) and enables
  the `codeQuality` one instead, which now includes its rules (`InlineConstructorDefaultToPropertyRector` is therefore
  no longer registered explicitly)
- `UmanitRectorConfig` now relies on Rector's automatic detection of the Composer-based sets (`withComposerBased()`)
  instead of enabling Twig, Doctrine, PHPUnit and Symfony explicitly
- `UmanitRectorConfig` skips `ExplicitNullableObjectInstanceRector`: do not force `instanceof` instead of `null !==`

## [3.3.3] - 2026-11-24

### Removed

- `UmanitRules` no longer includes `NotAbuseFinalUsage` (`UmanitRules::FINAL_USAGE` is removed): it is a rule for
  bundles and application bases, not for final applications, which add it themselves when relevant

## [3.3.2] - 2026-11-23

### Changed

- `UmanitRectorConfig` now skips the files managed by Symfony and the tooling (`config/(bundles|preload|reference).php`,
  `mate/`, `tests/(bootstrap|console-application).php`), the same list as the shared PHP_CodeSniffer ruleset
- The `rector` task of the shared GrumPHP configuration no longer declares `ignore_patterns`: Rector applies those
  exclusions itself, including on the files GrumPHP passes to it

## [3.3.1] - 2026-11-20

### Added

- Add `UmanitRectorConfig`, a factory of the standard Rector configuration, usable from a project's `rector.php`

### Changed

- Require `rector/rector` `^2.8` (the standard Rector configuration relies on rules introduced after `2.4`)

## [3.3.0] - 2026-11-20

### Added

- Add shared PHPStan configurations: `shared-config/phpstan/base.neon` (Doctrine and Symfony extensions, UmanIT custom
  rules, default level) and `shared-config/phpstan/deprecation.neon` (optional deprecation rules), to be included from a
  project's `phpstan.dist.neon` instead of copying them
- Add a shared GrumPHP configuration (`shared-config/grumphp/base.yml`, to `imports`) and a shared PHP_CodeSniffer
  ruleset (`shared-config/phpcs/ruleset.xml`, to reference with `<rule ref="...">`)
- Add `UmanitRules`, a factory of the standard PHP Arkitect rules (classes naming, no generic `\Exception`, no abuse of
  `final`), usable from a project's `phparkitect.php`
- Add `ConfigFactory`, a factory of the standard Twig-CS-Fixer configuration, usable from a project's
  `.twig-cs-fixer.dist.php`

## [3.2.1] - 2026-10-13

### Fixed

- foundry: fix the malformed SQL query used by `CommandDatabaseResetter` to terminate remaining database connections
  (database names were quoted twice), which prevented the database drop from succeeding

## [3.2.0] - 2026-06-01

### Added

- Add `TestEventDispatcher`, a test double for Symfony's `EventDispatcher` that records dispatched events so they can be
  inspected and asserted on in tests without triggering real listeners

## [3.1.0] - 2026-05-27

### Added

- Add Rector as a dependency
- Add a PHPStan rule to detect PSR-3 violation: If an "Exception" object is passed in the context data, it MUST be in
  the 'exception' key.
- Add a Rector rule to fix PSR-3 violation: If an "Exception" object is passed in the context data, it MUST be in the
  'exception' key.

## [3.0.1] - 2026-05-22

### Added

- Add `phpstan/phpstan-deprecation-rules` dependency

## [3.0.0] - 2026-05-21

### Added

- Add PHP 8.4 support

### Removed

- Remove PHP <8.4 support

### Changed

- Upgrade Zenstruck Foudry to 2.10
- Change bundle's Factory to use new Foundry's "PersistentObjectFactory"

## [2.2.1] - 2026-04-29

### Added

- Add support for Doctrine bundle 3.2

## [2.2.0] - 2026-04-23

### Added

- foundry: add a per-class key/value store to `Factory` to avoid declaring static properties in child factories

## [2.1.5] - 2026-04-13

### Added

- New PHPArkitect rule that prohibits the use of class names in method properties or arguments if an interface exists
  for that class

## [2.1.4] - 2025-11-19

### Fixed

- Fix Phpstan generics for AliasedFactory

## [2.1.3] - 2025-11-18

### Fixed

- Fix Phpstan generics for foundry factories

## [2.1.2] - 2025-11-14

### Added

- Add support for doctrine/orm 3.

## [2.1.1] - 2025-11-14

### Added

- Add support for Symfony 7.3

## [2.1.0] - 2025-09-26

### Removed

- Remove coding standard files

### Added

- Include `umanit/coding-standard`

## [2.0.2] - 2025-09-26

### Changed

- [PHPCS] Update to version 4
- [PHPCS] PHPUnit data provider methods are the latest in the file

## [2.0.1] - 2025-09-25

### Added

- Allow PHPUnit `protected function tearDown` before all others, as `protected function setUp`

## [2.0.0] - 2025-09-24

### Added

- Sniff PHPCS to allow only the "@todo" form to mark "to do" code
- Coding Standard PHPCS UmanIT pre-configured for use in projects

### Changed

- Upgrade to PHPStan 2

## [1.1.1] - 2025-05-14

### Fixed

- zenstruck/foundry: force version 2.4.* as our code is not working with 2.5 for now

## [1.1.0] - 2025-04-30

### Added

- add multiple dependencies for static analyze

### Changed

- phparkitect: `NotAbuseFinalUsage` is triggered if an interface method called another one from the same

## [1.0.0] - 2025-04-24

### Added

- phparkitect: add dependency
- phparkitect: add `NotAbuseFinalUsage` and `NotUseGenericException` rules

## [0.0.3] - 2025-04-24

### Added

- add `mockery/mockery` dependency

## [0.0.2] - 2025-04-23

### Added

- foundry: add a `Randomizer` class

## [0.0.1] - 2025-04-22

Initial release

[Unreleased]: https://github.com/umanit/dev-bundle/compare/3.3.8...HEAD

[3.3.8]: https://github.com/umanit/dev-bundle/compare/3.3.7...3.3.8

[3.3.7]: https://github.com/umanit/dev-bundle/compare/3.3.6...3.3.7

[3.3.6]: https://github.com/umanit/dev-bundle/compare/3.3.5...3.3.6

[3.3.5]: https://github.com/umanit/dev-bundle/compare/3.3.4...3.3.5

[3.3.4]: https://github.com/umanit/dev-bundle/compare/3.3.3...3.3.4

[3.3.3]: https://github.com/umanit/dev-bundle/compare/3.3.2...3.3.3

[3.3.2]: https://github.com/umanit/dev-bundle/compare/3.3.1...3.3.2

[3.3.1]: https://github.com/umanit/dev-bundle/compare/3.3.0...3.3.1

[3.3.0]: https://github.com/umanit/dev-bundle/compare/3.2.1...3.3.0

[3.2.1]: https://github.com/umanit/dev-bundle/compare/3.2.0...3.2.1

[3.2.0]: https://github.com/umanit/dev-bundle/compare/3.1.0...3.2.0

[3.1.0]: https://github.com/umanit/dev-bundle/compare/3.0.1...3.1.0

[3.0.1]: https://github.com/umanit/dev-bundle/compare/3.0.0...3.0.1

[3.0.0]: https://github.com/umanit/dev-bundle/compare/2.2.0...3.0.0

[2.2.0]: https://github.com/umanit/dev-bundle/compare/2.1.5...2.2.0

[2.1.5]: https://github.com/umanit/dev-bundle/compare/2.1.4...2.1.5

[2.1.4]: https://github.com/umanit/dev-bundle/compare/2.1.3...2.1.4

[2.1.3]: https://github.com/umanit/dev-bundle/compare/2.1.2...2.1.3

[2.1.2]: https://github.com/umanit/dev-bundle/compare/2.1.1...2.1.2

[2.1.1]: https://github.com/umanit/dev-bundle/compare/2.1.0...2.1.1

[2.1.0]: https://github.com/umanit/dev-bundle/compare/2.0.2...2.1.0

[2.0.2]: https://github.com/umanit/dev-bundle/compare/2.0.1...2.0.2

[2.0.1]: https://github.com/umanit/dev-bundle/compare/2.0.0...2.0.1

[2.0.0]: https://github.com/umanit/dev-bundle/compare/1.1.1...2.0.0

[1.1.1]: https://github.com/umanit/dev-bundle/compare/1.1.0...1.1.1

[1.1.0]: https://github.com/umanit/dev-bundle/compare/1.0.0...1.1.0

[1.0.0]: https://github.com/umanit/dev-bundle/compare/0.0.3...1.0.0

[0.0.3]: https://github.com/umanit/dev-bundle/compare/0.0.2...0.0.3

[0.0.2]: https://github.com/umanit/dev-bundle/compare/0.0.1...0.0.2

[0.0.1]: https://github.com/umanit/dev-bundle/releases/tag/0.0.1
