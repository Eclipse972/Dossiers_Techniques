# Fichiers d'un support

Chaque support a un dossier dans `public/supports/`, nommé d'après son pti_nom.
Voir [créer un dossier technique](creer-dossier-technique.md) pour le choix du pti_nom, et [préparer la maquette](preparer-la-maquette.md) pour produire ces fichiers.

```
public/supports/{pti_nom}/
├── images/           # images png à fond transparent
├── fichiers/         # fichiers eDrawing, extension en majuscules
└── {pti_nom}.zip     # archive de la maquette (facultative)
```

## Extensions eDrawing
- `.EPRT` : pièce
- `.EASM` : assemblage
- `.EDRW` : mise en plan

## Noms des fichiers
- **Nomenclature** : chaque ligne a un fichier et une image de même nom, par exemple `corps.EASM` et `corps.png`.
- **Éclaté** : un fichier `.EASM` et une image, par exemple `pince-de-robot.EASM` et `eclate-pince-de-robot.png`.
- **Dessin d'ensemble** : `dessin-{pti_nom}.png` et `{pti_nom}.EDRW`.
- **Logo** : l'image donnée à `hydrate()`. Elle sert aussi de vignette sur la page d'accueil.
- **Archive zip** : le nom passé à `renduApropos()`, en principe `{pti_nom}.zip`.

## Erreur classique
Donner le même nom à une pièce et à sa classe d'équivalence écrase l'une des deux images. Exemple : `piston`.

## Git
- Les fichiers eDrawing et les images sont versionnés, sinon leurs modifications et suppressions ne seraient pas suivies.
- Les archives `.zip` sont ignorées (`.gitignore`). Ce sont des binaires déjà compressés : rien ne garantit qu'une archive ne dépassera pas un jour les 100 Mo, la limite de GitHub, et en attendant chaque version s'ajoute entièrement à l'historique.
