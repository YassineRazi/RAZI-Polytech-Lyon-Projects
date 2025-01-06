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

/* stagiaire/ajouter2.html.twig */
class __TwigTemplate_94039a0ea1c0f0a2765e326ca1f6bb191860d79352e0c47e0634a1bee5cac4f9 extends Template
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
    <!-- Lien vers le style personnalisé -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 800px;
            margin-top: 30px;
        }
        .form-container {
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-container legend {
            font-weight: bold;
            font-size: 1.2rem;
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

    <div class=\"container\">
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
                        <label for=\"username\" class=\"form-label\">Nom d'utilisateur (8 caractères) *</label>
                        <input type=\"text\" id=\"username\" name=\"username\" class=\"form-control\" maxlength=\"8\" required>
                    </div>

                    <div class=\"mb-3\">
                        <label for=\"password\" class=\"form-label\">Mot de passe (entre 8 et 30 caractères) *</label>
                        <input type=\"password\" id=\"password\" name=\"password\" class=\"form-control\" minlength=\"8\" maxlength=\"30\" required>
                    </div>

                    <div class=\"mb-3\">
                        <label for=\"date-obtention\" class=\"form-label\">Date d'obtention du BTS (AAAA-MM-JJ) *</label>
                        <input type=\"date\" id=\"date-obtention\" name=\"date_obtention\" class=\"form-control\" required>
                    </div>

                    <div class=\"mb-3\">
                        <label for=\"classe\" class=\"form-label\">Classe *</label>
                        <select id=\"classe\" name=\"classe\" class=\"form-select\" required>
                            <option value=\"1\">SIO1-SLAM</option>
                            <option value=\"2\">SIO2-SLAM</option>
                            <option value=\"3\">AM1</option>
                            <option value=\"4\">AM2</option>
                        </select>
                    </div>

                    <div class=\"mb-3\">
    <label for=\"professeur\" class=\"form-label\">Professeur *</label>
    <select id=\"professeur\" name=\"num_prof\" class=\"form-select\" required>
        <option value=\"\">-- Sélectionnez un professeur --</option>
        ";
        // line 87
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["professeurs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["professeur"]) {
            // line 88
            yield "            <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["professeur"], "num_prof", [], "any", false, false, false, 88), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["professeur"], "nom_prof", [], "any", false, false, false, 88), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["professeur"], "prenom_prof", [], "any", false, false, false, 88), "html", null, true);
            yield "</option>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['professeur'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 90
        yield "    </select>
</div>


                    <div class=\"mb-3\">
                        <label for=\"entreprise\" class=\"form-label\">Entreprise *</label>
                        <select id=\"entreprise\" name=\"num_entreprise\" class=\"form-select\" required>
                            <option value=\"\">-- Sélectionnez une entreprise --</option>
                            ";
        // line 98
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["entreprises"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["entreprise"]) {
            // line 99
            yield "                                <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "num_entreprise", [], "any", false, false, false, 99), "html", null, true);
            yield "\"
                                        ";
            // line 100
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "num_entreprise", [], "any", false, false, false, 100) == ($context["num_entreprise"] ?? null))) {
                yield " selected ";
            }
            yield ">
                                    ";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "raison_sociale", [], "any", false, false, false, 101), "html", null, true);
            yield "
                                </option>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['entreprise'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 104
        yield "                        </select>
                    </div>
                </fieldset>

                <p class=\"text-muted\">Les champs comportant le symbole * sont obligatoires.</p>
                <button type=\"submit\" class=\"btn btn-custom w-100\">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- Lien vers Bootstrap JS -->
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
        return "stagiaire/ajouter2.html.twig";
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
        return array (  177 => 104,  168 => 101,  162 => 100,  157 => 99,  153 => 98,  143 => 90,  130 => 88,  126 => 87,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "stagiaire/ajouter2.html.twig", "/Applications/XAMPP/xamppfiles/htdocs/geststages/templates/stagiaire/ajouter2.html.twig");
    }
}
