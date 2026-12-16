# Qualité

## Tests

Ce site n'affiche que des pages : il n'a ni formulaire, ni base de données,
ni logique de calcul. Un test consiste donc à vérifier que chaque page
s'affiche sans élément cassé. Deux catégories de contrôles :

### Contrôle automatisé (objectif)

Ce qu'une machine peut vérifier toute seule :

- toutes les routes répondent HTTP 200 (aucune « Page introuvable ») ;
- chaque lien interne d'une page mène à une page qui répond ;
- chaque image, fichier eDrawing et archive zip référencé existe ;
- les templates Twig se rendent sans erreur (une erreur PHP ou un JSON
  invalide se voit en 500 ou en page vide).

Ces contrôles sont faits contre le **site de développement**, après
publication : c'est le même environnement que la production.

> [!todo] Script de contrôle
> À écrire : un petit script (bash ou Python, sans dépendance) qui
> parcourt le site de développement et signale tout ce qui ne répond
> pas ou pointe vers un fichier absent. En attendant, le contrôle se
> fait à la main en suivant la liste de
> [publier-le-site.md](publier-le-site.md).

### Contrôle visuel (subjectif)

La position des éléments, la lisibilité, l'esthétique ne sont pas
mesurables : elles se vérifient à l'œil, avec la liste de contrôle de
[publier-le-site.md](publier-le-site.md). Deux règles suffisent :

- **nouveau support** : parcourir la liste complète ;
- **gabarit ou CSS modifié** : vérifier un support de chaque type de
  page (les 21 supports partagent les mêmes gabarits, il est inutile
  de tous les regarder).

### Régression

Après chaque modification, relancer les deux contrôles : le script de
contrôle (une fois écrit) et la liste visuelle si un gabarit a changé.
C'est ce qui permet de modifier sans craindre de casser ce qui marchait.

## Sécurité

### Pourquoi la surface d'attaque est minime

Le site est en lecture seule et ne reçoit **aucune entrée utilisateur** :

- toutes les pages sont construites à partir de données écrites en dur
  dans les contrôleurs (aucun `$_GET`, `$_POST`, formulaire) ;
- pas de base de données, pas de session, pas d'upload ;
- pas d'interface d'administration : la publication passe par SSH/rsync.

Les failles web courantes (injection SQL, XSS par saisie, CSRF,
détournement d'upload) n'ont donc aucune porte d'entrée. Le pire
qu'un attaquant puisse faire est de lire ce que les élèves lisent déjà.

### Ce qui est en place

- `public/.htaccess` (envoyé au serveur par la publication) :
  - en-têtes `X-Content-Type-Options: nosniff` et
    `X-Frame-Options: SAMEORIGIN` ;
  - `Options -Indexes` : pas de listage des dossiers ;
  - blocage des fichiers sensibles (`.env`, `.log`, `.json`, `.lock`…).
- Le mode développement (affichage des erreurs) est détecté par le nom
  du dossier (`devDossier-technique`), indépendamment de la longueur du
  chemin serveur.

### Les règles à retenir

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

## Performance
- Backend : LiteSpeed Cache (LSCache) activé depuis cPanel, sans modification du code.
- Contrôle fin du cache par en-tête HTTP depuis les contrôleurs Slim via `withHeader()` sur l'objet réponse.
  PSR-7 étant immuable, `withHeader()` retourne une nouvelle instance — toujours réassigner avant de passer la réponse à Twig :
```php
  $reponse = $reponse->withHeader('X-LiteSpeed-Cache-Control', 'public, max-age=3600');
  return $this->vue->render($reponse, 'template.html.twig', [...]);
```
  - `public, max-age=3600` — page statique (dossier technique)
  - `no-cache` — page dynamique ou privée
  - Pour invalider une URL : `$reponse->withHeader('X-LiteSpeed-Purge', 'url=/chemin/page')`
- Purge globale du cache : cPanel → LiteSpeed Web Cache Manager → Flush All
