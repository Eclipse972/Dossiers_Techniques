# Publier le site

Le site existe en deux exemplaires sur le serveur : un site de **développement** pour vérifier, un site de **production** pour les élèves. On publie toujours d'abord sur le développement.

## Ce qui est envoyé au serveur
La publication synchronise ces éléments de la racine du projet avec un dossier du serveur :

| Envoyé | Pas envoyé |
|---|---|
| `public/` | `vendor/` (installé sur le serveur par Composer) |
| `src/` | `documentation/`, `old-site/`, `.git/` |
| `composer.json` et `composer.lock` | `*.conf` (configuration locale) |

La synchronisation **supprime** sur le serveur les fichiers qui n'existent plus dans le projet (`--delete-after`). Un fichier créé directement sur le serveur disparaît donc à la publication suivante.

Les archives `.zip` des supports sont envoyées, car elles se trouvent dans `public/supports/`, bien qu'elles soient ignorées par Git.

## La configuration locale `maj-site.conf`
Ce fichier se trouve à la racine du projet. Il est ignoré par Git (`*.conf` dans `.gitignore`) car il contient l'adresse du serveur. Chaque personne qui publie crée le sien :

```bash
SERVEUR="utilisateur@serveur"
DOSSIER_PROD="dossier-de-production"
DOSSIER_DEV="dossier-de-developpement"
```

- `SERVEUR` : compte SSH de l'hébergement
- `DOSSIER_PROD` et `DOSSIER_DEV` : dossiers du serveur, relatifs au dossier personnel du compte

## La commande de publication
Depuis la racine du projet, pour publier sur le développement :

```bash
source maj-site.conf
DOSSIER="$DOSSIER_DEV"        # "$DOSSIER_PROD" pour la production
rsync -e ssh -avz --delete-after --timeout=90 public src composer.json composer.lock "${SERVEUR}:~/${DOSSIER}/"
```

L'auteur du site utilise un script personnel, qui n'est pas dans ce dépôt, mais qui se résume à cette commande : `maj-site dev` publie sur le développement et `maj-site prod` sur la production.

## Les dépendances Composer
Le dossier `vendor/` n'est pas envoyé. Sur le serveur, dans le dossier du site, il faut donc installer les dépendances :
- au premier déploiement
- après chaque modification de `composer.json` ou `composer.lock`

```bash
composer install --no-dev
```

L'ajout d'un support ne change pas les dépendances : aucune commande Composer n'est nécessaire, le contrôleur est chargé automatiquement.

## Le mode développement
Dans `public/index.php`, l'affichage détaillé des erreurs est activé quand le chemin absolu du dossier `public/` contient `dev` à partir du 19ᵉ caractère (`substr(__DIR__, 18, 3) == 'dev'`).

C'est une convention fragile : elle dépend de la longueur du chemin sur le serveur. Si l'hébergement change ou si le dossier de développement est renommé, vérifier que ce test fonctionne toujours, et le corriger sinon.

## Procédure
1. Publier sur le site de développement.
2. Contrôler (voir ci-dessous).
3. Publier sur le site de production.
4. Si une page ne se met pas à jour, purger le cache du serveur (voir [qualité](qualite.md), section Performance).

## Liste de contrôle pour un nouveau support
Sur le site de développement :
- [ ] la vignette apparaît sur la page d'accueil, avec la bonne image
- [ ] un clic sur la vignette ouvre la mise en situation
- [ ] chaque lien du menu ouvre une page (aucun « Page introuvable »)
- [ ] l'élément du menu correspondant à la page courante est mis en valeur
- [ ] la page « à propos » s'ouvre depuis le logo, et l'archive zip se télécharge
- [ ] la nomenclature affiche, pour chaque ligne, son image et son fichier eDrawing téléchargeable
- [ ] le dessin d'ensemble et l'éclaté se téléchargent et s'ouvrent dans eDrawings
- [ ] les images s'affichent sur toutes les pages

## Tester en local
Pour reprendre le projet sur un nouveau poste :

```bash
git clone <adresse du dépôt>
cd <dossier du dépôt cloné>
composer install
php -S localhost:8080 -t public public/index.php
```

Le site est alors accessible sur `http://localhost:8080`.

Un clone ne contient pas les archives `.zip` : les liens de téléchargement de l'archive ne fonctionneront pas en local.
