# Créer un dossier technique

Un dossier technique présente un support (un mécanisme) à partir de sa maquette numérique.

## En résumé
- [ ] 1. Choisir le pti_nom
- [ ] 2. Préparer les fichiers et les déposer dans `public/supports/{pti_nom}/`
- [ ] 3. Créer les templates dans `src/Vue/supports/{pti_nom}/`
- [ ] 4. Créer le contrôleur `src/Controleur/{Nom}Controleur.php`
- [ ] 5. Ajouter les routes dans `src/config/routes.php`
- [ ] 6. Ajouter la vignette dans la page d'accueil
- [ ] 7. Publier sur le développement, contrôler, publier en production

Le détail de chaque étape est ci-dessous.

## Le pti_nom du support

Le pti_nom est un nom en kebab-case associé au support, par exemple `pince-de-robot`.
**Il se choisit en premier**, car tout le reste en dépend :
- l'URL de base : `/pince-de-robot`
- le dossier des fichiers : `public/supports/pince-de-robot/`
- le dossier des templates : `src/Vue/supports/pince-de-robot/`
- les noms qui en découlent : l'archive zip `pince-de-robot.zip` et l'image du dessin d'ensemble `dessin-pince-de-robot.png`

Dans le code, le pti_nom est la valeur passée en 3ᵉ paramètre à `hydrate()`, stockée dans la propriété `$dossier` du contrôleur. C'est aussi la clé `dossier` de la liste de la page d'accueil.

Règles :
- minuscules, sans accent, en toutes lettres (pas de sigle), mots séparés par des tirets
- unique, puisqu'il forme l'URL
- à ne plus changer ensuite, car cela casserait les liens existants

**Conséquence sur le nom de l'archive :** le nom de l'archive zip n'est pas choisi, il est **imposé** par le pti_nom. Le contrôleur ne reçoit pas ce nom : il le calcule à partir du pti_nom. Choisir le pti_nom revient donc à nommer l'archive `{pti_nom}.zip`. Une archive portant un autre nom ne sera jamais trouvée par le site.

À ne pas confondre avec :
- le nom de la classe du contrôleur, en PascalCase (`PinceRobotControleur`)
- le nom du support en minuscules (`pince de robot`), passé à `hydrate()` pour être inséré dans des phrases
- le nom affiché sur la page d'accueil (« Pince de robot »), dans la liste de `AutrePageControleur::accueil()`

## Avant de commencer
- La maquette SolidWorks avec une configuration éclatée de l'assemblage
- Le dessin d'ensemble (`.EDRW`)
- Les images `.png` à fond transparent
- L'archive zip de la maquette (facultative)

Voir [préparer la maquette](preparer-la-maquette.md) pour savoir quoi produire et comment nommer les fichiers.

## Étapes
1. **Choisir le pti_nom** (voir ci-dessus).
2. **Fichiers** : créer `public/supports/{pti_nom}/` avec `images/` et `fichiers/`, puis y déposer les fichiers.
   Voir [préparer la maquette](preparer-la-maquette.md) et [fichiers d'un support](fichiers-d-un-support.md).
3. **Templates** : créer `src/Vue/supports/{pti_nom}/` contenant
   - `menu.html` : la liste des liens du menu
   - `mise-en-situation.html.twig` : la page d'entrée
   - un fichier par page ordinaire (`fonctionnement.html.twig`, ...)

   Voir [templates d'un support](templates-d-un-support.md).
4. **Contrôleur** : créer `src/Controleur/{Nom}Controleur.php`.
   - La classe étend `SupportControleur`.
   - Son constructeur appelle `hydrate()` avec le nom en minuscules, l'article (`"du "`, `"de la "` ou `"de l'"`), le pti_nom et l'image logo.
   - Elle définit les 4 méthodes obligatoires : `aPropos`, `miseEnSituation`, `dessinDensemble`, `nomenclature`.
   - Le plus simple est de copier un contrôleur existant, par exemple `PinceRobotControleur.php`.

   Voir [contrôleur d'un support](controleur-d-un-support.md) (squelette complet) et [pages d'un dossier technique](pages-d-un-dossier-technique.md).
5. **Routes** : dans `src/config/routes.php`, ajouter le `use` du contrôleur puis un groupe de routes.
   Aucune autre déclaration n'est nécessaire : le contrôleur est chargé et instancié automatiquement.
6. **Accueil** : dans `AutrePageControleur::accueil()`, ajouter une ligne au tableau `$listeSupport` :
   `['nom' => 'Mon support', 'image' => 'logo.png', 'dossier' => 'mon-pti-nom']`.
   - `nom` : le nom affiché sous la vignette, avec une majuscule initiale
   - `image` : cherchée dans `public/supports/{pti_nom}/images/`
   - la liste suit l'ordre alphabétique des noms
   - un clic sur la vignette ouvre la page `/{pti_nom}/mise-en-situation`
7. **Contrôle** : publier sur le site de développement, vérifier toutes les pages et les téléchargements, puis publier en production.
   Voir [publier le site](publier-le-site.md) (commande de publication et liste de contrôle).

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

Les groupes de routes sont rangés dans l'ordre alphabétique des supports, comme les `use` en tête du fichier.
