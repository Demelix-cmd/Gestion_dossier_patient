# SA-DOSSIER - Gestion de dossier patient

## Description

`SA-DOSSIER` est une application web PHP/MySQL pour la gestion de dossiers médicaux personnels. Elle permet aux patients de stocker et d'organiser des documents médicaux, d'ajouter des maladies chroniques, et de suivre leurs informations de santé de manière simple et sécurisée.

## Fonctionnalités principales

- Inscription et connexion des utilisateurs
- Tableau de bord personnalisé
- Ajout, consultation et téléchargement de documents médicaux
- Enregistrement de maladies chroniques avec notes
- Mise à jour du profil utilisateur
- Administration des utilisateurs, documents et maladies chroniques
- Export CSV des documents et des maladies chroniques
- Notifications internes selon le type de document ajouté

## Installation

1. Clonez le dépôt ou copiez les fichiers dans votre serveur web.
2. Assurez-vous d'avoir un serveur PHP (7.4+ recommandé) et MySQL/MariaDB.
3. Importez la base de données depuis `database.sql` :

```bash
mysql -u <utilisateur> -p <nom_de_la_base> < database.sql
```

4. Configurez la connexion à la base de données dans `includes/db.php`.
5. Vérifiez que le répertoire `public/uploads/` existe et est accessible en écriture par le serveur web.
6. Placez les fichiers CSS et JS dans `public/css/style.css` et `public/js/dashboard.js` si nécessaire.
7. Ouvrez l'application dans votre navigateur via `index.php`.

## Base de données

Le schéma contient les tables suivantes :

- `utilisateurs`
- `documents`
- `maladies_chroniques`
- `notifications`

### Tables importantes

- `utilisateurs`
  - `prenom`, `nom`, `email`, `mot_de_passe`, `groupe_sanguin`, `allergies`, `antecedents_familiaux`, `role`
- `documents`
  - `utilisateur_id`, `titre`, `type`, `tags`, `notes`, `nom_fichier`, `chemin_fichier`
- `maladies_chroniques`
  - `utilisateur_id`, `nom_maladie`, `notes`
- `notifications`
  - `utilisateur_id`, `type`, `message`, `date_notification`, `lu`

## Structure du projet

- `index.php` : page d'accueil, inscription et connexion
- `dashboard.php` : tableau de bord utilisateur
- `add_document.php` : ajout de document médical
- `add_condition.php` : ajout de maladie chronique
- `profile.php` : mise à jour du profil utilisateur
- `admin.php` : interface d'administration
- `create_admin.php` : création d'un compte administrateur
- `delete_document.php` / `delete_maladie.php` : suppression de données
- `export_documents.php` / `export_maladies.php` : export CSV
- `logout.php` : déconnexion
- `database.sql` : script de création des tables

## Utilisation

- Rendez-vous sur `index.php` pour vous inscrire ou vous connecter.
- Une fois connecté, utilisez `dashboard.php` pour accéder à vos documents et maladies.
- `add_document.php` pour ajouter un document ou un fichier médical.
- `add_condition.php` pour enregistrer une maladie chronique.
- `profile.php` pour mettre à jour vos informations personnelles.
- Les administrateurs peuvent accéder à `admin.php` pour gérer les utilisateurs et les données globales.

## Administration

Les comptes administrateur peuvent :

- Consulter tous les utilisateurs inscrits
- Voir et gérer l'ensemble des documents
- Voir et supprimer des maladies chroniques
- Exporter les données au format CSV

## Bonnes pratiques

- Placez les fichiers de configuration et d'accès à la base de données en dehors du dossier public si possible.
- Validez et nettoyez les fichiers uploadés avant stockage.
- Activez HTTPS en production.
- Utilisez `password_hash()` pour stocker les mots de passe.

## Améliorations possibles

- Ajouter une page de connexion dédiée (`login.php` si nécessaire)
- Ajouter la modification et suppression des documents/maladies depuis le tableau de bord
- Renforcer la gestion des rôles et des permissions
- Ajouter des filtres et tris plus avancés
- Renforcer la validation côté serveur et le contrôle des uploads

---

*Projet conçu pour faciliter la gestion des dossiers de santé en milieu francophone.*