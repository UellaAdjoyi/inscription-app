# 📝 Application d'Inscription avec CI/CD

> Projet d'apprentissage : Formulaire d'inscription avec backend PHP, MySQL et pipeline CI/CD GitHub Actions

!

## 🎯 Objectif

Ce projet démontre la mise en place d'une application web complète avec :
- Frontend HTML/CSS/JavaScript
- Backend PHP avec API REST
- Base de données MySQL
- Tests automatisés (PHPUnit)
- Pipeline CI/CD avec GitHub Actions

## 📦 Fonctionnalités

✅ Formulaire d'inscription avec validation
✅ API REST pour gérer les utilisateurs
✅ Validation côté client et serveur
✅ Hashage sécurisé des mots de passe
✅ Liste des utilisateurs inscrits
✅ Tests unitaires automatisés
✅ Pipeline CI/CD complet

## 🛠️ Technologies

**Frontend**
- HTML5
- CSS3 (avec design moderne et responsive)
- JavaScript (Vanilla JS, Fetch API)

**Backend**
- PHP 8.1+
- PDO pour l'accès à la base de données
- Architecture MVC

**Base de données**
- MySQL 8.0
- Structure normalisée

**DevOps**
- GitHub Actions
- PHPUnit (tests unitaires)
- PHPStan (analyse statique)
- Composer (gestion des dépendances)

## 📁 Structure du projet

```
inscription-app/
├── .github/
│   └── workflows/
│       └── ci-cd.yml          # Pipeline CI/CD
├── public/
│   ├── index.html             # Interface utilisateur
│   ├── style.css              # Styles
│   └── script.js              # Logique frontend
├── src/
│   ├── config/
│   │   └── database.php       # Configuration BD
│   ├── controllers/
│   │   └── UserController.php # Contrôleur API
│   └── models/
│       └── User.php           # Modèle User
├── tests/
│   └── UserTest.php           # Tests unitaires
├── database/
│   └── schema.sql             # Schéma de la BD
├── .gitignore
├── composer.json
└── README.md
```

## 🚀 Installation

### Prérequis

- PHP 8.1 ou supérieur
- MySQL 8.0 ou supérieur
- Composer
- Git

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone https://github.com/UellaAdjoyi/inscription-app.git
cd inscription-app
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Créer la base de données**
```bash
mysql -u root -p < database/schema.sql
```

4. **Configurer les variables d'environnement** (optionnel)
```bash
export DB_HOST=localhost
export DB_NAME=inscription_db
export DB_USER=root
export DB_PASS=votre_mot_de_passe
```

5. **Lancer l'application**

Avec PHP built-in server :
```bash
cd public
php -S localhost:8000
```

Ou configurez un virtual host Apache/Nginx pointant vers le dossier `public/`

6. **Accéder à l'application**
```
http://localhost:8000
```

## 🧪 Tests

### Lancer les tests unitaires
```bash
composer test
# ou
vendor/bin/phpunit tests/
```

### Analyse de code statique
```bash
composer analyse
# ou
vendor/bin/phpstan analyse src/ --level=5
```

## 🔄 Pipeline CI/CD

Le pipeline GitHub Actions s'exécute automatiquement sur :
- Push sur les branches `main` et `develop`
- Pull requests vers `main`

### Étapes du pipeline

1. **Tests et Qualité du Code**
   - Installation des dépendances
   - Création de la base de données de test
   - Exécution des tests PHPUnit
   - Analyse statique avec PHPStan

2. **Validation Frontend**
   - Validation HTML/CSS
   - Validation JavaScript

3. **Build**
   - Création de l'artefact de déploiement
   - Upload des fichiers buildés

4. **Déploiement** (uniquement sur `main`)
   - Téléchargement de l'artefact
   - Déploiement simulé

5. **Notification**
   - Résumé du statut du pipeline

### Badge de statut

Pour ajouter un badge sur votre README :
```markdown
![CI/CD](https://github.com/UellaAdjoyi/inscription-app/workflows/CI%2FCD%20Pipeline/badge.svg)
```

## 📡 API Endpoints

### POST `/src/controllers/UserController.php`
Créer un nouvel utilisateur

**Body:**
```json
{
  "nom": "Adjoyi",
  "prenom": "Akuwa",
  "email": "akuwa@example.com",
  "telephone": "0601020304",
  "date_naissance": "1995-03-15",
  "mot_de_passe": "password123"
}
```

**Response (201):**
```json
{
  "message": "Utilisateur créé avec succès",
  "data": {
    "nom": "Adjoyi",
    "prenom": "Akuwa",
    "email": "akuwa@example.com"
  }
}
```

### GET `/src/controllers/UserController.php`
Récupérer tous les utilisateurs

**Response (200):**
```json
{
  "message": "Utilisateurs récupérés avec succès",
  "data": [...],
  "count": 5
}
```

## 🔒 Sécurité

- ✅ Validation des données côté client et serveur
- ✅ Protection contre les injections SQL (requêtes préparées)
- ✅ Hashage des mots de passe avec bcrypt
- ✅ Sanitisation des entrées utilisateur
- ✅ Headers CORS configurés
- ✅ Protection CSRF intégrée

## 📝 Améliorations possibles

- [ ] Ajouter l'authentification JWT
- [ ] Implémenter la pagination
- [ ] Ajouter des filtres de recherche
- [ ] Créer un tableau de bord admin
- [ ] Ajouter l'upload d'avatar
- [ ] Implémenter la réinitialisation de mot de passe
- [ ] Ajouter des notifications par email
- [ ] Dockeriser l'application
- [ ] Déployer sur un serveur cloud

## 👤 Auteur

**Akuwa Uella Pétronie ADJOYI**
- GitHub: [@votre-username](https://github.com/votre-username)
- LinkedIn: [Votre LinkedIn](https://linkedin.com/in/votre-profil)
- Email: akuwa.adjoyi@utbm.fr

## 📄 Licence

Ce projet est sous licence MIT.

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :
1. Fork le projet
2. Créer une branche (`git checkout -b feature/amelioration`)
3. Commit vos changements (`git commit -m 'Ajout de fonctionnalité'`)
4. Push vers la branche (`git push origin feature/amelioration`)
5. Ouvrir une Pull Request

---

⭐ Si ce projet vous a été utile, n'hésitez pas à lui donner une étoile !