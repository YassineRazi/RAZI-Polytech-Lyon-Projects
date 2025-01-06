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

/* entreprise/liste.html.twig */
class __TwigTemplate_133205c4fae141b6d137a5a3283f55aff1bece8446055c238822f592db44f2e3 extends Template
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
    <title>Liste des Entreprises</title>
    <link rel=\"stylesheet\" href=\"/geststages/css/style.css\">
</head>
<body>
    <div class=\"sidebar\">
        <ul>
            <li><a href=\"/geststages/accueil.php\">Accueil</a></li>
            <li><a href=\"/geststages/entreprise/liste.php\">Entreprise</a></li>
            <li><a href=\"/geststages/stagiaire/liste.php\">Stagiaire</a></li>
            <li><a href=\"/geststages/stagiaire/ajouter.php\">Inscription</a></li>
            <li><a href=\"/geststages/aide.php\">Aide</a></li>
        </ul>
    </div>
    <div class=\"main-content\">
        <h1>Liste des Entreprises</h1>

        <!-- Messages de succès ou d'erreur -->
        ";
        // line 23
        if (($context["message"] ?? null)) {
            // line 24
            yield "            <div class=\"alert alert-success\">
                ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["message"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 28
        yield "
        ";
        // line 29
        if (($context["error"] ?? null)) {
            // line 30
            yield "            <div class=\"alert alert-danger\">
                ";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["error"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 34
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "entreprise/liste.html.twig";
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
        return array (  87 => 34,  81 => 31,  78 => 30,  76 => 29,  73 => 28,  67 => 25,  64 => 24,  62 => 23,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "entreprise/liste.html.twig", "/Applications/XAMPP/xamppfiles/htdocs/geststages/templates/entreprise/liste.html.twig");
    }
}
