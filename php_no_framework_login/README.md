# Login PHP (sans framework) + SQLite

## Lancer rapidement
Avec PHP >= 8 :

```bash
cd php_no_framework_login
php -S localhost:8000
# Ouvre http://localhost:8000
```
## Initialisation DB
Le premier accès crée la base si elle n'existe pas.
Si besoin, exécutez `schema.sql` pour forcer la structure.

## Points clés
- `password_hash()` / `password_verify()`
- Sessions natives PHP
- PDO + SQLite (zéro config)
