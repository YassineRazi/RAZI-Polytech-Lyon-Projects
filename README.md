# Compilateur TCL

Compilateur d'un petit langage impératif vers un assembleur simplifié, écrit en Java avec ANTLR. Projet réalisé en binôme à Polytech Lyon.

1. **Analyse** lexicale et syntaxique : grammaire `grammarTCL.g4`
2. **Typage** avec inférence (`auto`) et fonctions polymorphes : `TyperVisitor.java`
3. **Génération de code** avec un nombre illimité de registres : `CodeGenerator.java`
4. **Allocation de registres** par coloration de graphe : dossier `allocReg/`

Le langage gère les entiers, les booléens, les tableaux extensibles à plusieurs dimensions, `if`, `while`, `for` et les fonctions récursives.

## Utilisation

Il faut un JDK (11 ou plus) et Python 3.

```bash
javac -encoding UTF-8 -cp antlr-4.13.0-complete.jar -d bin *.java Asm/*.java Graph/*.java Type/*.java allocReg/*.java
java -cp "bin:antlr-4.13.0-complete.jar" Main test.tcl
python3 simproc.py
```

Sous Windows, remplacer `:` par `;` dans le `-cp`. La sortie du programme est écrite dans `sorties.txt`. L'option `--debug` de `Main` affiche les graphes et l'allocation.

## Tests

```bash
bash tests/lancer.sh
```
