# Sécurité

## Pourquoi la surface d'attaque est minime

Le site est en lecture seule et ne reçoit **aucune entrée utilisateur** :

- toutes les pages sont construites à partir de données écrites en dur
  dans les contrôleurs (aucun `$_GET`, `$_POST`, formulaire) ;
- pas de base de données, pas de session, pas d'upload ;
- pas d'interface d'administration : la publication passe par SSH/rsync.

Les failles web courantes (injection SQL, XSS par saisie, CSRF,
détournement d'upload) n'ont donc aucune porte d'entrée. Le pire
qu'un attaquant puisse faire est de lire ce que les élèves lisent déjà.

## Ce qui est en place

- `public/.htaccess` (envoyé au serveur par la publication) :
  - en-têtes `X-Content-Type-Options: nosniff` et
    `X-Frame-Options: SAMEORIGIN` ;
  - `Options -Indexes` : pas de listage des dossiers ;
  - blocage des fichiers sensibles (`.env`, `.log`, `.json`, `.lock`…).
- Le mode développement (affichage des erreurs) est détecté par le nom
  du dossier (`devDossier-technique`), indépendamment de la longueur du
  chemin serveur.

## Les règles à retenir

- **Rien de confidentiel dans `public/`** : tout ce qui s'y trouve est
  téléchargeable par n'importe qui. Jamais d'adresse, de mot de passe
  ni de donnée personnelle d'élève dans les supports.
- **Pas de forçage HTTPS dans le code** : le même `.htaccess` sert au
  développement comme à la production, et le développement n'a pas
  toujours de certificat. Si besoin, activer « Forcer HTTPS » dans
  cPanel, site par site.
- **`composer audit`** de temps en temps (avant une publication, par
  exemple) : vérifie Slim et Twig contre les failles connues.
- **Les dépendances doivent rester à jour** sur le serveur :
  `composer install --no-dev` après toute modification de
  `composer.json` ou `composer.lock` (voir
  [publier-le-site.md](publier-le-site.md)).
- **Une adresse de serveur ne se versionne pas** : elle vit dans
  `maj-site.conf`, ignoré par Git.
