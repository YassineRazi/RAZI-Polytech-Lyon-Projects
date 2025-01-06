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

/* stagiaire/ajouter.html.twig */
class __TwigTemplate_fcd43501633a0b5b12576506fe440a36 extends Template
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
    <link rel=\"stylesheet\" href=\"/geststages/css/style.css\">
</head>
<body>
    <div class=\"sidebar\">
        ";
        // line 11
        yield from         $this->loadTemplate("sidebar.html.twig", "stagiaire/ajouter.html.twig", 11)->unwrap()->yield($context);
        // line 12
        yield "    </div>
    <div class=\"main-content\">
        <h1>Ajouter un Étudiant</h1>
        <form action=\"/geststages/stagiaire/traitement_ajouter.php\" method=\"POST\">
            <fieldset>
                <legend>Informations concernant l'étudiant</legend>

                <label for=\"nom\">Nom *</label>
                <input type=\"text\" id=\"nom\" name=\"nom\" required>

                <label for=\"prenom\">Prénom *</label>
                <input type=\"text\" id=\"prenom\" name=\"prenom\" required>

                <label for=\"username\">Nom d'utilisateur (8 caractères) *</label>
                <input type=\"text\" id=\"username\" name=\"username\" maxlength=\"8\" required>

                <label for=\"password\">Mot de passe (entre 8 et 30 caractères) *</label>
                <input type=\"password\" id=\"password\" name=\"password\" minlength=\"8\" maxlength=\"30\" required>

                <label for=\"date-obtention\">Date d'obtention du BTS (AAAA-MM-JJ) *</label>
                <input type=\"date\" id=\"date-obtention\" name=\"date_obtention\" required>

                <label for=\"classe\">Classe *</label>
                <select id=\"classe\" name=\"classe\" required>
                    <option value=\"1\">SIO1-SLAM</option>
                    <option value=\"2\">SIO2-SLAM</option>
                    <option value=\"3\">AM1</option>
                    <option value=\"4\">AM2</option>
                </select>

                <label for=\"entreprise\">Entreprise *</label>
                <select id=\"entreprise\" name=\"num_entreprise\" required>
                    <option value=\"\">-- Sélectionnez une entreprise --</option>
                    ";
        // line 45
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["entreprises"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["entreprise"]) {
            // line 46
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "num_entreprise", [], "any", false, false, false, 46), "html", null, true);
            yield "\"
                                ";
            // line 47
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "num_entreprise", [], "any", false, false, false, 47) == ($context["num_entreprise"] ?? null))) {
                yield " selected ";
            }
            yield ">
                            ";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entreprise"], "raison_sociale", [], "any", false, false, false, 48), "html", null, true);
            yield "
                        </option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['entreprise'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 51
        yield "                </select>
            </fieldset>
            <div class=\"alert alert-info\">
                Les champs comportant le symbole * sont obligatoires.
            </div>
            <button type=\"submit\">Ajouter</button>
        </form>
    </div>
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
        return "stagiaire/ajouter.html.twig";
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
        return array (  111 => 51,  102 => 48,  96 => 47,  91 => 46,  87 => 45,  52 => 12,  50 => 11,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "stagiaire/ajouter.html.twig", "C:\\xampp\\htdocs\\geststages\\templates\\stagiaire\\ajouter.html.twig");
    }
}
