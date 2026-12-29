# RAZI-Morpion

Quatre jeux de plateau en Java, avec une interface graphique (Swing) et un mode console. Projet de groupe réalisé à Polytech Lyon.

## Les jeux

- **Morpion** (3 x 3)
- **Puissance 4**
- **Morpion 3D** (3 x 3 x 3)
- **Échecs** : roque, prise en passant, promotion en reine, échec et mat, pat

## Organisation du code

Le projet suit le modèle MVC : `modele` (règles et plateau), `vue` (fenêtres et console), `controleur`. Tous les jeux héritent de la classe `Jeu`. Les déplacements des pièces d'échecs utilisent le patron décorateur (`modele/deplacements`).

## Lancer le projet

Il faut Java 17 ou plus récent, et Maven. Les commandes se lancent depuis le dossier `Code`, car les images et les sons y sont chargés.

```bash
cd Code
mvn compile exec:java
```

Un menu propose ensuite le mode console ou le mode graphique.

## Tests

```bash
cd Code
mvn test
```

## Auteurs

Amine Guesmi, Matteo et Yassine Razi.
