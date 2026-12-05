# Créer un dossier technique

Un dossier technique présente un support (un mécanisme) à partir de sa maquette numérique.

## Le pti_nom du support

Le pti_nom est un nom en kebab-case associé au support, par exemple `pince-de-robot`.
**Il se choisit en premier**, car tout le reste en dépend :
- l'URL de base : `/pince-de-robot`
- le dossier des fichiers : `public/supports/pince-de-robot/`
- le dossier des templates : `src/Vue/supports/pince-de-robot/`
- les noms de l'archive zip et de certains fichiers : `pince-de-robot.zip`, `dessin-pince-de-robot.png`

Dans le code, le pti_nom est la valeur passée en 3ᵉ paramètre à `hydrate()`, stockée dans la propriété `$dossier` du contrôleur. C'est aussi la clé `dossier` de la liste de la page d'accueil.

Règles :
- minuscules, sans accent, en toutes lettres (pas de sigle), mots séparés par des tirets
- unique, puisqu'il forme l'URL
- à ne plus changer ensuite, car cela casserait les liens existants

À ne pas confondre avec :
- le nom de la classe du contrôleur, en PascalCase (`PinceRobotControleur`)
- le nom affiché du support (« Pince de robot »), passé à `hydrate()` et à la liste de l'accueil

## Avant de commencer
- La maquette SolidWorks avec une configuration éclatée de l'assemblage
- Le dessin d'ensemble (`.EDRW`)
- Les images `.png` à fond transparent
- L'archive zip de la maquette (facultative)

## Étapes
1. **Choisir le pti_nom** (voir ci-dessus).
2. **Fichiers** : créer `public/supports/{pti_nom}/` avec `images/` et `fichiers/`, puis y déposer les fichiers.
   Voir [fichiers d'un support](fichiers-d-un-support.md).
3. **Templates** : créer `src/Vue/supports/{pti_nom}/` contenant
   - `menu.html` : la liste des liens du menu
   - `mise-en-situation.html.twig` : la page d'entrée
   - un fichier par page ordinaire (`fonctionnement.html.twig`, ...)
4. **Contrôleur** : créer `src/Controleur/{Nom}Controleur.php`.
   - La classe étend `SupportControleur`.
   - Son constructeur appelle `hydrate()` avec le nom affiché, l'article (`"du "`, `"de la "` ou `"de l'"`), le pti_nom et l'image logo.
   - Elle définit les 4 méthodes obligatoires : `aPropos`, `miseEnSituation`, `dessinDensemble`, `nomenclature`.
   - Le plus simple est de copier un contrôleur existant, par exemple `PinceRobotControleur.php`.

   Voir [pages d'un dossier technique](pages-d-un-dossier-technique.md).
5. **Routes** : dans `src/config/routes.php`, ajouter le `use` du contrôleur puis un groupe de routes.
   Aucune autre déclaration n'est nécessaire.
6. **Accueil** : dans `AutrePageControleur::accueil()`, ajouter une ligne au tableau `$listeSupport` :
   `['nom' => 'Mon support', 'image' => 'logo.png', 'dossier' => 'mon-pti-nom']`.
   L'image est cherchée dans `public/supports/{pti_nom}/images/`.
7. **Contrôle** : publier sur le site de développement, vérifier toutes les pages et les téléchargements, puis publier en production.

## Exemple de routes minimales
```php
use DossiersTechniques\Controleur\MonSupportControleur;

// dossier technique de mon support
$app->group('/mon-pti-nom', function($group) {
    $group->get('',                   [MonSupportControleur::class, 'aPropos']);
    $group->get('/mise-en-situation', [MonSupportControleur::class, 'miseEnSituation']);
    $group->get('/dessin-densemble',  [MonSupportControleur::class, 'dessinDensemble']);
    $group->get('/nomenclature',      [MonSupportControleur::class, 'nomenclature']);
});
```
