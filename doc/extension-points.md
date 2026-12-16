# Extension points

WebSymfony is a template: an application starts from a copy and owns every file of it. This page lists what an
application usually changes first, where it lives, and what the rest of the template expects of it.

## Accounts

| What | Where | What the template expects |
|---|---|---|
| The user and its fields | [`User`](../src/Entity/User.php), [`UserRepository`](../src/Repository/UserRepository.php) | A Doctrine entity anywhere in `src/`, found by `auto_discover_entities`; a field added to it needs a migration (`bin/console make:migration`), which `castor test:schema` checks against the mapping |
| The roles | `role_hierarchy` of [`security.yaml`](../config/packages/security.yaml) | `ROLE_ADMIN` above `ROLE_USER`; `/admin` asks for the first, `/account` for the second, in `access_control` |
| The sign-up and its fields | [`SignupAction`](../src/Controller/Security/SignupAction.php), [`SignupForm`](../src/Form/Type/SignupForm.php) | The form keeps its CSRF token; the password goes through the `auto` hasher |
| The users of the dev and test databases | [`UserFactory`](../src/Factory/UserFactory.php), [`AppStory`](../src/Story/AppStory.php) | Foundry loads them with `castor load-fixtures`; the functional tests sign in with them |

## Pages and navigation

| What | Where | What the template expects |
|---|---|---|
| A page | an invokable controller in [`src/Controller`](../src/Controller), its template in `templates/` | The route is named after the class, as `HomeAction::class`; `RouteSmokeTest` requests every route without a parameter |
| The main menu | [`MainMenuBuilder`](../src/Menu/MainMenuBuilder.php) | One `#[AsMenuBuilder(name: 'main')]` method; each label is a key of `translations/messages.*.yaml` |
| The administration | [`DashboardController`](../src/Controller/Admin/DashboardController.php), [`UserCrudController`](../src/Controller/Admin/UserCrudController.php) | A CRUD controller of EasyAdmin per entity, linked from `configureMenuItems()` |
| The layout | [`base.html.twig`](../templates/base.html.twig) | The scripts and styles keep the nonce of the Content Security Policy |
| The languages | [`translation.yaml`](../config/packages/translation.yaml), [`translations`](../translations) | Each key in English and French |

## Security and the outside

| What | Where | What the template expects |
|---|---|---|
| The security headers and the Content Security Policy | [`nelmio_security.yaml`](../config/packages/nelmio_security.yaml) | A source added for a script or a style is added on purpose; inline code carries the nonce |
| Cross-origin requests | [`nelmio_cors.yaml`](../config/packages/nelmio_cors.yaml) | Allowed on `/api/` only |
| The error reports | [`sentry.yaml`](../config/packages/sentry.yaml) | Sent in production only, when `SENTRY_DSN` is set |

## Tasks and quality gates

| What | Where | What the template expects |
|---|---|---|
| A task | [`castor.php`](../castor.php) | Each task through Castor; `composer.json` holds no task script |
| An exception to a shared gate | [`phil-dev.php`](../phil-dev.php) | A library used by `src/` is added to `deptrac.allow` after `composer.json` requires it; a package used only by the configuration goes to `unused.ignore` |
| A tooling file of the template | `.github/workflows`, `docker`, `vendor-bin`, the configurations of the gates | Kept as the template ships it; `castor template:drift` lists each change as a drift, so a change made on purpose is noted (README, "Upgrading from the template") |
