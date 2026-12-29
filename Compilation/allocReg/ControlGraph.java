package allocReg;

import Graph.*;
import java.io.BufferedReader;
import java.io.FileReader;
import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;

public class ControlGraph extends OrientedGraph<String> {
    private String fileName;
    private ArrayList<String> instructions;
    private ArrayList<String> ops = new ArrayList<>(List.of("JINF","JEQU","JSUP","JNEQ","JIEQ","JSEQ"));
    private HashMap<String, String> labelMap;
    /** nom de fonction -> [registre de retour, registres des paramètres...] */
    private HashMap<String, List<String>> fonctions = new HashMap<>();

    public ControlGraph(String fileName){
        this.fileName = fileName;
        this.instructions = new ArrayList<>();
        this.labelMap = new HashMap<>();

        try (BufferedReader br = new BufferedReader(new FileReader(fileName))) {
            String line;
            String fonctionCourante = "";
            while ((line = br.readLine()) != null) {
                line = line.trim();
                if (line.startsWith("#FCT ")) {
                    String[] mots = line.split("\\s+");
                    fonctions.put(mots[1], List.of(mots).subList(2, mots.length));
                } else if (!line.isEmpty() && !line.startsWith("#")) {
                    String premier = line.split("\\s+")[0];
                    if (premier.endsWith(":") && fonctions.containsKey(premier.substring(0, premier.length() - 1))) {
                        fonctionCourante = premier.substring(0, premier.length() - 1);
                    }
                    // On distingue les RET pour savoir quel registre de retour est utilisé
                    this.instructions.add(line.equals("RET") ? "RET " + fonctionCourante : line);
                }
            }
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    /** @return le registre de retour de la fonction */
    public String getRetour(String fonction) {
        return fonctions.get(fonction).get(0);
    }

    /** @return les registres des paramètres de la fonction */
    public List<String> getParams(String fonction) {
        return fonctions.get(fonction).subList(1, fonctions.get(fonction).size());
    }

    /** @return true si le registre sert à passer un paramètre ou une valeur de retour */
    public boolean estRegistreAppel(String registre) {
        return fonctions.values().stream().anyMatch(regs -> regs.contains(registre));
    }

    public ArrayList<String> getInstructions(){
        return this.instructions;
    }

    public OrientedGraph<String> getGraph() {
        // Premier passage : construire la map des labels
        for (String instruction : instructions) {
            String[] words = instruction.trim().split("\\s+");
            if (words.length > 0 && words[0].endsWith(":")) {
                String label = words[0].substring(0, words[0].length() - 1);
                labelMap.put(label, instruction);
            }
        }

        // Second passage : construire le graphe
        for (int i = 0; i < instructions.size(); i++) {
            String instruction = instructions.get(i);
            this.addVertex(instruction);

            if (instruction.equals("STOP")) {
                continue; // Pas de successeur
            }

            String[] words = instruction.split("\\s+");
            int opIndex = 0;

            if (words[0].endsWith(":")) {
                opIndex = 1;
            }

            if (opIndex >= words.length) continue;

            String opcode = words[opIndex];

            // JUMP inconditionnel
            if (opcode.equals("JMP")) {
                String targetLabel = words[opIndex + 1];
                if (labelMap.containsKey(targetLabel)) {
                    this.addEdge(instruction, labelMap.get(targetLabel));
                }
            }
            // CALL : au retour, on continue à l'instruction suivante. L'effet de la fonction
            // (paramètres lus, valeur de retour écrite) est décrit par gen/kill dans CalculLV
            else if (opcode.equals("CALL")) {
                if (i + 1 < instructions.size()) {
                    this.addEdge(instruction, instructions.get(i + 1));
                }
            }
            // RET : retour de fonction (pas de successeur direct, géré par la pile)
            else if (opcode.equals("RET")) {
                // Pas d'arc ajouté, le retour est dynamique
                continue;
            }
            // Branchements conditionnels
            else if (ops.contains(opcode)) {
                String targetLabel = words[opIndex + 3];

                if (i + 1 < instructions.size()) {
                    this.addEdge(instruction, instructions.get(i + 1));
                }

                if (labelMap.containsKey(targetLabel)) {
                    this.addEdge(instruction, labelMap.get(targetLabel));
                }
            }
            // Instruction séquentielle normale
            else {
                if (i + 1 < instructions.size()) {
                    this.addEdge(instruction, instructions.get(i + 1));
                }
            }
        }

        return this;
    }

    public ArrayList<String> getOps(){
        return ops;
    }
}