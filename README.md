# Liste téléphonique – CRUD PHP / MySQL

Application PHP + MySQL pour gérer des inscriptions : ajout, consultation, modification, suppression, export Excel et impression.

## Installation

1. Créer une base de données nommée `user`.
2. Importer `card_activation.sql` dans cette base.
3. Vérifier les identifiants MySQL dans `db.php` (par défaut `root` sans mot de passe).
4. Ouvrir `index.php` dans le navigateur.

Le dossier `upload_images/` est créé automatiquement au premier envoi de photo.

## Sécurité

- Toutes les requêtes utilisent des requêtes préparées (pas d'injection SQL).
- Toutes les données affichées sont échappées (pas de XSS).
- Seules les images (JPG, PNG, GIF, WEBP, 5 Mo max) sont acceptées, avec un nom de fichier aléatoire.
- La suppression passe par un formulaire POST avec confirmation.
