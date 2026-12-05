# Architecture applicative

## Principe général
- PHP/Slim gère le routage et la logique métier
- Twig génère le HTML avec les données JSON embarquées
- JavaScript gère les comportements et construit le contenu de certaines pages via le pattern data-json.
- Fichiers techniques stockés dans /public/supports/{nom_support}/

## Flux de données
1. Requête utilisateur → Slim Router
2. Contrôleur lit les données (tableaux associatifs PHP)
3. Contrôleur passe les données au template Twig
4. Twig injecte le JSON dans le DOM (balise `<div id="app-data" data-json='...'>`)
5. JS lit le JSON et génère l'affichage complet

## Responsabilités

### PHP/Slim (côté serveur)
- Routage des URLs
- Lecture des données depuis des tableaux associatifs
- Construction du JSON
- Transmission des données à Twig

### Twig (côté serveur)
- Structure HTML (doctype, head, body)
- Injection des données JSON dans le DOM via `data-json` pour les pages DT
- Chargement des scripts JS nécessaires
- Rendu direct du contenu pour les pages simples, à condition que le template reste
  lisible : conditions à plat, boucles sans imbrication. Dès qu'une condition apparaît
  dans une boucle, ou qu'une logique se répète, basculer vers le pattern data-json + JS.

### JavaScript (côté client)
- Comportements et interactions : menu de navigation, animations, événements utilisateur
- Pour les pages DT : lecture du JSON embarqué, génération du contenu principal
- Validation basique des données reçues

### Choisir entre Twig et JS
**La page a-t-elle besoin d'interaction ou d'animation ?**
- Oui → JS (menu, transitions, événements)
- Non → continuer

**Les données sont-elles entièrement connues côté serveur ?**
- Non → pattern data-json + JS
- Oui → continuer

**Le template reste-t-il lisible : pas de condition dans une boucle, pas de logique répétée ?**
- Non → pattern data-json + JS
- Oui → Twig suffit
