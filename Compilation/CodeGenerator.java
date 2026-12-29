import java.util.ArrayList;
import java.util.HashMap;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

import Asm.*;
import org.antlr.v4.runtime.tree.AbstractParseTreeVisitor;
import Type.Type;
import Type.ArrayType;

public class CodeGenerator  extends AbstractParseTreeVisitor<Program> implements grammarTCLVisitor<Program> {

    /** Nombre d'éléments par bloc de tableau (la case suivante pointe vers le bloc suivant). */
    private static final int TAILLE_BLOC = 10;

    /** Registres servant à passer les paramètres et la valeur de retour d'une fonction. */
    private static class Fonction {
        final List<Integer> params = new ArrayList<>();
        int retour;
    }

    private int nbRegister = 1;
    private int nbLabels = 3;
    private final Map<String, Integer> varToReg = new HashMap<>();
    private final Map<String, Fonction> fonctions = new LinkedHashMap<>();
    /** Fonction en cours de génération, null dans le main. */
    private Fonction fonctionCourante = null;
    private final Map<grammarTCLParser.PrintContext, Type> typesAffiches;

    /**
     * Constructeur
     * @param typesAffiches type de la variable affichée par chaque print
     */
    public CodeGenerator(Map<grammarTCLParser.PrintContext, Type> typesAffiches) {
        this.typesAffiches = typesAffiches;
    }

    /**
     * Décrit les conventions d'appel pour l'allocateur de registres.
     * Une ligne par fonction : "#FCT nom registreRetour registresParams..."
     */
    public String getEntete() {
        StringBuilder sb = new StringBuilder();
        for (Map.Entry<String, Fonction> e : fonctions.entrySet()) {
            sb.append("#FCT ").append(e.getKey()).append(" R").append(e.getValue().retour);
            for (int param : e.getValue().params) sb.append(" R").append(param);
            sb.append("\n");
        }
        return sb.toString();
    }

    public int getNewRegister() {
        nbRegister++;
        return nbRegister;
    }

    public String getNewLabel() {
        nbLabels++;
        return "label" + nbLabels;
    }

    public Instruction getLabelInstruction(String labelName) {
        // Renvoie une instruction vide qui permet de sauter à un endroit spécifique
        return new UAL(labelName, UAL.Op.XOR, 0, 0, 0);
    }

    @Override
    public Program visitNegation(grammarTCLParser.NegationContext ctx) {
        Program pCtx = visit(ctx.getChild(1));
        int addr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pCtx);
        p.addInstruction(new UALi(UALi.Op.SUB, getNewRegister(), addr, 1));
        int tempAddr = this.nbRegister;
        p.addInstruction(new UAL(UAL.Op.SUB, getNewRegister(), 0, tempAddr));
        return p;
    }

    @Override
    public Program visitComparison(grammarTCLParser.ComparisonContext ctx) {
        Program pLeft = visit(ctx.getChild(0));
        int leftAddr = this.nbRegister;
        Program pRight = visit(ctx.getChild(2));
        int rightAddr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pLeft);
        p.addInstructions(pRight);

        String trueLabel = getNewLabel();
        String falseLabel = getNewLabel();
        String endLabel = getNewLabel();

        String ope = ctx.getChild(1).getText();

        CondJump.Op saut;
        switch (ope) {
            case ">":  saut = CondJump.Op.JSUP; break;
            case "<":  saut = CondJump.Op.JINF; break;
            case ">=": saut = CondJump.Op.JSEQ; break;
            default:   saut = CondJump.Op.JIEQ; break;
        }
        p.addInstruction(new CondJump(saut, leftAddr, rightAddr, trueLabel));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, falseLabel));

        // Les deux blocs écrivent dans le même registre résultat
        int res = getNewRegister();

        // Bloc qui renvoie 1
        p.addInstruction(new UALi(trueLabel, UALi.Op.ADD, res, 0, 1));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, endLabel));

        // Bloc qui renvoie 0
        p.addInstruction(new UAL(falseLabel, UAL.Op.XOR, res, 0, 0));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, endLabel));

        p.addInstruction(getLabelInstruction(endLabel));
        return p;
    }

    @Override
    public Program visitOr(grammarTCLParser.OrContext ctx) {
        Program pLeft = visit(ctx.getChild(0));
        int leftAddr = this.nbRegister;
        Program pRight = visit(ctx.getChild(2));
        int rightAddr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pLeft);
        p.addInstructions(pRight);
        p.addInstruction(new UAL(UAL.Op.OR, getNewRegister(), leftAddr, rightAddr));
        return p;
    }

    @Override
    public Program visitOpposite(grammarTCLParser.OppositeContext ctx) {
        Program pCtx = visit(ctx.getChild(1));
        int addr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pCtx);
        p.addInstruction(new UAL(UAL.Op.SUB, getNewRegister(), 0, addr));
        return p;
    }

    @Override
    public Program visitInteger(grammarTCLParser.IntegerContext ctx) {
        int value = Integer.parseInt(ctx.getText());
        Program p = new Program();
        p.addInstruction(new UALi(UALi.Op.ADD, getNewRegister(), 0, value));
        return p;
    }

    // --- TABLEAUX ---
    // Un tableau est l'adresse de : [taille][10 cases][adresse du bloc suivant, 0 si aucun]
    // Les blocs suivants ont la forme : [10 cases][adresse du bloc suivant]
    // La case mémoire 0 contient la prochaine adresse libre du tas.

    /** Réserve nbCases cases sur le tas, mises à 0, et met leur adresse dans dest. */
    private void allouer(Program p, int dest, int nbCases) {
        p.addInstruction(new Mem(Mem.Op.LD, dest, 0));
        int curseur = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, curseur, dest, 0));
        for (int i = 0; i < nbCases; i++) {
            p.addInstruction(new Mem(Mem.Op.ST, 0, curseur));
            p.addInstruction(new UALi(UALi.Op.ADD, curseur, curseur, 1));
        }
        p.addInstruction(new Mem(Mem.Op.ST, curseur, 0));
    }

    /** Alloue un tableau vide (taille + premier bloc). */
    private void allouerTableau(Program p, int dest) {
        allouer(p, dest, 1 + TAILLE_BLOC + 1);
    }

    /**
     * Avance de bloc en bloc jusqu'à celui qui contient l'indice.
     * En sortie, bloc + indice est l'adresse de la case.
     * @param creer true pour créer les blocs manquants (écriture)
     */
    private void chercherBloc(Program p, int bloc, int indice, boolean creer) {
        String debut = getNewLabel();
        String fin = getNewLabel();
        int tailleBloc = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, tailleBloc, 0, TAILLE_BLOC));
        p.addInstruction(getLabelInstruction(debut));
        p.addInstruction(new CondJump(CondJump.Op.JINF, indice, tailleBloc, fin));

        int lien = getNewRegister();
        int suivant = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, lien, bloc, TAILLE_BLOC));
        p.addInstruction(new Mem(Mem.Op.LD, suivant, lien));
        if (creer) {
            String existe = getNewLabel();
            p.addInstruction(new CondJump(CondJump.Op.JNEQ, suivant, 0, existe));
            allouer(p, suivant, TAILLE_BLOC + 1);
            p.addInstruction(new Mem(Mem.Op.ST, suivant, lien));
            p.addInstruction(getLabelInstruction(existe));
        }
        p.addInstruction(new UALi(UALi.Op.ADD, bloc, suivant, 0));
        p.addInstruction(new UALi(UALi.Op.SUB, indice, indice, TAILLE_BLOC));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, debut));
        p.addInstruction(getLabelInstruction(fin));
    }

    @Override
    public Program visitTab_access(grammarTCLParser.Tab_accessContext ctx) {
        Program p = new Program();
        p.addInstructions(visit(ctx.expr(0)));
        int tableau = this.nbRegister;
        p.addInstructions(visit(ctx.expr(1)));
        int indice = this.nbRegister;

        int bloc = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, bloc, tableau, 1));
        chercherBloc(p, bloc, indice, false);

        int adresse = getNewRegister();
        p.addInstruction(new UAL(UAL.Op.ADD, adresse, bloc, indice));
        p.addInstruction(new Mem(Mem.Op.LD, getNewRegister(), adresse));
        return p;
    }

    @Override
    public Program visitBrackets(grammarTCLParser.BracketsContext ctx) {
        return visit(ctx.getChild(1));
    }

    @Override
    public Program visitCall(grammarTCLParser.CallContext ctx) {
        String nom = ctx.VAR().getText();
        Fonction f = fonctions.get(nom);
        Program p = new Program();

        // Tous les arguments sont évalués avant de remplir les registres de paramètres,
        // sinon un appel imbriqué f(1, f(2, 3)) les écraserait
        List<Integer> args = new ArrayList<>();
        for (grammarTCLParser.ExprContext expr : ctx.expr()) {
            p.addInstructions(visit(expr));
            args.add(this.nbRegister);
        }
        for (int i = 0; i < args.size(); i++) {
            p.addInstruction(new UALi(UALi.Op.ADD, f.params.get(i), args.get(i), 0));
        }
        p.addInstruction(new JumpCall(JumpCall.Op.CALL, nom));

        // On copie la valeur de retour dans un nouveau registre
        p.addInstruction(new UALi(UALi.Op.ADD, getNewRegister(), f.retour, 0));
        return p;
    }

    @Override
    public Program visitBoolean(grammarTCLParser.BooleanContext ctx) {
        String boolVal = ctx.getChild(0).getText();
        int value = 0;
        if(boolVal.equals("true")) {
            value = 1;
        }
        Program p = new Program();
        p.addInstruction(new UALi(UALi.Op.ADD, getNewRegister(), 0, value));
        return p;
    }

    @Override
    public Program visitAnd(grammarTCLParser.AndContext ctx) {
        Program pLeft = visit(ctx.getChild(0));
        int leftAddr = this.nbRegister;
        Program pRight = visit(ctx.getChild(2));
        int rightAddr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pLeft);
        p.addInstructions(pRight);
        p.addInstruction(new UAL(UAL.Op.AND, getNewRegister(), leftAddr, rightAddr));
        return p;
    }

    @Override
    public Program visitVariable(grammarTCLParser.VariableContext ctx) {
        String varName = ctx.getChild(0).getText();
        Program p = new Program();
        p.addInstruction(new UALi(UALi.Op.ADD, getNewRegister(), varToReg.get(varName), 0));
        return p;
    }

    @Override
    public Program visitMultiplication(grammarTCLParser.MultiplicationContext ctx) {
        Program pLeft = visit(ctx.getChild(0));
        int leftAddr = this.nbRegister;
        Program pRight = visit(ctx.getChild(2));
        int rightAddr = this.nbRegister;

        String ope = ctx.getChild(1).getText();

        Program p = new Program();
        p.addInstructions(pLeft);
        p.addInstructions(pRight);

        if(ope.equals("*")) {
            p.addInstruction(new UAL(UAL.Op.MUL, getNewRegister(), leftAddr, rightAddr));
        } else if(ope.equals("/")) {
            p.addInstruction(new UAL(UAL.Op.DIV, getNewRegister(), leftAddr, rightAddr));
        } else {
            p.addInstruction(new UAL(UAL.Op.MOD, getNewRegister(), leftAddr, rightAddr));
        }

        return p;
    }

    @Override
    public Program visitEquality(grammarTCLParser.EqualityContext ctx) {
        Program pLeft = visit(ctx.getChild(0));
        int leftAddr = this.nbRegister;
        Program pRight = visit(ctx.getChild(2));
        int rightAddr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pLeft);
        p.addInstructions(pRight);

        String trueLabel = getNewLabel();
        String falseLabel = getNewLabel();
        String endLabel = getNewLabel();

        String ope = ctx.getChild(1).getText();

        if(ope.equals("==")) {
            p.addInstruction(new CondJump(CondJump.Op.JEQU, leftAddr, rightAddr, trueLabel));
            p.addInstruction(new JumpCall(JumpCall.Op.JMP, falseLabel));
        } else {
            // Cas ope == '!='
            p.addInstruction(new CondJump(CondJump.Op.JNEQ, leftAddr, rightAddr, trueLabel));
            p.addInstruction(new JumpCall(JumpCall.Op.JMP, falseLabel));
        }

        // Les deux blocs écrivent dans le même registre résultat
        int res = getNewRegister();

        // Bloc qui renvoie 1
        p.addInstruction(new UALi(trueLabel, UALi.Op.ADD, res, 0, 1));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, endLabel));

        // Bloc qui renvoie 0
        p.addInstruction(new UAL(falseLabel, UAL.Op.XOR, res, 0, 0));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, endLabel));

        p.addInstruction(getLabelInstruction(endLabel));
        return p;
    }

    @Override
    public Program visitTab_initialization(grammarTCLParser.Tab_initializationContext ctx) {
        Program p = new Program();
        int nbElt = ctx.expr().size();

        int tableau = getNewRegister();
        allouerTableau(p, tableau);
        int taille = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, taille, 0, nbElt));
        p.addInstruction(new Mem(Mem.Op.ST, taille, tableau));

        int bloc = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, bloc, tableau, 1));
        for (int i = 0; i < nbElt; i++) {
            if (i > 0 && i % TAILLE_BLOC == 0) {
                // Bloc plein : on en chaîne un nouveau
                int nouveau = getNewRegister();
                allouer(p, nouveau, TAILLE_BLOC + 1);
                int lien = getNewRegister();
                p.addInstruction(new UALi(UALi.Op.ADD, lien, bloc, TAILLE_BLOC));
                p.addInstruction(new Mem(Mem.Op.ST, nouveau, lien));
                p.addInstruction(new UALi(UALi.Op.ADD, bloc, nouveau, 0));
            }
            p.addInstructions(visit(ctx.expr(i)));
            int valeur = this.nbRegister;
            int adresse = getNewRegister();
            p.addInstruction(new UALi(UALi.Op.ADD, adresse, bloc, i % TAILLE_BLOC));
            p.addInstruction(new Mem(Mem.Op.ST, valeur, adresse));
        }

        // Le résultat de l'expression est le dernier registre créé
        p.addInstruction(new UALi(UALi.Op.ADD, getNewRegister(), tableau, 0));
        return p;
    }

    @Override
    public Program visitAddition(grammarTCLParser.AdditionContext ctx) {
        Program pLeft = visit(ctx.getChild(0));
        int leftAddr = this.nbRegister;
        Program pRight = visit(ctx.getChild(2));
        int rightAddr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pLeft);
        p.addInstructions(pRight);
        String ope = ctx.getChild(1).getText();
        if(ope.equals("+")) {
            p.addInstruction(new UAL(UAL.Op.ADD, getNewRegister(), leftAddr, rightAddr));
        } else {
            // ope == "-"
            p.addInstruction(new UAL(UAL.Op.SUB, getNewRegister(), leftAddr, rightAddr));
        }
        return p;
    }

    @Override
    public Program visitBase_type(grammarTCLParser.Base_typeContext ctx) {
        // Un type ne produit pas de code
        return new Program();
    }

    @Override
    public Program visitTab_type(grammarTCLParser.Tab_typeContext ctx) {
        // Un type ne produit pas de code
        return new Program();
    }

    @Override
    public Program visitDeclaration(grammarTCLParser.DeclarationContext ctx) {
        Program p = new Program();
        int varReg = getNewRegister();

        if (ctx.expr() != null) {
            p.addInstructions(visit(ctx.expr()));
            p.addInstruction(new UALi(UALi.Op.ADD, varReg, this.nbRegister, 0));
        } else if (ctx.type() instanceof grammarTCLParser.Tab_typeContext) {
            allouerTableau(p, varReg);
        } else {
            // Sans valeur initiale, une variable vaut 0 (ou false)
            p.addInstruction(new UALi(UALi.Op.ADD, varReg, 0, 0));
        }

        varToReg.put(ctx.VAR().getText(), varReg);
        return p;
    }

    @Override
    public Program visitPrint(grammarTCLParser.PrintContext ctx) {
        Program p = new Program();
        afficher(p, varToReg.get(ctx.VAR().getText()), typesAffiches.get(ctx));
        return p;
    }

    private void afficherCaractere(Program p, char c) {
        int reg = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, reg, 0, (int) c));
        p.addInstruction(new Asm.IO(Asm.IO.Op.OUT, reg));
    }

    /**
     * Affiche une valeur, ou récursivement un tableau : [1, 2, 3].
     * Un '|' remplace la virgule au changement de bloc.
     */
    private void afficher(Program p, int valeur, Type type) {
        if (!(type instanceof ArrayType)) {
            p.addInstruction(new Asm.IO(Asm.IO.Op.PRINT, valeur));
            return;
        }

        String debut = getNewLabel();
        String virgule = getNewLabel();
        String element = getNewLabel();
        String fin = getNewLabel();

        int taille = getNewRegister();
        int bloc = getNewRegister();
        int affiches = getNewRegister();
        int position = getNewRegister();
        int tailleBloc = getNewRegister();

        afficherCaractere(p, '[');
        // Une ligne non initialisée d'un tableau 2D vaut 0 : on l'affiche comme vide
        p.addInstruction(new CondJump(CondJump.Op.JEQU, valeur, 0, fin));
        p.addInstruction(new Mem(Mem.Op.LD, taille, valeur));
        p.addInstruction(new UALi(UALi.Op.ADD, bloc, valeur, 1));
        p.addInstruction(new UALi(UALi.Op.ADD, affiches, 0, 0));
        p.addInstruction(new UALi(UALi.Op.ADD, position, 0, 0));
        p.addInstruction(new UALi(UALi.Op.ADD, tailleBloc, 0, TAILLE_BLOC));

        p.addInstruction(getLabelInstruction(debut));
        p.addInstruction(new CondJump(CondJump.Op.JSEQ, affiches, taille, fin));
        p.addInstruction(new CondJump(CondJump.Op.JEQU, affiches, 0, element));
        p.addInstruction(new CondJump(CondJump.Op.JNEQ, position, tailleBloc, virgule));

        // Changement de bloc
        afficherCaractere(p, '|');
        int lien = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, lien, bloc, TAILLE_BLOC));
        p.addInstruction(new Mem(Mem.Op.LD, bloc, lien));
        p.addInstruction(new UALi(UALi.Op.ADD, position, 0, 0));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, element));

        p.addInstruction(getLabelInstruction(virgule));
        afficherCaractere(p, ',');
        afficherCaractere(p, ' ');

        p.addInstruction(getLabelInstruction(element));
        int adresse = getNewRegister();
        int contenu = getNewRegister();
        p.addInstruction(new UAL(UAL.Op.ADD, adresse, bloc, position));
        p.addInstruction(new Mem(Mem.Op.LD, contenu, adresse));
        afficher(p, contenu, ((ArrayType) type).getTabType());
        p.addInstruction(new UALi(UALi.Op.ADD, affiches, affiches, 1));
        p.addInstruction(new UALi(UALi.Op.ADD, position, position, 1));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, debut));

        p.addInstruction(getLabelInstruction(fin));
        afficherCaractere(p, ']');
    }

    @Override
    public Program visitAssignment(grammarTCLParser.AssignmentContext ctx) {
        Program p = new Program();
        int varReg = varToReg.get(ctx.VAR().getText());
        int nbIndices = ctx.expr().size() - 1;

        // La valeur est toujours la dernière expression
        p.addInstructions(visit(ctx.expr(nbIndices)));
        int valeur = this.nbRegister;

        if (nbIndices == 0) {
            p.addInstruction(new UALi(UALi.Op.ADD, varReg, valeur, 0));
            return p;
        }

        int tableau = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, tableau, varReg, 0));
        int adresse = 0;
        for (int i = 0; i < nbIndices; i++) {
            if (i > 0) {
                // On descend dans le sous-tableau, créé s'il n'existe pas encore
                String existe = getNewLabel();
                int sousTableau = getNewRegister();
                p.addInstruction(new Mem(Mem.Op.LD, sousTableau, adresse));
                p.addInstruction(new CondJump(CondJump.Op.JNEQ, sousTableau, 0, existe));
                allouerTableau(p, sousTableau);
                p.addInstruction(new Mem(Mem.Op.ST, sousTableau, adresse));
                p.addInstruction(getLabelInstruction(existe));
                tableau = sousTableau;
            }

            p.addInstructions(visit(ctx.expr(i)));
            int indice = this.nbRegister;

            // Écrire après la fin agrandit le tableau
            String tailleOk = getNewLabel();
            int taille = getNewRegister();
            p.addInstruction(new Mem(Mem.Op.LD, taille, tableau));
            p.addInstruction(new CondJump(CondJump.Op.JINF, indice, taille, tailleOk));
            int nouvelleTaille = getNewRegister();
            p.addInstruction(new UALi(UALi.Op.ADD, nouvelleTaille, indice, 1));
            p.addInstruction(new Mem(Mem.Op.ST, nouvelleTaille, tableau));
            p.addInstruction(getLabelInstruction(tailleOk));

            int bloc = getNewRegister();
            p.addInstruction(new UALi(UALi.Op.ADD, bloc, tableau, 1));
            chercherBloc(p, bloc, indice, true);
            adresse = getNewRegister();
            p.addInstruction(new UAL(UAL.Op.ADD, adresse, bloc, indice));
        }

        p.addInstruction(new Mem(Mem.Op.ST, valeur, adresse));
        return p;
    }

    @Override
    public Program visitBlock(grammarTCLParser.BlockContext ctx) {
        Program p = new Program();

        for(int i=1; i<ctx.getChildCount()-1; i++) {
            Program pInstr = visit(ctx.getChild(i));
            p.addInstructions(pInstr);
        }

        return p;
    }

    @Override
    public Program visitIf(grammarTCLParser.IfContext ctx) {
        Program pCond = visit(ctx.getChild(2));
        int addr = this.nbRegister;
        Program p = new Program();
        p.addInstructions(pCond);

        String labelElse = getNewLabel();
        String labelFinInstr = getNewLabel();

        int valUn = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, valUn, 0, 1));
        // Si condition pas validee on dodge les instructions du if
        p.addInstruction(new CondJump(CondJump.Op.JINF, addr, valUn, labelElse));

        // Corp du if
        Program pCorp = visit(ctx.getChild(4));
        p.addInstructions(pCorp);
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, labelFinInstr));

        p.addInstruction(getLabelInstruction(labelElse));

        if(ctx.getChildCount() > 5) {
            Program pElse = visit(ctx.getChild(6));
            p.addInstructions(pElse);
        }

        // Instr utile juste pour le label
        p.addInstruction(getLabelInstruction(labelFinInstr));

        return p;
    }

    @Override
    public Program visitWhile(grammarTCLParser.WhileContext ctx) {
        Program pCond = visit(ctx.getChild(2));
        int addrCond = this.nbRegister;
        Program pCorp = visit(ctx.getChild(4));

        String labelDebWhile = getNewLabel();
        String labelFin = getNewLabel();

        Program p = new Program();
        // Pour pouvoir y retourner en fin de boucle
        p.addInstruction(getLabelInstruction(labelDebWhile));
        p.addInstructions(pCond);

        // Vérif de la condition
        int valUn = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, valUn, 0, 1));
        // Si condition pas validee on dodge les instructions du if
        p.addInstruction(new CondJump(CondJump.Op.JINF, addrCond, valUn, labelFin));

        p.addInstructions(pCorp);
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, labelDebWhile));
        p.addInstruction(getLabelInstruction(labelFin));

        return p;
    }

    @Override
    public Program visitFor(grammarTCLParser.ForContext ctx) {
        Program pInit = visit(ctx.getChild(2));
        Program pCond = visit(ctx.getChild(4));
        int addrCond = this.nbRegister;
        Program pIncr = visit(ctx.getChild(6));
        Program pCorp = visit(ctx.getChild(8));

        String labelDebFor = getNewLabel();
        String labelFin = getNewLabel();

        Program p = new Program();
        p.addInstructions(pInit);
        // Pour pouvoir y retourner en fin de boucle
        p.addInstruction(getLabelInstruction(labelDebFor));
        p.addInstructions(pCond);

        // Vérif de la condition
        int valUn = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, valUn, 0, 1));
        // Si condition pas validee on dodge les instructions du if
        p.addInstruction(new CondJump(CondJump.Op.JINF, addrCond, valUn, labelFin));

        p.addInstructions(pCorp);
        p.addInstructions(pIncr);
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, labelDebFor));

        p.addInstruction(getLabelInstruction(labelFin));

        return p;
    }

    @Override
    public Program visitReturn(grammarTCLParser.ReturnContext ctx) {
        Program p = new Program();
        p.addInstructions(visit(ctx.expr()));
        if (fonctionCourante == null) {
            // return dans le main : fin du programme
            p.addInstruction(new Stop());
        } else {
            p.addInstruction(new UALi(UALi.Op.ADD, fonctionCourante.retour, this.nbRegister, 0));
            p.addInstruction(new Ret());
        }
        return p;
    }

    @Override
    public Program visitCore_fct(grammarTCLParser.Core_fctContext ctx) {
        Program p = new Program();

        for(int i=1; i<ctx.getChildCount()-4; i++) {
            Program pCtx = visit(ctx.getChild(i));
            p.addInstructions(pCtx);
        }

        Program pExpr = visit(ctx.getChild(ctx.getChildCount()-3));
        p.addInstructions(pExpr);

        return p;
    }

    @Override
    public Program visitDecl_fct(grammarTCLParser.Decl_fctContext ctx) {
        Program p = new Program();
        String nom = ctx.VAR(0).getText();
        p.addInstruction(getLabelInstruction(nom));

        Fonction f = new Fonction();
        f.retour = getNewRegister();
        // Enregistrée avant le corps pour permettre la récursivité
        fonctions.put(nom, f);
        fonctionCourante = f;

        for (int i = 1; i < ctx.VAR().size(); i++) {
            // Le paramètre est copié dans une variable locale : un appel récursif
            // peut alors remplir le registre de paramètre sans perdre la valeur
            int param = getNewRegister();
            int local = getNewRegister();
            f.params.add(param);
            varToReg.put(ctx.VAR(i).getText(), local);
            p.addInstruction(new UALi(UALi.Op.ADD, local, param, 0));
        }

        p.addInstructions(visit(ctx.core_fct()));
        p.addInstruction(new UALi(UALi.Op.ADD, f.retour, this.nbRegister, 0));
        p.addInstruction(new Ret());

        fonctionCourante = null;
        return p;
    }

    @Override
    public Program visitMain(grammarTCLParser.MainContext ctx) {
        Program p = new Program();

        String mainLabel = getNewLabel();

        p.addInstruction(new UAL(UAL.Op.XOR, 0, 0, 0));
        p.addInstruction(new JumpCall(JumpCall.Op.JMP, mainLabel));

        for(int i=0; i<ctx.getChildCount()-3; i++) {
            Program pFct = visit(ctx.getChild(i));
            p.addInstructions(pFct);
        }

        p.addInstruction(getLabelInstruction(mainLabel));
        // Initialisation du tas : la case 0 contient la première adresse libre
        int tas = getNewRegister();
        p.addInstruction(new UALi(UALi.Op.ADD, tas, 0, 1));
        p.addInstruction(new Mem(Mem.Op.ST, tas, 0));
        Program pCorp = visit(ctx.getChild(ctx.getChildCount()-2));
        p.addInstructions(pCorp);

        p.addInstruction(new Stop());

        return p;
    }


}