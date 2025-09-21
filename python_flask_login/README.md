# Login Python (Flask + SQLite)

## Lancer
```bash
cd python_flask_login
python -m venv .venv && source .venv/bin/activate  # Windows: .venv\Scripts\activate
pip install -r requirements.txt
python app.py
# Ouvre http://localhost:5000
```
## Points clés
- Hash des mots de passe (`werkzeug.security`)
- Sessions Flask (SECRET_KEY)
- SQLite embarqué (`database.db`)
- `schema.sql` pour init
