# TT Smart Choice

Comparateur pédagogique d'offres Internet inspiré de l'identité visuelle de Tunisie Telecom. Le projet fonctionne immédiatement avec les données de démonstration incluses et peut utiliser MySQL dès que la base est configurée.

## Lancer le projet

```powershell
php -S localhost:8000
```

Ouvrir ensuite <http://localhost:8000>.

## Activer MySQL (optionnel)

1. Importer `database.sql` dans MySQL.
2. Copier `.env.example` vers `.env` et adapter les identifiants.
3. Vérifier que l'extension PHP `pdo_mysql` est activée.

Sans MySQL, le comparateur utilise automatiquement les offres de démonstration de `data/offers.php` et le formulaire de contact écrit dans `storage/contacts.jsonl`.

## Structure

- `index.php` : interface principale
- `assets/` : styles et interactions
- `api/` : recommandation et contact
- `config/` : configuration et accès aux données
- `data/offers.php` : données de secours
- `database.sql` : schéma et jeu de données MySQL

