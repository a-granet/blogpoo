# Blog POO

Petit blog en PHP (articles + commentaires) refactorisé étape par étape : fonctions, puis classes (POO), puis une API JSON.

## Prérequis

- WAMP (Apache, PHP 8, MySQL) installé et démarré (icône verte)

## Installation

1. **Copier le projet** : placer le dossier `blogpoo` dans `C:\wamp64\www\`
   (ou `git clone <url-du-depot> C:\wamp64\www\blogpoo`).
2. **Créer la base de données** : ouvrir phpMyAdmin (http://localhost/phpmyadmin),
   onglet **Importer**, choisir le fichier `blogpoo.sql`, puis **Exécuter**.
   Le script crée la base `blogpoo` avec les tables `articles`, `comments` et `users`.

   En ligne de commande (équivalent) :

   ```
   C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe -u root < blogpoo.sql
   ```
3. **Vérifier la connexion** : par défaut, le projet se connecte avec l'utilisateur `root` sans mot de passe
   (fichier `libraries/database.php`). Modifier ce fichier si votre configuration est différente.

## Utilisation

- Site : http://localhost/blogpoo/
- Un article : http://localhost/blogpoo/article.php?id=122
