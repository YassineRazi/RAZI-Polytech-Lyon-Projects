<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* stagiaire/ajouteretu.html.twig */
class __TwigTemplate_23655e63c78fc061b23d090412b49ffcadb65d2bfbb502b898465622f90b9df6 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Ajouter un Étudiant</title>
    <!-- Lien vers Bootstrap CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
        }

        /* Style du sidebar */
        .sidebar {
            flex: 0 0 200px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .sidebar ul li a:hover {
            background-color: #34495e;
        }

        .sidebar ul li img {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }

        /* Style du bouton de déconnexion */
        .logout-button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px;
            font-size: 12px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            outline: none;
        }

        .logout-button:hover {
            background-color: #d32f2f;
        }

        .logout-button img {
            width: 20px;
            height: 20px;
            margin-right: 5px;
        }

        /* Contenu principal */
        .main-content {
            flex: 1;
            padding: 20px;
            background-color: #f8f9fa;
            overflow-y: auto;
            height: 100vh;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            border: none;
        }

        .btn-custom:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class=\"sidebar\">
        <ul>
            <li>
                <a href=\"/geststages/connexion.php\">
                    <img src=\"/geststages/images/home.png\" alt=\"Accueil\">
                    Accueil
                </a>
            </li>
            <li>
                <a href=\"/geststages/entreprise/liste.php\">
                    <img src=\"/geststages/images/entreprise.png\" alt=\"Entreprise\">
                    Entreprise
                </a>
            </li>
            <li>
                <a href=\"/geststages/stagiaire/liste.php\">
                    <img src=\"/geststages/images/stage.png\" alt=\"Stagiaire\">
                    Stagiaire
                </a>
            </li>
            <li>
                <a href=\"/geststages/stagiaire/ajouter.php\">
                    <img src=\"/geststages/images/inscrire.png\" alt=\"Inscription\">
                    Inscription
                </a>
            </li>
            <li>
                <a href=\"/geststages/aide.php\">
                    <img src=\"/geststages/images/aide.png\" alt=\"Aide\">
                    Aide
                </a>
            </li>
        </ul>
        <form method=\"post\" action=\"/geststages/deconnexion.php\">
            <button type=\"submit\" class=\"logout-button\">
                <img src=\"/geststages/images/deconnexion.png\" alt=\"Déconnexion\">
                Déconnexion
            </button>
        </form>
    </div>

    <!-- Contenu principal -->
    <div class=\"main-content\">
        <h1 class=\"text-center mb-4\">Ajouter un Étudiant</h1>
        <div class=\"form-container\">
            <form action=\"/geststages/stagiaire/traitement_ajouter.php\" method=\"POST\">
                <fieldset>
                    <legend>Informations concernant l'étudiant</legend>
                    <div class=\"mb-3\">
                        <label for=\"nom\" class=\"form-label\">Nom *</label>
                        <input type=\"text\" id=\"nom\" name=\"nom\" class=\"form-control\" required>
                    </div>
                    <div class=\"mb-3\">
                        <label for=\"prenom\" class=\"form-label\">Prénom *</label>
                        <input type=\"text\" id=\"prenom\" name=\"prenom\" class=\"form-control\" required>
                    </div>
                    <div class=\"mb-3\">
                        <label for=\"username\" class=\"form-label\">Nom d'utilisateur *</label>
                        <input type=\"text\" id=\"username\" name=\"username\" class=\"form-control\" maxlength=\"8\" required>
                    </div>
                    <div class=\"mb-3\">
                        <label for=\"password\" class=\"form-label\">Mot de passe *</label>
                        <input type=\"password\" id=\"password\" name=\"password\" class=\"form-control\" minlength=\"8\" required>
                    </div>
                    <div class=\"mb-3\">
                        <label for=\"date-obtention\" class=\"form-label\">Date d'obtention *</label>
                        <input type=\"date\" id=\"date-obtention\" name=\"date_obtention\" class=\"form-control\" required>
                    </div>
                    <div class=\"mb-3\">
                        <label for=\"classe\" class=\"form-label\">Classe *</label>
                        <select id=\"classe\" name=\"classe\" class=\"form-select\" required>
                            <option value=\"1\">SIO1-SLAM</option>
                            <option value=\"2\">SIO2-SLAM</option>
                        </select>
                    </div>
                    <div class=\"mb-3\">
                        <label for=\"entreprise\" class=\"form-label\">Entreprise *</label>
                        <select id=\"entreprise\" name=\"num_entreprise\" class=\"form-select\" required>
                            <option value=\"\">-- Sélectionnez une entreprise --</option>
                            ";
        // line 194
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["entreprises"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["entreprise"]) {
            // line 195
            yield "                                <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "num_entreprise", [], "any", false, false, false, 195), "html", null, true);
            yield "\" 
                                        ";
            // line 196
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "num_entreprise", [], "any", false, false, false, 196) == ($context["num_entreprise"] ?? null))) {
                yield "selected";
            }
            yield ">
                                    ";
            // line 197
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "raison_sociale", [], "any", false, false, false, 197), "html", null, true);
            yield "
                                </option>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['entreprise'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 200
        yield "                        </select>
                    </div>
                </fieldset>
                <button type=\"submit\" class=\"btn btn-custom w-100\">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js\"></script>
</body>
</html>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "stagiaire/ajouteretu.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  257 => 200,  248 => 197,  242 => 196,  237 => 195,  233 => 194,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "stagiaire/ajouteretu.html.twig", "/Applications/XAMPP/xamppfiles/htdocs/geststages/templates/stagiaire/ajouteretu.html.twig");
    }
}
