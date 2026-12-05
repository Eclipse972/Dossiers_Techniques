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
│   ├── langages.md
│   ├── frameworks-et-bibliotheques.md
│   ├── gestion-des-dependances.md
│   ├── arborescence.md
│   ├── architecture-applicative.md
│   ├── format-des-donnees-json.md
│   ├── javascript.md
│   ├── style-d-ecriture-des-noms.md
│   ├── conventions-de-nommage.md
│   ├── pratiques-de-code.md
│   ├── gestion-des-exceptions.md
│   ├── documentation.md
│   ├── qualite.md
│   ├── creer-dossier-technique.md
│   └── ancienne-version-creation-DT.md
├── old-site/                   # Ancien site conservé pour référence
├── vendor/                     # Dépendances Composer
├── composer.json
├── composer.lock
├── maj-site.conf
├── verifier-routes.conf
└── README.md
```
