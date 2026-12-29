# GestStages

Application web de gestion des stages : entreprises, étudiants, professeurs et affectations. Projet réalisé en binôme à Polytech Lyon, en PHP (PDO), MySQL et Twig.

## Installation

Il faut PHP 8 (avec les extensions `pdo_mysql` et `mbstring`) et MySQL.

1. Importer `geststages/sql/geststages.sql` dans MySQL. Les données sont des exemples.
2. Adapter les identifiants de la base dans `geststages/config/db.php`.
3. Depuis la racine du dépôt, lancer `php -S localhost:8000`. Avec XAMPP, copier plutôt le dossier `geststages` dans `htdocs`.
4. Ouvrir `http://localhost:8000/geststages/connexion.php`. Compte d'exemple : `shaann01` / `shaann01` (professeur).

Les étudiants consultent les entreprises et les stages. Les professeurs peuvent aussi ajouter, modifier, supprimer et inscrire des stages.

## Limites connues

Projet pédagogique, à ne pas mettre en ligne tel quel : les mots de passe de la base d'exemple sont en clair et les suppressions passent par un simple lien.
