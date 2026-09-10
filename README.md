# 🏎️ AppMarioKart – Back-Office & API REST Native

**AppMarioKart** est un gestionnaire web d'informations appliqué à l'univers de *Mario Kart 8 Deluxe*. Développé de manière autonome dans le cadre du BTS SIO (Option SLAM), ce projet a pour objectif de valider la maîtrise des architectures du web bas niveau et des langages natifs, sans l'utilisation de frameworks tiers.

---

## 🛠️ Architecture & Spécifications Techniques

* **Back-End :** PHP 8.3 natif structuré selon le patron de conception **MVC (Modèle-Vue-Contrôleur)**.
* **API RESTful :** Implémentation d'un routeur HTTP autonome gérant les verbes standard (`GET`, `POST`, `PUT`, `DELETE`) et échangeant des flux de données exclusivement au format **JSON**.
* **Front-End :** Interface utilisateur dynamique en HTML5, CSS3 et JavaScript moderne utilisant l'API **Fetch** pour consommer l'API de manière asynchrone (mise à jour du DOM sans rechargement de page).
* **Persistance des données :** Base de données relationnelle gérée sous **MySQL / phpMyAdmin**.
* **Sécurité (OWASP) :** - Neutralisation des injections SQL via l'utilisation systématique de **requêtes préparées PDO** (`bindValue`).
  - Hachage cryptographique fort et irréversible des mots de passe à l'aide de l'algorithme **BCRYPT** (`password_hash`).
  - Protection des accès du Back-Office via le mécanisme des sessions PHP.

---

## 🚀 Fonctionnalités Principales

* **Profil Public (Consultation) :** Parcours complet et fluide des catalogues informatifs du jeu (Fiches des personnages, statistiques des karts, liste des circuits par coupes, objets et championnats).
* **Profil Administrateur (Gestion - Back-Office) :** Interface de type "Mario Kart Manager" accessible après authentification, permettant d'altérer les données via des interfaces **CRUD** (Création, Lecture, Modification, Suppression).
* **Gestion de compte :** Module utilisateur complet incluant l'auto-inscription, la modification sécurisée du mot de passe et la suppression définitive du profil.

---

## 📦 Procédure d'Installation et Déploiement

### 1. Prérequis
* Un serveur web local avec PHP 8.x et MySQL (ex: **WampServer**, **XAMPP** ou **MAMP**).
* L'outil **Git** installé.

### 2. Clonage du projet
Ouvrez votre terminal dans le répertoire de votre serveur local (ex: `C:\wamp64\www\` ou `XAMPP\htdocs\`) et clonez le dépôt :
```bash
git clone [https://github.com/pareidolia/AppMarioKart.git](https://github.com/ton-pseudo/AppMarioKart.git)
