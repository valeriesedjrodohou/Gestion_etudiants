# Gestion Étudiants

Mini application web PHP/MySQL de gestion des étudiants.

## Structure
```
Gestion_etudiants/
├── index.php        ← Page principale (liste + formulaire ajout)
├── traitement.php   ← Insertion en base
├── update.php       ← Modification d'un étudiant
├── delete.php       ← Suppression d'un étudiant
├── connexion.php    ← Connexion PDO réutilisable
├── database.sql     ← Script SQL (tables + données de test)
├── assets/
│   ├── css/style.css
│   └── js/script.js
└── README.md
```

## Installation

1. **Base de données** : importer `database.sql` dans phpMyAdmin
2. **Connexion** : vérifier les paramètres dans `connexion.php`
3. **Lancer** : placer le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP)

## Commandes Git

```bash
# Initialiser
git init
git add .
git commit -m "Init : structure du projet"

# Connexion GitHub
git remote add origin https://github.com/VOTRE_USER/gestion_etudiants.git
git push -u origin main

# Créer branche develop
git checkout -b develop
git push -u origin develop
```
