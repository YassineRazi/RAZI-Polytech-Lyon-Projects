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

/* stagiaire/listetu.html.twig */
class __TwigTemplate_503677c67bd97d466e3b7ecd0f05e3649a68dd29a3e558837911ac80c8cd8167 extends Template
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
    <title>Étudiants Entreprise</title>
    <link rel=\"stylesheet\" href=\"/geststages/css/style.css\">
</head>
<body>
    <div class=\"sidebar\">
        <ul>
            <li><a href=\"/geststages/connexion.php\">Accueil</a></li>
            <li><a href=\"/geststages/entreprise/liste.php\">Entreprise</a></li>
            <li><a href=\"/geststages/stagiaire/liste.php\">Stagiaire</a></li>
            <li><a href=\"/geststages/stagiaire/ajouter.php\">Inscription</a></li>
            <li><a href=\"/geststages/aide.php\">Aide</a></li>
        </ul>
    </div>
    <div class=\"main-content\">
        <h1>Étudiants liés à l'entreprise</h1>
        <ul>
            ";
        // line 22
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["etudiants"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["etudiant"]) {
            // line 23
            yield "                <li>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["etudiant"], "nom_etudiant", [], "any", false, false, false, 23), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["etudiant"], "prenom_etudiant", [], "any", false, false, false, 23), "html", null, true);
            yield "</li>
            ";
            $context['_iterated'] = true;
        }
        if (!$context['_iterated']) {
            // line 25
            yield "                <p>Aucun étudiant n'est lié à cette entreprise.</p>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['etudiant'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 27
        yield "        </ul>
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
        return "stagiaire/listetu.html.twig";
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
        return array (  83 => 27,  76 => 25,  66 => 23,  61 => 22,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "stagiaire/listetu.html.twig", "/Applications/XAMPP/xamppfiles/htdocs/geststages/templates/stagiaire/listetu.html.twig");
    }
}
