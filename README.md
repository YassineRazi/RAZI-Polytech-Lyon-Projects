# GestStages

Application web de gestion des stages : entreprises, étudiants, professeurs et affectations. Projet réalisé en binôme à Polytech Lyon, en PHP (PDO), MySQL et Twig.

## Installation

1. Copier le dossier `geststages` dans `htdocs` (XAMPP). L'application attend l'adresse `/geststages`.
2. Importer `geststages/sql/geststages.sql` dans MySQL. Les données sont des exemples.
3. Adapter les identifiants de la base dans `geststages/config/db.php`.
4. Ouvrir `http://localhost/geststages/connexion.php`.

## Limites connues

Projet pédagogique, à ne pas mettre en ligne tel quel : les mots de passe de la base d'exemple sont en clair et les suppressions passent par un simple lien.
