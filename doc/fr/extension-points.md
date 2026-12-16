<!-- phil-dev source-sha256=0ce7ba02762715592dcec01d607206ae7721aebaca391037795803fdd978404a -->
# Points d'extension

WebSymfony est un gabarit : une application part d'une copie et en possède chaque fichier. Cette page dit ce qu'une
application change d'abord, où cela se trouve, et ce que le reste du gabarit en attend.

## Comptes

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| L'utilisateur et ses champs | [`User`](../../src/Entity/User.php), [`UserRepository`](../../src/Repository/UserRepository.php) | Une entité Doctrine n'importe où dans `src/`, trouvée par `auto_discover_entities` ; un champ ajouté demande une migration (`bin/console make:migration`), que `castor test:schema` compare au mapping |
| Les rôles | `role_hierarchy` de [`security.yaml`](../../config/packages/security.yaml) | `ROLE_ADMIN` au-dessus de `ROLE_USER` ; `/admin` demande le premier, `/account` le second, dans `access_control` |
| L'inscription et ses champs | [`SignupAction`](../../src/Controller/Security/SignupAction.php), [`SignupForm`](../../src/Form/Type/SignupForm.php) | Le formulaire garde son jeton CSRF ; le mot de passe passe par le hacheur `auto` |
| Les utilisateurs des bases de dev et de test | [`UserFactory`](../../src/Factory/UserFactory.php), [`AppStory`](../../src/Story/AppStory.php) | Foundry les charge avec `castor load-fixtures` ; les tests fonctionnels se connectent avec eux |

## Pages et navigation

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| Une page | un contrôleur invocable dans [`src/Controller`](../../src/Controller), son gabarit Twig dans `templates/` | La route porte le nom de la classe, comme `HomeAction::class` ; `RouteSmokeTest` demande chaque route sans paramètre |
| Le menu principal | [`MainMenuBuilder`](../../src/Menu/MainMenuBuilder.php) | Une méthode `#[AsMenuBuilder(name: 'main')]` ; chaque libellé est une clé de `translations/messages.*.yaml` |
| L'administration | [`DashboardController`](../../src/Controller/Admin/DashboardController.php), [`UserCrudController`](../../src/Controller/Admin/UserCrudController.php) | Un contrôleur CRUD d'EasyAdmin par entité, lié depuis `configureMenuItems()` |
| La mise en page | [`base.html.twig`](../../templates/base.html.twig) | Les scripts et les styles gardent le nonce de la politique de sécurité du contenu |
| Les langues | [`translation.yaml`](../../config/packages/translation.yaml), [`translations`](../../translations) | Chaque clé en anglais et en français |

## Sécurité et extérieur

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| Les en-têtes de sécurité et la politique de sécurité du contenu | [`nelmio_security.yaml`](../../config/packages/nelmio_security.yaml) | Une source ajoutée pour un script ou un style l'est exprès ; le code en ligne porte le nonce |
| Les requêtes d'une autre origine | [`nelmio_cors.yaml`](../../config/packages/nelmio_cors.yaml) | Permises sur `/api/` seulement |
| Les rapports d'erreur | [`sentry.yaml`](../../config/packages/sentry.yaml) | Envoyés en production seulement, quand `SENTRY_DSN` est défini |

## Tâches et portes de qualité

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| Une tâche | [`castor.php`](../../castor.php) | Chaque tâche passe par Castor ; `composer.json` ne porte aucun script de tâche |
| Une exception à une porte commune | [`phil-dev.php`](../../phil-dev.php) | Une bibliothèque employée par `src/` s'ajoute à `deptrac.allow` une fois requise par `composer.json` ; un paquet employé seulement par la configuration va dans `unused.ignore` |
| Un fichier d'outillage du gabarit | `.github/workflows`, `docker`, `vendor-bin`, les configurations des portes | Gardé tel que le gabarit le livre ; `castor template:drift` signale chaque changement comme un écart, donc un changement voulu est noté (README, « Mise à niveau depuis le gabarit ») |
