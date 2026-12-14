# Les templates d'un support

Les pages d'un support sont composées de deux sortes de templates :
- les **templates globaux**, dans `src/Vue/`, qui fournissent la structure commune (en-tête, logo, menu)
- les **fichiers propres au support**, dans `src/Vue/supports/{pti_nom}/`, qui fournissent le contenu et le menu

`{pti_nom}` désigne le nom du support en kebab-case, par exemple `pince-de-robot`. Voir [créer un dossier technique](creer-dossier-technique.md).

## Contenu du dossier d'un support
```
src/Vue/supports/{pti_nom}/
├── menu.html                       # le menu de navigation (obligatoire)
├── mise-en-situation.html.twig     # la page d'entrée (obligatoire)
├── fonctionnement.html.twig        # facultatif
└── ...                             # une page ordinaire = un fichier
```

Ces fichiers ne contiennent **que le contenu** : ni `<html>`, ni `<head>`, ni menu. Le template global l'insère dans la page.

## Le menu (`menu.html`)
C'est une liste à puces `<ul>` de liens, avec des URL absolues commençant par le pti_nom. Exemple minimal :

```html
<ul>
	<li><a href="/mon-support/mise-en-situation">Mise en situation</a></li>
	<li><a href="/mon-support/fonctionnement">Fonctionnement</a></li>
	<li><a href="/mon-support/nomenclature">Nomenclature</a></li>
	<li><a href="/mon-support/eclate">Éclaté</a></li>
</ul>
```

Un élément peut avoir un sous-menu : une seconde liste `<ul>` placée **à l'intérieur** du `<li>` parent.

```html
<li><a href="/mon-support/classe-equivalence">Classes d'équivalence</a>
	<ul>
		<li><a href="/mon-support/classe-equivalence/bati">bâti</a></li>
		<li><a href="/mon-support/classe-equivalence/piston">piston</a></li>
	</ul>
</li>
```

Le script `public/JS/gerer-menu.js` met en valeur la page courante :
- un élément du premier niveau est actif si l'URL courante **commence par** son lien ; ses sous-pages sont donc regroupées sous un même préfixe (`/mon-support/classe-equivalence/...`)
- le sous-menu d'un élément actif est déployé, les autres restent repliés
- un élément du sous-menu est actif si l'URL correspond **exactement** à son lien

Conséquences :
- deux éléments du premier niveau dont l'un est le début de l'autre (`/x/fonctionnement` et `/x/fonctionnement-bis`) seraient actifs en même temps : à éviter
- chaque `<li>` du premier niveau contient directement un lien `<a>`
- la page « à propos » (`/{pti_nom}`) n'est pas dans le menu : on y accède par le logo
- chaque lien du menu doit correspondre à une route existante, sinon l'élève arrive sur une page « Page introuvable »

## La mise en situation (`mise-en-situation.html.twig`)
C'est le point d'entrée du dossier technique : la page d'accueil du site et le logo y mènent. Elle est donc obligatoire.

Exemple :

```twig
<h1>Mise en situation</h1>
<p>La pince de robot est un organe de préhension. Elle saisit des pièces et se trouve en bout de bras manipulateur.</p>
<img src="/supports/{{ dossier }}/images/pince.png" alt="Mise en situation" height="400px" class="association">
```

## Les variables disponibles dans les fichiers du support
Twig reçoit ces variables à chaque affichage d'une page de support :

| Variable | Valeur | Exemple |
|---|---|---|
| `dossier` | le pti_nom | `pince-de-robot` |
| `support` | nom en minuscules | `pince de robot` |
| `du` | article contracté | `de la ` |
| `logo` | fichier du logo | `pince.png` |

Utiliser `{{ dossier }}` dans les chemins plutôt que d'écrire le pti_nom en dur : le fichier reste valable s'il est copié pour un autre support.

Ces fichiers peuvent aussi être du **HTML pur** : l'extension est alors `.html` au lieu de `.html.twig` (le contrôleur donne le nom complet, extension comprise, à `renduPageOrdinaire()`).

## Les pages ordinaires
Une page ordinaire est un fichier de contenu dans le dossier du support. Le contrôleur l'affiche ainsi :

```php
return $this->renduPageOrdinaire($reponse, 'mon-fichier.html.twig');
```

Les méthodes `renduPageMiseEnSituation()` et `renduPageFonctionnement()` sont des raccourcis pour `mise-en-situation.html.twig` et `fonctionnement.html.twig`.

## Les templates globaux
Le nom d'un template global commence par un nombre qui indique sa filiation (voir [numérotation des templates](numerotation-des-templates.md)).

| Template | Rôle | Méthode de `SupportControleur` |
|---|---|---|
| `1-base.html.twig` | structure de toutes les pages | |
| `11-base-avec-nav.html.twig` | base avec en-tête, logo et menu | |
| `111-nomenclature.html.twig` | tableau de nomenclature | `renduNomenclature` |
| `112-pageDT.html.twig` | insère le fichier d'une page ordinaire | `renduPageOrdinaire`, `renduPageMiseEnSituation`, `renduPageFonctionnement` |
| `113-en-construction.html.twig` | page provisoire | `renduPageEnConstruction` |
| `114-dessin-densemble.html.twig` | dessin d'ensemble | `renduDessinDensemble` |
| `115-eclate.html.twig` | éclaté téléchargeable | `renduEclate` |
| `116-page-image.html.twig` | titre, textes et image | `renduPageImage` |
| `117-association-image-fichier.html.twig` | image cliquable qui télécharge un fichier | `renduPageImageFichier` |
| `12-home.html.twig` | page d'accueil, liste des supports | |
| `13-page-a-propos.html.twig` | page « à propos » | `renduApropos` |
| `14-erreur.html.twig` | pages d'erreur (404, 500) | |
| `15-page-video.html.twig` | vidéo YouTube | `renduPageVideo` |

Un nouveau support n'a normalement **pas** à créer de template global : il réutilise ceux-ci à travers les méthodes de `SupportControleur`.
