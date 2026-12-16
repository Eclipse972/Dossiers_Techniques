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
> [!todo] Sécurité
> À définir.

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
