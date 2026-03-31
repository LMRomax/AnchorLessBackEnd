# Laravel API

Backend développé avec Laravel.

---

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone <repo-url>
cd <project-name>
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer l’environnement

```bash
cp .env.example .env
php artisan key:generate
```

---

## 🗄️ Base de données (SQLite)

Ce projet utilise **SQLite** pour simplifier l’installation.

Créer le fichier de base de données :

```bash
touch database/database.sqlite
```

Puis vérifier dans `.env` :

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Lancer ensuite les migrations :

```bash
php artisan migrate
```

---

## 📁 Stockage des fichiers

Créer le lien symbolique pour accéder aux fichiers :

```bash
php artisan storage:link
```

---

## ▶️ Lancer le serveur

```bash
php artisan serve
```

👉 API disponible sur : http://localhost:8000

---

## ⚙️ Prérequis

* PHP 8+
* Composer

---
