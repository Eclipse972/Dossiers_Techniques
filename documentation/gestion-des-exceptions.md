# Gestion des exceptions

## Emplacement
- Dossier : `src/Exceptions/`
- Namespace : `App\Exceptions`

## Organisation
- `Http/` : exceptions HTTP (404, 401, etc.)
- `Business/` : exceptions métier spécifiques
- `Technical/` : exceptions techniques (DB, filesystem, etc.)

## Conventions de nommage
- Suffixe obligatoire : `Exception`
- Exemple : `SupportNotFoundException`, `InvalidFileException`

## Utilisation
Toutes les exceptions personnalisées doivent étendre `App\Exceptions\BaseException`
