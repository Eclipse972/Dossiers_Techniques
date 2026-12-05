# Arborescence

```
/
├── public/                     # Racine web
│   ├── CSS/                    # Feuilles de style
│   ├── JS/                     # Scripts JavaScript (menu, nomenclature, accueil)
│   ├── images/                 # Images globales du site
│   └── supports/               # Un sous-dossier par support (21 supports)
│       └── {nom-support}/      # Ex: alternateur/, cric-bouteille/…
│           ├── images/         # Photos et illustrations du support
│           └── fichiers/       # Fichiers eDrawing (.EASM, .EPRT…)
│
├── src/                        # Code source de l'application
│   ├── Controleur/             # Un contrôleur par support + SupportControleur (classe mère) + AutrePageControleur
│   ├── Modele/                 # Logique métier (Nomenclature, Lien)
│   ├── Vue/                    # Templates Twig globaux
│   │   └── supports/           # Un sous-dossier de templates par support (21 supports)
│   └── config/                 # Configuration : routes et dépendances
│
├── documentation/              # Documentation locale du projet
│
├── old-site/                   # Ancien site conservé pour référence
│
├── vendor/                     # Dépendances Composer
│
├── composer.json
├── composer.lock
├── maj-site.conf
├── verifier-routes.conf
└── README.md
```
