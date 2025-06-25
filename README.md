
# 🛒 PHP MySQL Marketplace 

Ceci est une **plateforme de marché en ligne** **(SANJA~APP)** développée en **PHP et MySQL**, où les utilisateurs peuvent **acheter et vendre des produits** facilement. Le projet démontre l'utilisation de **PHP pour le script côté serveur** et de **MySQL pour la gestion de base de données**.  

![🛍 Bannière du Marketplace](php-mysql-marketplace-main\src\images\banner.png?raw=true)

---

## 🎯 **Fonctionnalités**  

✅ **🔐 Inscription & Connexion des utilisateurs** – Les utilisateurs peuvent créer des comptes, se connecter et gérer leurs profils  
✅ **🛍 Annonces de Produits** – Les vendeurs peuvent publier des produits avec prix, description et images  
✅ **🔎 Recherche & Filtres** – Les utilisateurs peuvent rechercher des produits et les filtrer selon divers critères  
✅ **🛒 Panier d’Achat** – Les utilisateurs peuvent ajouter des produits à leur panier et passer à la caisse  
✅ **📦 Gestion des Commandes** – Les administrateurs peuvent gérer les commandes et mettre à jour leur statut  

---

## 🔑 **Page de Connexion** 
![🔑 Rôles de Connexion](./src/images/roles.png?raw=true)

- **🖥 Connexion Admin :** `john`  
- **🔑 Mot de Passe Administrateur:** `magistral20035`  

- **👤 Connexion Utilisateur :** `kilane`  
- **🔑 Mot de Passe Utilisateur kilane:** `kilane20035`  

- **👤 Connexion Utilisateur :** `karl`  
- **🔑 Mot de Passe Utilisateur kilane:** `karl20035`  

- **👤 Connexion Vendeur :** `adamou`  
- **🔑 Mot de Passe Vendeur adamou:** `adamou20035`  


---

## 👥 **Rôles des Utilisateurs**  
### 🏆 **Administrateur**  
![⚙ Panneau Admin](./src/images/admin.png?raw=true)
- 🔹 Gère l'ensemble de la plateforme  
- 🔹 Peut voir et gérer tous les utilisateurs et leurs produits  
- 🔹 Peut modifier ou supprimer toute annonce  
- 🔹 Supervise la gestion des commandes et résout les problèmes  
- 🔹 Peut **bloquer** des utilisateurs si nécessaire  

### 🛒 **Vendeur**  
![🛍 Panneau Vendeur](./src/images/seller.png?raw=true)
- 🔹 Peut **ajouter** des produits à vendre et gérer ses annonces  
- 🔹 Peut voir et mettre à jour ses **commandes**  
- 🔹 Gère son **profil et les détails des produits**  

### 👤 **Utilisateur (Client)**  
![🛍 Panneau Utilisateur](./src/images/user.png?raw=true)
- 🔹 Peut **parcourir les produits**, les ajouter au panier et **acheter**  
- 🔹 Peut créer et gérer son **profil**  
- 🔹 Peut voir l’**historique des commandes** et suivre les commandes  

---

## ⚡ **Guide d’Installation**  

Pour configurer le **PHP-MySQL Marketplace**, suivez ces étapes :  

### 1️⃣ **Cloner le Dépôt**  
```bash
git clone https://github.com/Iqbolshoh/php-mysql-marketplace.git
```

### 2️⃣ **Accéder au Répertoire du Projet**  
```bash
cd php-mysql-marketplace
```

### 3️⃣ **Créer la Base de Données**  
- **Créer une nouvelle base de données MySQL** :  
  ```sql
  CREATE DATABASE sanja;
  ```
- **Importer le schéma de la base de données** :  
  ```bash
  mysql -u yourusername -p marketplace < db/database.sql
  ```

### 4️⃣ **Configurer la Connexion à la Base de Données**  
- Ouvrir le fichier **`config.php`** à la racine du projet  
- Mettre à jour les informations de connexion à la base de données :  
  ```php
  <?php

  public function __construct() {
      $servername = "localhost";
      $username = "your_username";
      $password = "password";
      $dbname = "sanja";

      $this->conn = new mysqli($servername, $username, $password, $dbname);

      if ($this->conn->connect_error) {
          die("Connection failed: " . $this->conn->connect_error);
      }
  }
  ```
- **Assurez-vous d’avoir une classe `Database`** dans le fichier `config.php`  

### 5️⃣ **Lancer l’Application**  
- Déployer sur un **serveur compatible PHP** (Apache, Nginx ou XAMPP)  
- Ouvrir le navigateur et accéder à :  
  ```
  http://localhost/php-mysql-marketplace
  ```

---

## 🖥 Technologies Utilisées
![HTML](https://img.shields.io/badge/HTML-%23E34F26.svg?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS-%231572B6.svg?style=for-the-badge&logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-%23563D7C.svg?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-%23F7DF1C.svg?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-%230e76a8.svg?style=for-the-badge&logo=jquery&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-%234479A1.svg?style=for-the-badge&logo=mysql&logoColor=white)

## 📜 Licence
Ce projet est open-source et disponible sous la **licence MIT**.

## 🤝 Contribution  
🎯 Les contributions sont les bienvenues ! Si vous avez des suggestions ou souhaitez améliorer le projet, n’hésitez pas à forker le dépôt et à soumettre une pull request.
