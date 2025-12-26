# Projet Symfony - Site E-learning avec Page Produit

## 📝 Rapport du travail effectué

### Introduction
Ce projet a été réalisé dans le cadre du TP 3 du cours EHEI 2025/2026. L'objectif était de créer un site e-learning avec une page produit utilisant Symfony, Twig et les Form Types.

### Ce que j'ai fait dans ce projet

#### 1. Site e-learning de base
J'ai commencé par créer la structure de base du site e-learning :
- Une page d'accueil (`/`) qui affiche 4 cartes de cours
- Un catalogue complet (`/catalog/all`) qui liste tous les cours disponibles
- Des pages de détails pour chaque cours (`/catalog/{slug}`)
- Une page de connexion (`/security`)
- Un système de navigation avec navbar noire et logo
- Un footer avec des liens et un formulaire de newsletter

#### 2. Page produit - Transformation HTML vers Symfony
La partie principale du TP était de transformer le code HTML fourni en une application Symfony. Voici ce que j'ai fait :

**a) Création du contrôleur ProductController**
- J'ai créé un contrôleur qui affiche la page produit avec toutes les informations (nom, prix, description, caractéristiques)
- Le contrôleur gère aussi le traitement du formulaire quand l'utilisateur clique sur "Add to Cart"

**b) Création du Form Type AddToCartType**
Au lieu d'utiliser du HTML simple, j'ai créé un Form Type Symfony (`src/Form/AddToCartType.php`) avec :
- Un champ `quantity` (nombre) qui accepte des valeurs de 1 à 10, avec validation
- Un champ `color` (liste déroulante) avec 3 options : Matte Black, Pearl White, Silver
- Un bouton de soumission
- Protection CSRF pour la sécurité

**c) Template Twig**
J'ai converti le HTML en template Twig (`templates/product/show.html.twig`) en utilisant :
- `form_start()` pour commencer le formulaire
- `form_widget()` pour afficher les champs
- `form_label()` pour les labels
- `form_errors()` pour afficher les erreurs de validation
- `form_end()` pour fermer le formulaire

#### 3. Design et Bootstrap
- J'ai intégré Bootstrap 5.3 avec le thème United de Bootswatch
- Navbar noire avec logo EHEI
- Design responsive qui fonctionne sur mobile et desktop
- Cartes de cours avec des effets au survol

#### 4. Fonctionnalités techniques implémentées
- ✅ Utilisation des Form Types Symfony (pas de HTML brut)
- ✅ Validation des données avec les contraintes Symfony (NotBlank, GreaterThan, LessThanOrEqual)
- ✅ Messages flash pour confirmer l'ajout au panier
- ✅ Gestion des erreurs de formulaire
- ✅ Architecture MVC respectée (Modèle-Vue-Contrôleur)

### Difficultés rencontrées et solutions

1. **Comprendre les Form Types** : Au début, je ne comprenais pas bien comment utiliser les Form Types au lieu du HTML simple. J'ai lu la documentation Symfony et j'ai compris qu'il fallait créer une classe qui étend `AbstractType`.

2. **Intégrer Bootstrap dans Twig** : J'ai eu du mal à intégrer Bootstrap correctement. Finalement, j'ai téléchargé le fichier CSS et je l'ai mis dans `public/css/`.

3. **Validation des formulaires** : J'ai appris à utiliser les contraintes Symfony comme `NotBlank()`, `GreaterThan()`, etc.

### Ce que j'ai appris

- Comment créer et utiliser les Form Types dans Symfony
- Comment rendre les formulaires avec les fonctions Twig (`form_start`, `form_widget`, etc.)
- Comment valider les données avec les contraintes Symfony
- Comment structurer un projet Symfony avec l'architecture MVC
- Comment intégrer Bootstrap dans un projet Symfony
- Comment gérer les messages flash pour informer l'utilisateur

### Fichiers créés/modifiés

**Contrôleurs :**
- `src/Controller/ProductController.php` (nouveau)

**Formulaires :**
- `src/Form/AddToCartType.php` (nouveau)

**Templates :**
- `templates/product/show.html.twig` (nouveau)
- `templates/layout.html.twig` (modifié pour ajouter le lien Produit)

**Autres :**
- `public/css/bootstrap.min.css` (téléchargé)

## 🚀 Comment lancer le projet

### Méthode 1 : Avec Docker (Recommandé)

Le projet est configuré pour fonctionner avec Docker Compose.

#### Prérequis
- Docker
- Docker Compose

#### Étapes pour lancer le projet

1. **Démarrer les conteneurs Docker** :
```bash
make start
# ou
docker compose up -d
```

2. **Installer les dépendances Composer** (si pas déjà fait) :
```bash
make install-packages
# ou
docker compose exec php composer install
```

3. **Accéder à l'application** :
- Site web : http://localhost
- phpMyAdmin : http://localhost:9002

4. **Arrêter les conteneurs** :
```bash
make down
# ou
docker compose down
```

#### Commandes Makefile utiles

- `make start` : Démarrer les conteneurs
- `make stop` : Arrêter tous les conteneurs
- `make down` : Arrêter et supprimer les conteneurs
- `make install-packages` : Installer les dépendances Composer
- `make enter service=php` : Entrer dans le conteneur PHP
- `make list` : Lister les conteneurs en cours d'exécution

### Méthode 2 : Sans Docker (Symfony CLI)

#### Prérequis
- PHP >= 8.2
- Composer
- Symfony CLI (optionnel mais recommandé)

#### Étapes

1. **Installer les dépendances** :
```bash
composer install
```

2. **Lancer le serveur de développement** :

**Avec Symfony CLI** :
```bash
symfony server:start
```

**Avec PHP built-in server** :
```bash
php -S localhost:8000 -t public
```

3. **Accéder à l'application** :
- http://localhost:8000 (Symfony CLI)
- http://localhost:8000 (PHP built-in server)

### Méthode 3 : Avec PHP built-in server (sans Symfony CLI)

```bash
# Installer les dépendances
composer install

# Lancer le serveur
php -S localhost:8000 -t public
```

Puis accédez à : http://localhost:8000

## 📋 Routes disponibles

- `/` : Page d'accueil
- `/catalog/all` : Catalogue complet des cours
- `/catalog/{slug}` : Détails d'un cours (ex: `/catalog/introduction-a-la-programmation`)
- `/security` : Page de connexion
- `/product` : Page produit avec formulaire d'ajout au panier

## 📁 Structure du projet

### Contrôleurs
- `PageController` : Page d'accueil
- `CatalogController` : Gestion du catalogue des cours
- `SecurityController` : Page de connexion
- `ProductController` : Page produit avec formulaire

### Formulaires
- `AddToCartType` : Formulaire d'ajout au panier avec validation

### Templates
- `layout.html.twig` : Template principal
- `page/index.html.twig` : Page d'accueil
- `catalog/` : Templates du catalogue
- `product/show.html.twig` : Page produit
- `security/index.html.twig` : Formulaire de connexion

## 🛠️ Technologies utilisées

- **Symfony 7.3** : Framework PHP
- **Twig** : Moteur de templates
- **Bootstrap 5.3** : Framework CSS (thème United de Bootswatch)
- **Form Component** : Gestion des formulaires
- **Validator Component** : Validation des données
- **Docker** : Conteneurisation (optionnel)

## 📝 Fonctionnalités

### Page Produit (`/product`)
- Affichage des informations du produit
- Formulaire d'ajout au panier avec :
  - Sélection de la quantité (1-10)
  - Sélection de la couleur
  - Validation côté serveur
  - Messages flash de confirmation
  - Protection CSRF

### Site E-learning
- Page d'accueil avec cartes de cours
- Catalogue des cours
- Détails des cours avec cours similaires
- Navigation responsive

## 🔧 Dépannage

### Problème : Port déjà utilisé
Si le port 80 est déjà utilisé, modifiez le port dans `compose.yaml` :
```yaml
ports:
  - "8080:80"  # Au lieu de "80:80"
```

### Problème : Permissions
Si vous avez des problèmes de permissions avec Docker :
```bash
sudo chown -R $USER:$USER .
```

### Problème : Cache Symfony
Vider le cache :
```bash
# Avec Docker
docker compose exec php php bin/console cache:clear

# Sans Docker
php bin/console cache:clear
```

## 📧 Contact

Pour toute question concernant ce projet, contactez : khadiri.issam@hotmail.com

---

**Projet réalisé dans le cadre du TP 3 - EHEI 2025/2026**

### Conclusion
Ce projet m'a permis de mettre en pratique les concepts de Symfony, notamment les Form Types, la validation et l'utilisation de Twig. J'ai réussi à transformer du code HTML statique en une application Symfony fonctionnelle avec validation et gestion des formulaires.
