package allocReg;

import java.io.BufferedWriter;
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.HashSet;
import java.util.TreeSet;

public class AllocationReg {
    // R0 vaut toujours 0, R29 est le pointeur de pile, R30 et R31 servent aux
    // variables en mémoire : il reste R1 à R28 pour la coloration
    private static final int MAX_REGISTERS = 28;
    private static final int SP_REG = 29;
    private static final int TEMP_REG = 30;
    private static final int ADDR_REG = 31;
    private static final int DEBUT_PILE = 60000;

    private String fileName;
    private ControlGraph cfg;
    private CalculLV calculLV;
    private ConflictGraph conflictGraph;
    private int nbColors;
    private HashMap<String, Integer> AffecterReg;
    private HashSet<String> varsEnMemoire;
    private HashMap<String, Integer> emplacementsMemoire;
    private HashSet<String> reservedRegs;

    public AllocationReg(String fileName) {
        this.fileName = fileName;
        this.varsEnMemoire = new HashSet<>();
        this.emplacementsMemoire = new HashMap<>();
        this.reservedRegs = new HashSet<>();

        reservedRegs.add("R0");

        this.cfg = new ControlGraph(fileName);
        this.cfg.getGraph();

        this.calculLV = new CalculLV(this.cfg);

        this.conflictGraph = new ConflictGraph(this.cfg, this.calculLV, this.varsEnMemoire, this.reservedRegs);
        this.conflictGraph.getGraph();

        this.nbColors = this.conflictGraph.color();

        if (this.nbColors > MAX_REGISTERS) {
            System.out.println("\nLe graphe nécessite " + this.nbColors + " couleurs.");
            System.out.println("Déplacement de variables en mémoire : \n");
            gererDepassementRegistres();
        }

        this.AffecterReg = new HashMap<>();
        for (String variable : this.conflictGraph.getVertices()) {
            // Couleur 0 -> R1, couleur 1 -> R2...
            this.AffecterReg.put(variable, this.conflictGraph.getColor(variable) + 1);
        }
        this.AffecterReg.put("R0", 0);
    }

    private void gererDepassementRegistres() {
        int iteration = 0;

        while (nbColors > MAX_REGISTERS) {
            iteration++;

            String varADeplacer = choisirVariableADeplacer();

            if (varADeplacer == null) {
                System.err.println("Erreur : impossible de trouver une variable à déplacer.");
                break;
            }

            varsEnMemoire.add(varADeplacer);
            System.out.println("  Déplacement de " + varADeplacer + " en mémoire (conflits: " + conflictGraph.getDegree(varADeplacer) + ")");

            this.conflictGraph = new ConflictGraph(this.cfg, this.calculLV, this.varsEnMemoire, this.reservedRegs);
            this.conflictGraph.getGraph();

            this.nbColors = this.conflictGraph.color();
        }

        if (nbColors <= MAX_REGISTERS) {
            System.out.println("\nRéussite : " + varsEnMemoire.size() + " variables en mémoire");
            System.out.println("  Nouvelles couleurs nécessaires : " + nbColors);

            int offset = 0;
            for (String var : varsEnMemoire) {
                emplacementsMemoire.put(var, offset);
                offset++;
            }
        } else {
            System.err.println("\nÉchec après " + iteration + " itérations");
        }
    }

    private String choisirVariableADeplacer() {
        String varMax = null;
        int conflitsMax = -1;

        for (String var : conflictGraph.getVertices()) {
            // Les registres d'appel sont partagés entre deux fonctions, donc entre deux piles
            if (varsEnMemoire.contains(var) || reservedRegs.contains(var) || cfg.estRegistreAppel(var)) {
                continue;
            }

            int conflits = conflictGraph.getDegree(var);
            if (conflits > conflitsMax) {
                conflitsMax = conflits;
                varMax = var;
            }
        }

        return varMax;
    }

    public int getRegistre(String variable) {
        if (this.AffecterReg.containsKey(variable)) {
            return this.AffecterReg.get(variable);
        }
        return -1;
    }

    public boolean estColorable() {
        return this.nbColors <= MAX_REGISTERS;
    }

    public int getNbColors() {
        return this.nbColors;
    }

    public void afficherDebug() {
        System.out.println("GRAPHE DE CONTROLE");
        System.out.println(this.cfg);

        System.out.println("\nENSEMBLES LV");
        this.calculLV.afficherLVtab();

        System.out.println("\nGRAPHE DE CONFLITS");
        System.out.println(this.conflictGraph);

        System.out.println("\nCOLORATION");
        System.out.println("Nombre de couleurs utilisées : " + this.nbColors);

        if (!varsEnMemoire.isEmpty()) {
            System.out.println("\nVariables stockées en mémoire :");
            for (String var : varsEnMemoire) {
                System.out.println("  " + var + " -> @SP+" + emplacementsMemoire.get(var));
            }
        }

        System.out.println("\nAffectation des registres :");
        for (String variable : this.conflictGraph.getVertices()) {
            int reg = this.getRegistre(variable);
            System.out.println("  " + variable + " -> R" + reg);
        }

        if (this.estColorable()) {
            System.out.println("\nAllocation réussie.");
        } else {
            System.out.println("\nLe graphe nécessite " + this.nbColors + " couleurs.");
            System.out.println("  Allocation impossible même avec stockage mémoire.");
        }
    }

    public ControlGraph getControlGraph() {
        return this.cfg;
    }

    public CalculLV getCalculLV() {
        return this.calculLV;
    }

    public ConflictGraph getConflictGraph() {
        return this.conflictGraph;
    }

    /** Charge ou range une variable en mémoire : elle est à l'adresse SP + son emplacement. */
    private String accesMemoire(String op, String var, int reg) {
        return "ADDi R" + ADDR_REG + " R" + SP_REG + " " + emplacementsMemoire.get(var) + "\n"
             + op + " R" + reg + " R" + ADDR_REG + "\n";
    }

    /** Remplace les registres virtuels par les registres physiques. */
    public String reecriture() {
        StringBuilder code = new StringBuilder();
        code.append("ADDi R").append(SP_REG).append(" R0 ").append(DEBUT_PILE - varsEnMemoire.size()).append("\n");
        code.insert(0, "XOR R0 R0 R0\n");

        for (String instruction : cfg.getInstructions()) {
            String[] mots = instruction.split("\\s+");
            int op = mots[0].endsWith(":") ? 1 : 0;

            if (mots[op].equals("CALL")) {
                code.append(genererAppel(instruction, mots[op + 1]));
                continue;
            }
            if (mots[op].equals("RET")) {
                code.append("RET\n");
                continue;
            }

            HashSet<String> ecrites = calculLV.kill(instruction);
            StringBuilder avant = new StringBuilder();
            StringBuilder ligne = new StringBuilder(mots[op]);
            HashMap<String, Integer> charges = new HashMap<>();
            for (int i = op + 1; i < mots.length; i++) {
                String mot = mots[i];
                boolean destination = i == op + 1 && !ecrites.isEmpty();
                if (varsEnMemoire.contains(mot)) {
                    if (destination) {
                        ligne.append(" R").append(TEMP_REG);
                        continue;
                    }
                    // Au plus deux opérandes lus : le premier dans R30, le second dans R31
                    if (!charges.containsKey(mot)) {
                        int reg = charges.isEmpty() ? TEMP_REG : ADDR_REG;
                        avant.append(accesMemoire("LD", mot, reg));
                        charges.put(mot, reg);
                    }
                    ligne.append(" R").append(charges.get(mot));
                } else if (AffecterReg.containsKey(mot)) {
                    ligne.append(" R").append(AffecterReg.get(mot));
                } else {
                    ligne.append(" ").append(mot);
                }
            }

            // Le label doit précéder les chargements, sinon un saut les éviterait
            if (op == 1) code.append(mots[0]).append(" ");
            code.append(avant).append(ligne).append("\n");

            for (String var : ecrites) {
                if (varsEnMemoire.contains(var)) {
                    code.append(accesMemoire("ST", var, TEMP_REG));
                }
            }
        }
        return code.toString();
    }

    /**
     * Appel de fonction : sauvegarde les registres encore utiles après l'appel, réserve
     * une zone de pile pour les variables en mémoire de la fonction, puis restaure le tout.
     */
    private String genererAppel(String instruction, String fonction) {
        HashSet<String> utiles = new HashSet<>(calculLV.getLVexit(instruction));
        utiles.remove(cfg.getRetour(fonction));
        utiles.remove("R0");
        utiles.removeAll(varsEnMemoire);

        TreeSet<Integer> aSauver = new TreeSet<>();
        for (String var : utiles) {
            aSauver.add(AffecterReg.get(var));
        }

        StringBuilder code = new StringBuilder();
        for (int reg : aSauver) {
            code.append("SUBi R").append(SP_REG).append(" R").append(SP_REG).append(" 1\n");
            code.append("ST R").append(reg).append(" R").append(SP_REG).append("\n");
        }
        int cadre = varsEnMemoire.size();
        if (cadre > 0) code.append("SUBi R").append(SP_REG).append(" R").append(SP_REG).append(" ").append(cadre).append("\n");
        code.append("CALL ").append(fonction).append("\n");
        if (cadre > 0) code.append("ADDi R").append(SP_REG).append(" R").append(SP_REG).append(" ").append(cadre).append("\n");
        for (int reg : aSauver.descendingSet()) {
            code.append("LD R").append(reg).append(" R").append(SP_REG).append("\n");
            code.append("ADDi R").append(SP_REG).append(" R").append(SP_REG).append(" 1\n");
        }
        return code.toString();
    }

    public void reecritureOutput() {
        String texte = reecriture();
        Path output = Path.of("prog.asm");

        try (BufferedWriter writer = Files.newBufferedWriter(output)) {
            writer.write(texte);
            System.out.println("\nFichier prog.asm généré avec succès.");
        } catch (IOException e) {
            System.err.println("Erreur lors de l'écriture du fichier : " + e.getMessage());
            e.printStackTrace();
        }
    }
}
