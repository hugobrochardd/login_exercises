from flask import Flask, render_template, request, redirect, url_for, session, flash, g
import sqlite3
from werkzeug.security import generate_password_hash, check_password_hash
from datetime import datetime
import os

APP_DIR = os.path.dirname(os.path.abspath(__file__))
DB_PATH = os.path.join(APP_DIR, "database.db")

app = Flask(__name__)
app.config["SECRET_KEY"] = "dev-secret-change-me"  # replace in production

def get_db():
    if "db" not in g:
        g.db = sqlite3.connect(DB_PATH)
        g.db.row_factory = sqlite3.Row
    return g.db

@app.teardown_appcontext
def close_db(e=None):
    db = g.pop("db", None)
    if db is not None:
        db.close()

def init_db():
    with app.app_context():
        db = get_db()
        db.executescript(open(os.path.join(APP_DIR, "schema.sql"), "r").read())
        db.commit()

@app.route("/")
def home():
    return render_template("home.html", user=session.get("user"))

@app.route("/register", methods=["GET", "POST"])
def register():
    if request.method == "POST":
        login = request.form["login"].strip()
        email = request.form["email"].strip().lower()
        password = request.form["password"]
        if not login or not email or not password:
            flash("Tous les champs sont obligatoires.")
            return redirect(url_for("register"))
        db = get_db()
        try:
            db.execute(
                "INSERT INTO users(login, email, password_hash) VALUES (?, ?, ?)",
                (login, email, generate_password_hash(password)),
            )
            db.commit()
            flash("Compte créé. Vous pouvez vous connecter.")
            return redirect(url_for("login"))
        except sqlite3.IntegrityError:
            flash("Login ou email déjà utilisé.")
            return redirect(url_for("register"))
    return render_template("register.html")

@app.route("/login", methods=["GET", "POST"])
def login():
    if request.method == "POST":
        login = request.form["login"].strip()
        password = request.form["password"]
        db = get_db()
        user = db.execute("SELECT * FROM users WHERE login = ?", (login,)).fetchone()
        if user and check_password_hash(user["password_hash"], password):
            session["user"] = {"id": user["id"], "login": user["login"]}
            db.execute("UPDATE users SET last_login=? WHERE id=?", (datetime.utcnow(), user["id"]))
            db.commit()
            flash("Connecté.")
            return redirect(url_for("protected"))
        flash("Identifiants incorrects.")
    return render_template("login.html")

@app.route("/protected")
def protected():
    if "user" not in session:
        flash("Veuillez vous connecter.")
        return redirect(url_for("login"))
    return render_template("protected.html", user=session["user"])

@app.route("/logout")
def logout():
    session.clear()
    flash("Déconnecté.")
    return redirect(url_for("home"))

if __name__ == "__main__":
    if not os.path.exists(DB_PATH):
        init_db()
    app.run(host="0.0.0.0", port=5001, debug=True)
