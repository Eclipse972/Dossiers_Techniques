# Préparer la maquette d'un support

Cette note décrit les fichiers à produire à partir de la maquette numérique SolidWorks **avant** de créer le dossier technique. Elle se place avant l'étape 2 de [créer un dossier technique](creer-dossier-technique.md).

`{pti_nom}` désigne le nom du support en kebab-case, par exemple `pince-de-robot`. Voir [créer un dossier technique](creer-dossier-technique.md) pour son choix.

## Ce que doit contenir la maquette SolidWorks
- un assemblage avec une **configuration éclatée** : l'élève pourra éclater et rassembler la maquette dans eDrawings
- un **dessin d'ensemble**
- si le support comporte des classes d'équivalence ou des sous-ensembles présentés dans le dossier, un sous-assemblage par classe

## Fichiers à produire

| Élément | Fichier | Image | Page qui l'utilise |
|---|---|---|---|
| Une ligne de nomenclature | `corps.EASM` ou `corps.EPRT` | `corps.png` | nomenclature |
| Éclaté | `{pti_nom}.EASM` | `eclate-{pti_nom}.png` | éclaté |
| Dessin d'ensemble | `{pti_nom}.EDRW` | `dessin-{pti_nom}.png` | dessin d'ensemble |
| Logo du support | | un `.png` au nom libre | toutes les pages et vignette de l'accueil |
| Illustrations des pages | | des `.png` au nom libre | mise en situation, fonctionnement, etc. |
| Archive de la maquette (facultative) | `{pti_nom}.zip` | | page « à propos » |

Règles :
- les fichiers eDrawing vont dans `public/supports/{pti_nom}/fichiers/`, avec leur extension **en majuscules** (`.EPRT` pièce, `.EASM` assemblage, `.EDRW` mise en plan)
- les images vont dans `public/supports/{pti_nom}/images/`
- l'archive zip va directement dans `public/supports/{pti_nom}/`
- l'archive zip s'appelle **obligatoirement** `{pti_nom}.zip` : le nom n'est pas choisi, il est calculé par le contrôleur
- pour la nomenclature, le fichier et l'image d'une ligne portent **le même nom** (seule l'extension change)

Voir [fichiers d'un support](fichiers-d-un-support.md) pour l'arborescence complète et les règles Git.

## Les images
- format `.png` à fond transparent
- elles sont affichées avec une hauteur de 400 px par défaut (`height="400px"` dans les templates, paramètre `$hauteur` des méthodes `renduPageImage` et `renduPageImageFichier`)

> [!todo] Capture des images
> Décrire l'outil et la méthode utilisés pour capturer et détourer les images (résolution, détourage du fond).

## L'archive zip
Elle est facultative. Quand elle existe, la page « à propos » en propose le téléchargement.

Elle contient la maquette SolidWorks. Si elle diffère de la maquette « standard », chaque particularité est signalée à l'élève par une phrase passée au contrôleur (par exemple « par défaut le corps est caché »). Voir [contrôleur d'un support](controleur-d-un-support.md).

Les archives `.zip` ne sont **pas versionnées** (`.gitignore`) : ce sont des binaires déjà compressés, et rien ne garantit qu'une archive ne dépassera pas un jour les 100 Mo, la limite de GitHub. Elles sont envoyées au serveur lors de la publication (voir [publier le site](publier-le-site.md)) mais ne se retrouvent pas dans un clone du dépôt.

## Erreur classique
Donner le même nom à une pièce et à sa classe d'équivalence : l'une des deux images écrase l'autre. Exemple : `piston`.

## Avant de passer à la suite
- Chaque fichier eDrawing s'ouvre correctement dans eDrawings.
- Chaque ligne de la future nomenclature a son fichier **et** son image.
- Le nom des fichiers respecte les règles ci-dessus (casse des extensions comprise : le serveur distingue majuscules et minuscules).
