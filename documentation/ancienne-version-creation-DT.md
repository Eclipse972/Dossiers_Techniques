# Ajouter un nouveau dossier technique

## L'arborescence du dossier technique
L'arborescence peut être sur deux niveaux

### Le menu principal
Le premier élément du menu doit être obligatoirement la Mise en situation. C'est la page qui est appelée par défaut lors de l'ouverture d'un dosssier technique. Le script controleur qui construit la page doit s'appeler MES.php.

### Les menus secondaires

## Les types de pages disponibles
Il existe un certain nombre de type de pages disponibles

## Le dossier support
il ne contient que deux dossiers et se trouve à la racine du site
Chaque fichier d'un dossier doit être associé un fichier de l'autre. Il est préférable de leur donner des noms identiques (sauf pour l'extension)
Exemple corps.EPRT et corps.png

### dossiers images
image avec des fonds transparents

### dossiers fichiers
Ce sont pricipalement des fichiers eDrawing avec l'extension en majuscules
- EPRT: pièce
- EASM: assemblage
- EDRW: mise en plan

## Les controleurs

## Les tables en BDD

### table Squelette

### table Support

### table Pieces

# création étape par étape
Il faut créer 3 noeuds dans l'arborecence
(alpha,0,0) page “à propos” ce noeud est la racine du dossier technique. Il n'est pas nécesaire de créer le controleur pour le moment.
(alpha,1,0) page Mise en situaton
avec un seul item l'affichage du menu plante.
(alpha,2,0) au choix fonctionnemet, dessin d'ensemble, ... il faut impérativement cette seconde page

## Ajout dans la table Supports
ID: dot rester vide. il sera calculé automatiquement
nom: nom du support. remplacer les caratères accentués par leur code html
ptinom: nom raccourci du support compatible avec un nom de fichier UNIX. Ce nom est utilisé dans le dossier support pour accéder à certaine image particulières. Exemple: Bride à nez -> bride. Ce nom raccourci servira de base pour définir le nom ar défaut de certain fichiers. Plusieurs support peuvent avoir le même nom raccourci. Pour bride à nez et bride hydraulique le ptiNom est bride.

dossier: dossier associé au support. Le même nom sera utilisé comme sous dossier de Supports et Controleur
article_ID: identifiant pour les article le et du
1 le du
2 la de la
3 l' de l'
zip: nom de l'archive zip si elle existe.

## image pour l'index
c'est l'iamge qui sera affichée avec le nom sur la page d'accueil/index
Elle se trouve dans SUpports/{dossier du support}/images et doit s'appeler {pti nom du support}

## page "À propos"
Se trouve ici des infos sur la maquette nulérique
- du texte; Exemple la présence de configuration
- des liens URL. Vers le site de l'auteur par exemple
- un archive zip à télécharger s'il elle existe

Cette page doit obligatoirement être créée dans la table Squelette même si elle est vide.
sinon la route pour la page d'accueil n'existera pas.
ID: calculé automatique
alpha: valeur trouvée lors de la créaton de la page MES
beta=gamma=0
texteMenu = &Agrave; propos
imageMenu: vide
ptiNom: petit nom du support
classePage: PageApropos
controleur: {dossier du support}/Apropos.php

## création de la page mise en situation
C'est la page par défaut affichée pour un support donnée.

ID: calculé automatiquement
alpha: il faut trouver une valeur libre; solution trier avec l'index navigation et aller à la dernière page pour trouver alpha.
Si la valeur est déjà prise phpMyAdmin refusera.
beta: 1 et pas 0 qui est réserver pour la page “a propos” du support
gamma: laisser à 0
texteMenu: Mise en situation
imageMenu: permet d'ajouter automatique une image avant l'item du menu sauf si vide
ptiNom: MES
classePage: classe qui servira à créer la page Cf les type de pages disponile (lien à venir)
controleur: {dossier du support}/MES.php

## dessin d'ensemble
Le contrôleur nommé dessin_densemble
Il ne fait que 5 lignes
<?php // dessin d'ensemble de {nom du support}
$this->setMiseEnPlan("Dessin d'apos;ensemble"); permet de dire que l'association est un dessin d'ensemble
$this->setImage("dessin_{ptiNom du support}.png");
$this->setFichier("{ptiNom du support}.EDRW");

## nomenclature
Chaque ligne de nomenclature est sauvegardé en BDD
support_ID: identifiant du support auquel appartien la pièce
nom:
repere:
quantite: 1 par défaut
matière_ID: c'est souvent les mêmes matières qui reviennent donc beaucoup d'entre sont sauvegardées dans la table Materiaux. la valeur par défaut est 0 et donne une case vide.
observation: texte pouvant être vide
fichier: nom du fichier pour l pièce et le fichier edrawing. Ils doivent porter le même nom
assemblage: o-> extension .EPRT  et 1-> .EASM

Le contrôleur nommé nomenclature
3 lignes
<?php // nomenclature bride hydaulique
$this->SetColonneMatiereVide(true);
$this->SetColonneObservationVide(true);
