# Pages d'un dossier technique

Chaque page est produite par une méthode de rendu de la classe mère `SupportControleur`. Le contrôleur d'un support appelle simplement ces méthodes.

`{pti_nom}` désigne le pti_nom du support. Voir [créer un dossier technique](creer-dossier-technique.md).

## Pages obligatoires
Ce sont les méthodes abstraites de `SupportControleur`.

| Page | URL | Méthode de rendu | Remarque |
|---|---|---|---|
| À propos | `/{pti_nom}` | `renduApropos($reponse, $zip, $descriptions, $liens)` | `$zip` est un booléen : `true` s'il y a une archive, `false` sinon ; voir [contrôleur d'un support](controleur-d-un-support.md) |
| Mise en situation | `/{pti_nom}/mise-en-situation` | `renduPageMiseEnSituation($reponse)` | template `mise-en-situation.html.twig` |
| Dessin d'ensemble | `/{pti_nom}/dessin-densemble` | `renduDessinDensemble($reponse)` | image `dessin-{pti_nom}.png`, fichier `{pti_nom}.EDRW` |
| Nomenclature | `/{pti_nom}/nomenclature` | `renduNomenclature($reponse, $donnees)` | voir ci-dessous |

La mise en situation est le point d'entrée du dossier technique.

## Pages facultatives

| Page | Méthode de rendu | Remarque |
|---|---|---|
| Fonctionnement (recommandée) | `renduPageFonctionnement($reponse)` | template `fonctionnement.html.twig` |
| Éclaté | `renduEclate($reponse, $fichier, $image, $titre)` | `$fichier` et `$image` sans extension (extensions fixes : `.EASM` et `.png`) ; `$titre` vaut « Éclaté » par défaut |
| Page ordinaire | `renduPageOrdinaire($reponse, 'x.html.twig')` | contenu pris dans `src/Vue/supports/{pti_nom}/` |
| Page image | `renduPageImage($reponse, $titre, $texte_au_dessus, $image, $commentaire_image, $texte_au_dessous, $hauteur)` | `$image` avec son extension ; `$commentaire_image` est le texte alternatif ; `$hauteur` en pixels, 400 par défaut |
| Image à télécharger | `renduPageImageFichier($reponse, $titre, $texte_au_dessus, $image, $fichier, $commentaire_image, $titre_lien, $texte_au_dessous, $hauteur)` | image cliquable qui télécharge `$fichier` ; `$titre_lien` est l'infobulle au survol ; `$image` et `$fichier` avec leur extension |
| Vidéo YouTube | `renduPageVideo($reponse, $titre, $id)` | `$id` est l'identifiant YouTube |
| En construction | `renduPageEnConstruction($requete, $reponse)` | page provisoire |

Les templates de ces pages sont dans `src/Vue/` (voir [numérotation des templates](numerotation-des-templates.md)).
Le contenu des pages ordinaires est dans `src/Vue/supports/{pti_nom}/`.

## La nomenclature
Les lignes sont déclarées dans le contrôleur avec la classe `Nomenclature` :

```php
Nomenclature::creer();
Nomenclature::ajouterLigne(1, 'Corps', 1, 'corps.EASM');
Nomenclature::ajouterLigne(3, 'Borne', 2, 'borne.EPRT', 'Cu Zn 15', 'Cadmié');
return $this->renduNomenclature($reponse, Nomenclature::preparerVue($this->dossier));
```

Paramètres de `ajouterLigne()` : repère, nom, quantité, fichier eDrawing, matière (facultatif), observation (facultatif).

Les colonnes « matière » et « observation » disparaissent si aucune ligne ne les renseigne.
Les lignes sont triées par repère.
