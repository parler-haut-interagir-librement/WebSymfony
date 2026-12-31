# Changelog

All notable changes to this template are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html). WebSymfony is built on
[MicroSymfony](https://github.com/parler-haut-interagir-librement/MicroSymfony), which follows
[strangebuzz/MicroSymfony](https://github.com/strangebuzz/MicroSymfony).

## [Unreleased]

The next version is 8.2.5.

### Fixed

- The GitHub icon takes the colour of the text: it was white, so nobody saw it with the light theme.

### Removed

- The home page no longer shows the badges of the README: the Content Security Policy of the template admits its own
  images only, so the browser blocked them. The README keeps them on GitHub and Packagist.

## [8.2.4] - 2026-12-29

### Security

- The floor of `league/commonmark` rises to 2.12, the version that fixes the denial of service of its Embed extension
  (GHSA-5gh6-chcf-gvwv, medium), and `nette/utils` before 4.1.7 is refused (GHSA-hccp-p4jh-xqp3, low).
- The development tools of `vendor-bin/twig` refuse `nette/php-generator` before 4.2.7 (GHSA-gf66-crvh-w4mc, high) and
  `nette/utils` before 4.1.7.

## [8.2.3] - 2026-12-26

### Security

- The floors of `twig/twig` (3.32.1) and `league/commonmark` (2.11.1) rise to the versions that fix their latest
  advisories, CVE-2026-156287 of Twig among them, and `composer audit` of the lock file is back to zero.
- `vendor-bin/twig` refuses `nette/php-generator` before 4.2.5 (GHSA-mp5c-9gfw-hcpj), a development tool only.
- The development tools of `vendor-bin/` refuse the versions that carry an advisory: `twig/twig` before 3.32.1
  (CVE-2026-156285 to CVE-2026-156288) in `twig`, `symfony/http-client` before 8.2.2 in `biome`, `symfony/serializer`
  before 8.2.2 in `composer-unused` and `colinodell/json5` before 3.1 in `infection`.

## [8.2.2] - 2026-12-18

### Added

- Symfony AI Mate in development: `symfony/ai-mate`, `symfony/ai-symfony-mate-extension` and
  `symfony/ai-monolog-mate-extension` (`^1.0@beta`) in `require-dev`, `mate/` initialised, the skills of the extensions
  in `.agents/skills/` (linked from `.claude/skills/`) and the managed block of `AGENTS.md`, imported by `CLAUDE.md`.
  The README and its French mirror describe it under "Tasks".
- `castor template:drift`: clones the template, or reads a checkout given to it, at the branch or tag of `--ref`, and
  lists the tooling files that the project changed or lacks (`.github/workflows`, `docker`, `vendor-bin` and the
  configurations of the gates), then the Composer constraints that differ from those of the template. It fails when it
  finds a drift, so that a scheduled job of the continuous integration of a project signals it.
- The README and its French mirror gain an "Upgrading from the template" section, the checklist for taking a new version
  of the template, and their "Requirements" name Composer 2.11 or later: the 2.2 LTS branch gets no fix after
  2026-12-31.
- `doc/extension-points.md` and its French mirror name the tooling files that `castor template:drift` watches: a
  change made to them on purpose is noted.

### Changed

- `doc/messenger-production.md` and its French mirror: the RabbitMQ example sets `confirm_timeout`, which Symfony 8.2.1
  fixed with `prefetch_count` (symfony/symfony#68689); a new section measures several workers against `--concurrency`
  on Redis and PostgreSQL under Docker, several workers growing with their number and `--concurrency` levelling off
  past 4; the table of the PHIL bundles adds what `phil/newsletter-bundle` and `phil/notifications-bundle` guard in
  0.6.0-alpha.

### Security

- The floors of the components and bundles touched by the advisories of 2026-12-16 rise to their fixed versions
  (Symfony 8.2.2, UX Turbo 3.9.1, EasyAdmin 5.11.2, `nelmio/security-bundle` 3.9.1), and `composer audit` of the
  lock file is back to zero.

## [8.2.1] - 2026-12-11

### Added

- Precompressed assets: in prod, `asset-map:compile` writes the Brotli, Zstandard and gzip copies of each compiled
  file at the strongest level, `config/packages/asset_mapper.yaml` listing the three formats so that a missing
  `brotli` or `zstd` command stops the build instead of leaving a warning. `symfony/process`, which runs the two
  commands, moves from `require-dev` to `require`. `docker/Dockerfile` installs both commands, and `docker/Caddyfile`,
  copied over the Caddyfile of the FrankenPHP image, serves the copies of a compiled file with
  `file_server { precompressed br zstd gzip }`, the rest going to `php_server` as before. `castor assets:precompressed`
  compiles the assets for prod and fails when a `.js` or `.css` file lacks one of its three copies; the new `assets`
  job of the continuous integration runs it. `doc/precompressed-assets.md` and its French mirror, listed in the README,
  describe the build, the web server, a check with `curl` by `Accept-Encoding`, and the proxies to trust
  (`SYMFONY_TRUSTED_PROXIES`, unset: none).
- `doc/messenger-production.md` and its French mirror, listed in the README: once `symfony/messenger` and
  `symfony/lock` are installed, what Doctrine, Redis and RabbitMQ each need in production — `redeliver_timeout` above
  the longest handler, `--keepalive`, `--sleep=0.1` with the `NOTIFY` of PostgreSQL, a stable Redis consumer name drawn
  from the supervisor, `prefetch_count` rather than `basic.get`, no `confirm_timeout` on Symfony 8.2.0 —, an example of
  `messenger.yaml` for each, handlers that a message handled twice leaves right, a lock of `symfony/lock` where a
  duplicate may run in parallel, and what `phil/newsletter-bundle`, `phil/notifications-bundle` and
  `phil/import-wizard` already guard.
- `doc/extension-points.md` and its French mirror: what an application built from the template changes first, where
  it lives, and what the rest of the template expects of it. The README gains a "Documentation" section that lists it,
  its "Requirements", "Contributing" and "License" headings lose their emoji so that `phil-dev check-docs` finds them,
  and its licence section names the holder, a Parler Haut Interagir Librement project.
- A `twig-next` job in the continuous integration, which never blocks: the tests on the beta of Twig 4, which
  EasyAdmin 5.11 accepts, taken under an inline alias inside the template's Twig 3 range (`TWIG_NEXT`, followed by
  hand).

### Changed

- `PDO::ATTR_EMULATE_PREPARES` is off in `config/packages/doctrine.yaml`: under MySQL, `pdo_mysql` no longer emulates
  the prepared statements, the server prepares them and returns typed values. PostgreSQL already prepared them on the
  server and SQLite ignores the option. The test suites pass on MySQL 8.4.
- Symfony 8.2.1 in the lock, its first maintenance release, the requirements kept at `^8.2`: among its fixes, a `$`
  in the path of an `access_control` entry or a firewall no longer matches before a trailing newline, and the
  comparison constraints of the Validator refuse a value they cannot compare instead of letting it pass.
- The entities of `src/` are found by the container scan of Symfony 8.2: `auto_discover_entities: true` next to
  `auto_mapping: true` in `config/packages/doctrine.yaml`, which no longer maps `App\Entity` by hand, and the bundles
  keep mapping their own entities. An entity is mapped wherever it lives in `src/`. `src/Entity/` is no longer excluded
  from the services in `config/services.yaml`, an exclusion that would hide the entities from the discovery; Symfony
  leaves them out of the container by itself. The new `EntityDiscoveryTest` checks that no `App\` namespace is mapped
  and that `User` is.
- The `/stimulus` page is declared with the `template:` key of Symfony 8.2 in `config/routes.yaml`, instead of
  `TemplateController` and its `template` default.

### Removed

- `validate_xml_mapping` from `config/packages/doctrine.yaml`: the template maps no entity in XML.

### Fixed

- Rector: PHPStan is held at 2.3.x in `vendor-bin/rector`, because PHPStan 2.4.0 crashes Rector 2.9.2
  (`array_values(null)` in `PhpDocNodeResolver`, on type aliases).

### Security

- `twig/markdown-extra` is required at `^3.31.1`, the release that fixes GHSA-cxp7-29fv-2j25.
- The image of `docker/Dockerfile` is to be built again, with `docker compose build --pull`, so that its floating tag
  `dunglas/frankenphp:1-php8.5` takes FrankenPHP 1.14.1, a security release that embeds the Mercure hub 1.1.7.
  `FRANKENPHP_CONFIG` in `compose.yaml` declares the worker by its `file`, without a `match` rule, builds no `root` from
  the request, and OPcache's JIT stays off: none of the three advisories of FrankenPHP (GHSA-2v8j-j26h-cpx5,
  GHSA-h69m-723r-5w86, GHSA-hg2f-3j3f-v3r3) reaches the template as it is shipped.
- EasyAdmin 5.11 (`^5.11`, locked at 5.11.0), which escapes the formatted value of `ColorField` in its `title`
  attribute and bounds the page number of an index; the advisories fixed in 5.10.1 and 5.10.2 (GHSA-c5xv-2j99-45jj,
  GHSA-79rr-99xc-qph7, GHSA-h56q-w6ch-5948, GHSA-mfxg-4563-r7p4, GHSA-h72x-jh3r-wmqj) can no longer be installed.

## [8.2.0] - 2026-11-29

### Changed

- Symfony 8.2.0, its stable release, instead of its release candidate: the Symfony components required at `^8.2`, kept
  on 8.2 by `extra.symfony.require`.

### Removed

- The `when@test` block of `config/packages/security.yaml` and its lowest work factors of the password hashers: from
  Symfony 8.2, the test environment uses them by itself.

## [8.2.0-RC3] - 2026-11-26

### Added

- `symfony/panther` 2.4 as a development requirement, its `ServerExtension` in `phpunit.dist.xml` and its variables in
  `.env.test`: the E2E suite, `HomePageTest`, opens the home page in Chrome on `localhost` and waits for the Stimulus
  controller of the header to set `data-theme` on `<html>` and hide the icon of the dark theme, which proves that the
  JavaScript of the page runs under the Content Security Policy. `castor test:e2e` runs it alone, with Chrome and
  chromedriver on the `PATH`; the suite is left out of the `suites` of `PHIL_CASTOR`, so `castor test`,
  `castor coverage`, `castor ci` and the continuous integration need no browser.

### Fixed

- The stylesheets, Pico CSS then `styles/app.css`, are linked from `base.html.twig` instead of imported by
  `assets/app.js`: AssetMapper turned each imported stylesheet into a `data:` module of the import map, which the
  Content Security Policy of NelmioSecurityBundle refuses, so the module `app`, Stimulus, Turbo and every controller
  never ran in a browser.

## [8.2.0-RC2] - 2026-11-26

### Added

- `RouteSmokeTest` in the functional suite, from `Phil\DevTools\Testing\RouteSmokeTesting`: every GET route answers
  under 500, a new route included as soon as it exists; it replaces `StaticRoutesSmokeTest`.
- `castor test:suite <name>`, one suite of `phpunit.dist.xml` by its name, and `castor taint`, the taint analysis of
  Psalm, installed in `vendor-bin/psalm/`.

### Changed

- `castor.php` imports the common tasks of `phil/dev-tools` (`vendor/phil/dev-tools/resources/castor/tasks.php`) and
  sets the suites, the coverage threshold and the YAML paths in its `PHIL_CASTOR` constant, with `lint:doctrine` run
  by `castor lint` and `test:schema` by `castor ci`; it keeps only the template's own tasks: the servers of the
  Symfony binary and Docker Compose, `go-prod`, `go-dev`, `purge`, `load-fixtures`, `test:schema`, `lint:doctrine` and
  `check-requirements`. The task names, and the ones the README and the GitHub Actions workflow call, stay the same.
  `test:coverage` reads the percentage of covered lines itself: `bin/coverage-checker.php` is gone, and PHPUnit writes
  its output without colors.
- `phil/dev-tools` ^0.2.1@alpha.
- Every requirement of `composer.json` and of `vendor-bin/*/composer.json` at its latest minor release: the Symfony
  components at `8.2.*`, `doctrine/dbal` ^4.6, `doctrine/doctrine-bundle` ^3.4, `doctrine/migrations` ^3.10,
  `doctrine/orm` ^3.8, `doctrine/persistence` ^4.2, `symfony/ux-turbo` and `symfony/stimulus-bundle` ^3.8,
  `twig/twig`, `twig/extra-bundle` and `twig/markdown-extra` ^3.31, `league/commonmark` ^2.10, `symfony/flex` ^2.12,
  `symfony/monolog-bundle` ^4.1, `symfony/cache-contracts` ^3.8, `zenstruck/foundry` ^2.17, PHPUnit ^13.4, ParaTest
  ^7.30, `ergebnis/phpunit-slow-test-detector` ^2.29, `bamarni/composer-bin-plugin` ^1.9, `symfony/maker-bundle`
  ^1.68, Infection ^0.35, Rector ^2.9, `phpstan/phpstan-doctrine` ^2.1, composer-normalize ^2.59, Twig-CS-Fixer ^4.2,
  TwigStan ^0.2.8 and composer-unused ^0.9.9.
- The configuration back in YAML: `config/packages/*.yaml` with `when@dev`, `when@test` and `when@prod` blocks,
  `config/routes.yaml`, `config/routes/*.yaml` and `config/services.yaml`; only `config/bundles.php` and
  `config/preload.php` stay PHP. `castor lint:yaml` checks `config/` too.

## [8.2.0-RC1] - 2026-11-25

### Added

- Everything MicroSymfony gives: Doctrine ORM with a `User` entity, its Foundry factory and story, the examples, the
  five test suites, Castor tasks, the quality gates of `phil/dev-tools`, `compose.yaml` with FrankenPHP in worker mode
  and PostgreSQL, MySQL documented as the other choice.
- Accounts: sign-up with a Symfony form and its validation, form sign-in with CSRF and throttling, sign-out by POST
  with CSRF, an account page, `ROLE_ADMIN` above `ROLE_USER`, `user_checker_on_refresh` on the firewall, the session
  keeping a crc32c of the password hash.
- A migration adding the roles of the users, described through the DBAL schema API.
- Fixtures with an administrator and a member whose passwords the README gives, for development only.
- An EasyAdmin dashboard for `ROLE_ADMIN`, with the users listed and shown.
- Security headers and a Content Security Policy with a nonce by NelmioSecurityBundle; cross-origin requests on
  `/api/` only by NelmioCorsBundle.
- A KnpMenu main menu, English and French translations chosen from the browser's language, the Timestampable extension,
  Sentry in production.
- The PHIL identity in the layout: logo, copyright of Parler Haut, Interagir Librement, light and dark themes on Pico CSS.
- The security files of `phil/dev-tools` in `.github/`: Dependabot with a cooldown of seven days, the OpenSSF
  Scorecard and zizmor; the actions of every workflow pinned to a commit, the checkout without credentials.

### Changed

- Symfony 8.2 from its first release candidate, on PHP 8.5 or later, every other dependency at its latest version.
- The configuration in PHP files, the tasks in Castor only, no script in `composer.json`.
- `castor lint:doctrine` checks the Doctrine mapping only, so the lint job runs without a database;
  `castor test:schema` runs the migrations on a fresh SQLite database and compares its schema with the mapping, in
  `castor ci` and in the tests job of the workflow.

### Removed

- Tailwind, Flowbite, Scrutinizer, Biome as a bundle and the YAML configuration.

## [7.0.1] - 2024-02-24

### Changed

- Upgrade Symfony to 7.0.4

### Fixed

- Fix CI Workflow
- Fix PHPUnit 11 change in php-cs-fixer

## [7.0.0] - 2024-02-24

Now the major and minor version is sync with the symfony major and minor version

### Added

- Add symfony/requirements-checker 2.0
- Add bamarni/composer-bin-plugin
- Add many functions to Castor

### Changed

- Upgrade requirement to PHP 8.3
- Upgrade Symfony to 7.0
- Upgrade Twig to 3.8
- Upgrade PHPUnit to 11
- Upgrade Castor to 0.13
- Upgrade to Rector to 1.0
- Upgrade Symfony Maker to 1.55
- Move PHP CS Fixer to use bamarni/composer-bin-plugin
- Better .gitignore
- More pleasing configurations for PHP CS Fixer
- More pleasing configurations for Rector

### Removed

- No more Annotations, all in Attributes

## [0.2.0] - 2023-11-16

### Added

- Add symfony/panther
- Add symfony/var-dumper

### Changed

- Upgrade to Symfony 6.3.8
- Update Rector Config
- Rename phpstan.neon (for local only) to phpstan.dist.neon
- Upgrade Flex to 2.4.1
- Upgrade MonologBundle to 3.10.0
- Upgrade StimulusBundle to 2.13.2
- Upgrade PhpCsFixer to 3.38.2

### Fixed

- Fix Others Skeletons Sections in README.md
- Fix Demo URLs in README.md

## [0.1.2] - 2023-09-19

### Fixed

- Fix Others Skeletons Sections in README.md
- Fix Demo URLs in README.md

## [0.1.1] - 2023-09-14

### Fixed

- Fix texts in README.md
- Fix URLs in README.md

## [0.1.0] - 2023-09-13

First beta release
