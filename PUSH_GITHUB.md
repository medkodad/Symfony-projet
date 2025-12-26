# 🚀 Guide rapide : Pousser le projet sur GitHub

## Étapes simples

### 1. Ajouter tous les nouveaux fichiers et modifications

```bash
cd /home/med/Projects/symfony2026
git add .
```

### 2. Faire un commit avec un message descriptif

```bash
git commit -m "Ajout du projet complet : site e-learning + page produit avec Form Types Symfony"
```

### 3. Vérifier le dépôt distant

```bash
git remote -v
```

Si vous voyez déjà un `origin`, c'est bon. Sinon, ajoutez-le :

```bash
# Remplacez VOTRE_USERNAME par votre nom d'utilisateur GitHub
git remote add origin https://github.com/VOTRE_USERNAME/NOM_DU_DEPOT.git
```

### 4. Pousser sur GitHub

```bash
git push -u origin main
```

Si vous êtes sur une autre branche (comme `master`), faites :
```bash
git push -u origin master
```

## Si vous devez créer un nouveau dépôt GitHub

1. Allez sur https://github.com
2. Cliquez sur **"+"** → **"New repository"**
3. Donnez un nom (ex: `symfony2026-tp3`)
4. **Ne cochez PAS** "Initialize with README"
5. Cliquez sur **"Create repository"**
6. Copiez l'URL du dépôt (ex: `https://github.com/VOTRE_USERNAME/symfony2026-tp3.git`)
7. Utilisez cette URL dans la commande `git remote add origin`

## Authentification GitHub

Quand vous faites `git push`, GitHub vous demandera :
- **Username** : votre nom d'utilisateur GitHub
- **Password** : utilisez un **Personal Access Token** (pas votre mot de passe)

### Créer un token GitHub

1. GitHub → **Settings** → **Developer settings** → **Personal access tokens** → **Tokens (classic)**
2. **Generate new token (classic)**
3. Donnez un nom (ex: "symfony-project")
4. Cochez **`repo`** (toutes les permissions repo)
5. Cliquez sur **"Generate token"**
6. **Copiez le token** (vous ne pourrez plus le voir après !)
7. Utilisez ce token comme mot de passe

## Commandes complètes (copier-coller)

```bash
# Aller dans le dossier du projet
cd /home/med/Projects/symfony2026

# Ajouter tous les fichiers
git add .

# Faire un commit
git commit -m "Projet complet : Site e-learning avec page produit - TP 3 EHEI 2025/2026"

# Si vous devez ajouter le dépôt distant (remplacez l'URL)
# git remote add origin https://github.com/VOTRE_USERNAME/NOM_DEPOT.git

# Pousser sur GitHub
git push -u origin main
```

## Vérifier que tout est bien poussé

Allez sur votre dépôt GitHub dans le navigateur. Vous devriez voir :
- ✅ README.md
- ✅ Tous les fichiers dans `src/`
- ✅ Tous les templates dans `templates/`
- ✅ Le fichier `composer.json`

## ⚠️ Important

Les fichiers suivants sont automatiquement ignorés (c'est normal) :
- `/vendor/` (dépendances)
- `/var/` (cache)
- `/.env.local` (variables sensibles)

Ces fichiers ne doivent PAS être sur GitHub.

---

**C'est tout ! Votre projet sera sur GitHub. 🎉**

