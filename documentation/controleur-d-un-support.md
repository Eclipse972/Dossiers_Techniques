# Le contrôleur d'un support

Chaque support a son contrôleur. Il décide quelles pages existent et leur fournit leurs données. Le travail de rendu est fait par la classe mère `SupportControleur`.

`{pti_nom}` désigne le nom du support en kebab-case, par exemple `pince-de-robot`. Voir [créer un dossier technique](creer-dossier-technique.md).

## Emplacement et nom
- Fichier : `src/Controleur/{Nom}Controleur.php`
- Classe : `{Nom}Controleur`, en PascalCase, sans article ni « de » (`PinceRobotControleur` pour la pince de robot, `CricBouteilleControleur` pour le cric bouteille)
- Namespace : `DossiersTechniques\Controleur`
- Elle étend `SupportControleur`

Le nom du fichier doit être identique au nom de la classe : le chargement est automatique (autoload PSR-4 déclaré dans `composer.json`). Il n'y a rien à ajouter dans `src/config/dependances.php` : le conteneur PHP-DI crée le contrôleur tout seul, à condition que son constructeur demande uniquement `Twig`.

## Le constructeur et `hydrate()`
Le constructeur appelle `hydrate()` avec 4 valeurs :

| Paramètre | Rôle | Exemple |
|---|---|---|
| `$nom` | nom du support **en minuscules**, inséré dans des phrases (« Dossier technique de la pince de robot ») | `'pince de robot'` |
| `$du` | article contracté qui précède le nom, **avec l'espace final** : `"du "`, `"de la "` ou `"de l'"` | `"de la "` |
| `$dossier` | le pti_nom, qui sert d'URL et de nom de dossier | `'pince-de-robot'` |
| `$logo` | nom du fichier image du logo, dans `public/supports/{pti_nom}/images/` | `'pince.png'` |

Les templates assemblent `{{ du }}{{ support }}`. Un article sans espace final donnerait « de lapince de robot ».

## Les 4 méthodes obligatoires
Elles sont abstraites dans `SupportControleur` : la classe ne fonctionne pas sans elles.

| Méthode | Page | Rendu à appeler |
|---|---|---|
| `aPropos` | `/{pti_nom}` | `renduApropos(...)` |
| `miseEnSituation` | `/{pti_nom}/mise-en-situation` | `renduPageMiseEnSituation($reponse)` |
| `dessinDensemble` | `/{pti_nom}/dessin-densemble` | `renduDessinDensemble($reponse)` |
| `nomenclature` | `/{pti_nom}/nomenclature` | `renduNomenclature(...)` |

Tant qu'une page n'est pas prête, sa méthode peut renvoyer `renduPageEnConstruction($requete, $reponse)`. Une méthode obligatoire dont la page n'est pas encore publiée peut même ne pas avoir de route.

## Squelette complet
Copier ce squelette, puis remplacer `MonSupport`, `mon-support` et les textes.

```php
<?php
/**
 * Contrôleur de mon support
 */
namespace DossiersTechniques\Controleur;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;
use DossiersTechniques\Modele\Nomenclature;

class MonSupportControleur extends SupportControleur
{
    /**
     * Constructeur : initialise le support.
     *
     * @param Twig $vue Moteur de templates Twig
     */
    public function __construct(Twig $vue)
    {
        parent::__construct($vue);
        $this->hydrate('mon support', 'du ', 'mon-support', 'logo.png');
    }

    /**
     * Affiche la page 'à propos'
     *
     * @route /mon-support
     */
    public function aPropos(Request $requete, Response $reponse): Response
    {
        return $this->renduApropos($reponse, 'mon-support.zip', [], []);
    }

    /**
     * Affiche la page de mise en situation.
     *
     * @route /mon-support/mise-en-situation
     */
    public function miseEnSituation(Request $requete, Response $reponse): Response
    {
        return $this->renduPageMiseEnSituation($reponse);
    }

    /**
     * Affiche la page du dessin d'ensemble.
     *
     * @route /mon-support/dessin-densemble
     */
    public function dessinDensemble(Request $requete, Response $reponse): Response
    {
        return $this->renduDessinDensemble($reponse);
    }

    /**
     * Affiche la page de nomenclature.
     *
     * @route /mon-support/nomenclature
     */
    public function nomenclature(Request $requete, Response $reponse): Response
    {
        Nomenclature::creer();
        Nomenclature::ajouterLigne(1, 'Corps', 1, 'corps.EASM');
        Nomenclature::ajouterLigne(2, 'Vis', 2, 'vis.EPRT', 'Acier');
        return $this->renduNomenclature($reponse, Nomenclature::preparerVue($this->dossier));
    }
}
```

## Les paramètres de `renduApropos()`
`renduApropos($reponse, $archiveZip, $descriptionZip, $listeLien)`

| Paramètre | Contenu |
|---|---|
| `$archiveZip` | nom de l'archive, relatif au dossier du support (`'mon-support.zip'`), ou `null` s'il n'y en a pas : la page affiche alors « Archive zip non disponible » |
| `$descriptionZip` | liste de phrases décrivant les particularités de la maquette, par exemple `["par défaut le corps est caché", "rajout d'une contrainte limite"]`. Le HTML est accepté. |
| `$listeLien` | liste de liens associés, chacun sous la forme `['url' => '...', 'texte' => '...']` |

La page annonce toujours que la maquette comporte une configuration éclatée et le dessin d'ensemble. `$descriptionZip` ne sert qu'à ajouter les **autres** particularités. Une liste vide `[]` est donc normale. Même chose pour `$listeLien` : la page affiche « Aucun lien associé ».

## La nomenclature
Les lignes se déclarent avec la classe `Nomenclature` (voir [pages d'un dossier technique](pages-d-un-dossier-technique.md)). Chaque ligne désigne un fichier eDrawing de `public/supports/{pti_nom}/fichiers/` et, par convention, une image de même nom dans `images/`.

## Les pages facultatives
Une page facultative est une méthode de plus dans le contrôleur, qui appelle l'un des rendus de `SupportControleur` :

```php
/**
 * Affiche la page de fonctionnement.
 *
 * @route /mon-support/fonctionnement
 */
public function fonctionnement(Request $requete, Response $reponse): Response
{
    return $this->renduPageFonctionnement($reponse);
}

/**
 * Affiche la page de l'éclaté.
 *
 * @route /mon-support/eclate
 */
public function eclate(Request $requete, Response $reponse): Response
{
    return $this->renduEclate($reponse, 'mon-support', 'eclate-mon-support');
}
```

Pour chaque page facultative, il faut aussi une **route** (voir [créer un dossier technique](creer-dossier-technique.md), étape 5) et un **lien dans le menu** (voir [templates d'un support](templates-d-un-support.md)).

## Conventions de code
- Chaque méthode porte un bloc PHPDoc (voir [documentation du code](documentation.md)).
- Chaque méthode qui affiche une page porte une ligne `@route /chemin/complet` dans son PHPDoc. Cette annotation permet de comparer les contrôleurs et `src/config/routes.php` pour détecter une route oubliée ou erronée.
- Noms de méthodes en camelCase, sans accent (voir [conventions de nommage](conventions-de-nommage.md)).
- Le plus simple pour créer un contrôleur est de copier un contrôleur existant, comme `PinceRobotControleur.php`, et d'adapter les textes.
