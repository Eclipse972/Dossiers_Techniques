# Format des données JSON

## Structure générale
Données injectées par Twig dans une balise avec attribut data-json.

## Nomenclature des clés
- snake_case (cohérent avec PHP)
- Clés explicites en français non accentué

## Exemple de structure
```json
{
  "support": "nom_du_support",
  "type_page": "dessin_ensemble",
  "titre": "Dessin d'ensemble",
  "fichiers": [
    {
      "nom": "plan_001.pdf",
      "chemin": "/supports/support-a/dessins/plan_001.pdf",
      "taille": "2.3 Mo"
    }
  ],
  "navigation": {
    "precedent": "/support-a/page-2",
    "suivant": "/support-a/page-4"
  }
}
```
