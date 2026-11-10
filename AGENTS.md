# AGENTS.md

## Vue d'ensemble
- Monolithe Laravel 10 pour le site francophone **TDS TRAINING** : catalogue/inscription aux formations côté public, plus un back-office authentifié.
- Stack : PHP `^8.2`, Laravel 10, Jetstream 2 + Fortify, Livewire 2, Sanctum. Frontend : Laravel Mix 6 + Tailwind 2 (JIT).
- Les routes publiques sont dans `routes/web.php` et sont majoritairement nommées `root_*`. Le back-office est sous `/tableau-de-bord/*` (`app/Http/Controllers/Admin`, vues dans `resources/views/dashboard`). `/dashboard` est une route Jetstream par défaut inutilisée ; après connexion, la redirection va vers `/verification-auth` via `RouteServiceProvider::HOME`.

## Commandes
- Installer les dépendances PHP avec `composer install` ; les dépendances frontend avec `npm install`.
- Le `composer.lock` a été ajusté pour PHP 8.5 (`cocur/slugify` 4.7.1, `nette/schema` 1.4.0, `nette/utils` 4.1.6). Ne pas lancer de `composer update` global : Laravel 10 est EOL et Composer 2.10 le bloque pour avis de sécurité ; mettre à jour uniquement les paquets ciblés avec `--with-dependencies --no-audit --no-blocking`.
- Compiler les assets avec `npm run dev` (ou `watch` / `prod`). Mix compile `resources/js/app.js` et `resources/css/app.css` vers `public/js` / `public/css` ; ne pas modifier ces fichiers générés ni les fichiers de thème/vendor sous `public/`.
- Lancer `php artisan migrate`, puis `php artisan storage:link`. Les helpers d'images dans `app/Helpers.php` stockent sur le disque `public` et les vues attendent des URL `/storage/...`.
- Lancer le serveur local avec `php artisan serve`.
- `app/Helpers.php` est autoloadé globalement via `autoload.files` dans `composer.json` ; relancer `composer dump-autoload` après avoir modifié les helpers.
- Utiliser `php artisan route:list` pour inspecter les routes ; les noms et chemins sont hétérogènes (chemins en français, mélange de `root_*` et de noms de ressources).

## Environnement et base de données
- `.env` est ignoré par Git mais présent localement ; configurer des identifiants `DB_*` fonctionnels avant de lancer Artisan ou les tests. `config/services.php` lit `RECAPTCHA_SITE_KEY` / `RECAPTCHA_SECRET_KEY`, absents de `.env.example`.
- Les migrations sont la source de vérité du schéma. `sql.sql` est un dump obsolète de 12 tables et `technodata_db_*.sql.zip` contient un schéma sans rapport (teams/achievements/biblies) ; importer l'un ou l'autre induit en erreur.
- Tous les appels de `DatabaseSeeder` sont commentés : `migrate --seed` ne crée aucun utilisateur, catégorie ou formation. `UsersTableSeeder` existe mais n'est jamais appelé.
- Les routes du back-office ne sont protégées que par `auth`. Il n'y a pas de middleware de rôle/admin, même si la colonne `users.role` existe.
- `TrackPageVisits` est un middleware global qui écrit dans `page_visits` uniquement après consentement aux cookies analytics. Les commandes quotidiennes `send:reminder-emails` et `analytics:clean` sont planifiées dans `app/Console/Kernel.php` et nécessitent un scheduler/cron en production.

## Tests
- Lancer toute la suite avec `php artisan test` (ou `vendor/bin/phpunit`). Lancer un fichier avec `php artisan test tests/Feature/ExampleTest.php` et un seul test avec `php artisan test --filter=ExampleTest`.
- **Attention à la base de test :** `phpunit.xml` laisse les surcharges sqlite `DB_CONNECTION` / `DB_DATABASE` commentées, et les tests Feature utilisent `RefreshDatabase`. Les tests migrent donc de zéro la base MySQL configurée dans `.env`. Configurer une base de test dédiée, ou activer/configurer sqlite, avant de lancer la suite.

## Conventions
- Les composants Livewire 2 vont dans `app/Http/Livewire` (pas `app/Livewire`), avec les vues Blade dans `resources/views/livewire` ; les appeler via `<livewire:...>`.
- Les slugs sont générés par `cviebrock/eloquent-sluggable` depuis `nom` sur `Categorie` et `Formation` ; ne pas les renseigner à la main.
- Garder les textes affichés, messages de validation et messages flash en français ; les traductions sont dans `resources/lang/fr`.
- Le style PHP suit le preset Laravel de StyleCI (`.styleci.yml`) avec indentation de 4 espaces et LF (`.editorconfig`). Aucun script local de lint/format n'est configuré.
