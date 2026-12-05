# Conventions de nommage

Conserver l'anglais pour les mots-clés des langages (ex: function, class, fetchAll()), les méthodes des frameworks (ex: addRoute() de Slim), et les APIs/standards (ex: JSON, DOM).

Noms personnalisés : utiliser le français non accentué pour :
- Les variables, fonctions, classes et fichiers
- Les clés JSON et les données métier

Exemples en PHP :
- `$identifiant_utilisateur = $requete->fetchAll();` // fetchAll() reste en anglais
- `class GestionDossier { ... }` // classe personnalisée en français

URL et nom de fichiers : pas de majuscule ni sigle mais des noms en toutes lettres en minuscules et kébab-case
- MES -> mise-en-situation
- BP -> bouton-poussoir
- brideAnez -> bride-a-nez

Les noms doivent être lisibles.
