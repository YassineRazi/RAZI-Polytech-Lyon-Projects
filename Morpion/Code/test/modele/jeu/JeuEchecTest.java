package modele.jeu;

import modele.plateau.Case;
import modele.plateau.Plateau;
import org.junit.Test;

import static org.junit.Assert.*;

/**
 * Tests unitaires pour la logique du Jeu d'Échec.
 * * Scénario testé Fool's Mate
 * * Blancs : Pion f2 -> f3
 * Noirs  : Pion e7 -> e5
 * Blancs : Pion g2 -> g4
 * Noirs  : Reine d8 -> h4 (Echec et Mat)
 */
public class JeuEchecTest {

    @Test
    public void testMatDuLion() {
        // On crée un plateau classique 8x8 et le jeu d'échecs
        Plateau plateau = new Plateau(8, 8);
        JeuEchec jeu = new JeuEchec(plateau);

        // Vérifications initiales
        assertFalse("La partie ne doit pas être terminée au début", jeu.estTermine());
        assertEquals("C'est aux Blancs de commencer", jeu.getJoueurBlanc(), jeu.getJoueurCourant());

        Case f2 = Plateau.getCase(6, 5);
        Case f3 = Plateau.getCase(5, 5);

        boolean coup1Valide = jeu.jouerPartie(new Coup(f2, f3));
        assertTrue("Le coup f2-f3 devrait être valide", coup1Valide);
        assertFalse("La partie continue", jeu.estTermine());
        assertEquals("C'est aux Noirs de jouer", jeu.getJoueurNoir(), jeu.getJoueurCourant());

        Case e7 = Plateau.getCase(1, 4);
        Case e5 = Plateau.getCase(3, 4);

        boolean coup2Valide = jeu.jouerPartie(new Coup(e7, e5));
        assertTrue("Le coup e7-e5 devrait être valide", coup2Valide);
        assertFalse("La partie continue", jeu.estTermine());

        Case g2 = Plateau.getCase(6, 6);
        Case g4 = Plateau.getCase(4, 6);

        boolean coup3Valide = jeu.jouerPartie(new Coup(g2, g4));
        assertTrue("Le coup g2-g4 devrait être valide", coup3Valide);
        assertFalse("La partie continue", jeu.estTermine());

        Case d8 = Plateau.getCase(0, 3); // Reine noire
        Case h4 = Plateau.getCase(4, 7); // Case d'attaque
        boolean coup4Valide = jeu.jouerPartie(new Coup(d8, h4));
        assertTrue("Le coup Reine d8-h4 devrait être valide", coup4Valide);

        assertTrue("La partie devrait être terminée (Echec et Mat)", jeu.estTermine());
        assertNotNull("Il doit y avoir un gagnant", jeu.getGagnant());
        assertEquals("Le gagnant doit être le joueur NOIR", jeu.getJoueurNoir(), jeu.getGagnant());
    }

    /** Joue une suite de coups notés "e2e4" et vérifie que chacun est accepté. */
    private void jouer(JeuEchec jeu, String... coups) {
        for (String coup : coups) {
            assertTrue("Coup refusé : " + coup, tenter(jeu, coup));
        }
    }

    private boolean tenter(JeuEchec jeu, String coup) {
        return jeu.jouerPartie(new Coup(lire(coup.substring(0, 2)), lire(coup.substring(2))));
    }

    private Case lire(String c) {
        return Plateau.getCase(8 - (c.charAt(1) - '0'), c.charAt(0) - 'a');
    }

    @Test
    public void testPriseEnPassant() {
        JeuEchec jeu = new JeuEchec(new Plateau(8, 8));
        jouer(jeu, "e2e4", "a7a6", "e4e5", "d7d5", "e5d6");
        assertNull("Le pion pris en passant doit disparaître", lire("d5").getPiece());
        assertNotNull(lire("d6").getPiece());
    }

    @Test
    public void testPriseEnPassantTropTard() {
        JeuEchec jeu = new JeuEchec(new Plateau(8, 8));
        jouer(jeu, "e2e4", "a7a6", "e4e5", "d7d5", "h2h3", "h7h6");
        assertFalse("Possible seulement juste après l'avance du pion", tenter(jeu, "e5d6"));
    }

    @Test
    public void testPetitRoque() {
        JeuEchec jeu = new JeuEchec(new Plateau(8, 8));
        jouer(jeu, "e2e4", "a7a6", "g1f3", "b7b6", "f1c4", "c7c6", "e1g1");
        assertTrue(lire("f1").getPiece() instanceof modele.jeu.Pieces.PiecesEchec.Tour);
    }

    @Test
    public void testRoqueInterditEnEchec() {
        JeuEchec jeu = new JeuEchec(new Plateau(8, 8));
        jouer(jeu, "e2e4", "e7e5", "g1f3", "a7a6", "f1c4", "b7b6", "d2d3", "f8b4");
        assertTrue(jeu.estEnEchec(jeu.getJoueurBlanc()));
        assertFalse("On ne roque pas pour sortir d'un échec", tenter(jeu, "e1g1"));
    }

    @Test
    public void testEvenementEchecEtMat() {
        JeuEchec jeu = new JeuEchec(new Plateau(8, 8));
        final Joueur[] annonce = new Joueur[1];
        jeu.setEventListener(new JeuEventListener() {
            @Override public void onCoupJoue(Joueur joueur, Case c) { }
            @Override public void onCoupInvalide(String message) { }
            @Override public void onPartieTerminee(Joueur gagnant) { annonce[0] = gagnant; }
            @Override public void onMatchNul() { }
        });
        jouer(jeu, "f2f3", "e7e5", "g2g4", "d8h4");
        assertEquals("La victoire doit être annoncée", jeu.getJoueurNoir(), annonce[0]);
    }
}
