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

/* entreprise/creer.html.twig */
class __TwigTemplate_e6c739fc3ca955a063f3663417c8a3d54998a39d725f5ed7ce926f71689d6d85 extends Template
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
    <title>Créer une Entreprise</title>
    <!-- Inclusion de Bootstrap -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link rel=\"stylesheet\" href=\"/geststages/css/style.css\">
</head>
<body>
    ";
        // line 12
        yield from         $this->loadTemplate("sidebar.html.twig", "entreprise/creer.html.twig", 12)->unwrap()->yield($context);
        // line 13
        yield "    <div class=\"container-fluid d-flex flex-column align-items-center min-vh-100 py-5\">
        <!-- En-tête avec Bootstrap -->
        <div class=\"w-100 bg-primary text-white py-3 text-center rounded shadow mb-4\">
            <h1>Créer une Entreprise</h1>
        </div>

        <!-- Formulaire centré -->
        <div class=\"col-lg-8 bg-light p-5 rounded shadow\">
            <form action=\"/geststages/entreprise/traitement_creation.php\" method=\"POST\">
                
                <!-- Informations -->
                <fieldset class=\"mb-4\">
                    <legend class=\"text-primary\">Informations</legend>
                    <div class=\"row g-3\">
                        <div class=\"col-lg-4\">
                            <label for=\"nom-entreprise\" class=\"form-label\">Nom de l'entreprise :</label>
                            <input type=\"text\" class=\"form-control\" id=\"nom-entreprise\" name=\"nom_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"nom-contact\" class=\"form-label\">Nom du contact :</label>
                            <input type=\"text\" class=\"form-control\" id=\"nom-contact\" name=\"nom_contact\">
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"nom-responsable\" class=\"form-label\">Nom du responsable :</label>
                            <input type=\"text\" class=\"form-control\" id=\"nom-responsable\" name=\"nom_responsable\">
                        </div>
                    </div>
                </fieldset>
                
                <!-- Contact -->
                <fieldset class=\"mb-4\">
                    <legend class=\"text-primary\">Contact</legend>
                    <div class=\"row g-3\">
                        <div class=\"col-lg-4\">
                            <label for=\"rue\" class=\"form-label\">Rue :</label>
                            <input type=\"text\" class=\"form-control\" id=\"rue\" name=\"rue_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"code-postal\" class=\"form-label\">Code Postal :</label>
                            <input type=\"text\" class=\"form-control\" id=\"code-postal\" name=\"cp_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"ville\" class=\"form-label\">Ville :</label>
                            <input type=\"text\" class=\"form-control\" id=\"ville\" name=\"ville_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"telephone\" class=\"form-label\">Téléphone :</label>
                            <input type=\"tel\" class=\"form-control\" id=\"telephone\" name=\"tel_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"fax\" class=\"form-label\">Fax :</label>
                            <input type=\"tel\" class=\"form-control\" id=\"fax\" name=\"fax_entreprise\">
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"email\" class=\"form-label\">Email :</label>
                            <input type=\"email\" class=\"form-control\" id=\"email\" name=\"email\">
                        </div>
                    </div>
                </fieldset>

                <!-- Autres Informations -->
                <fieldset class=\"mb-4\">
                    <legend class=\"text-primary\">Autres Informations</legend>
                    <div class=\"row g-3\">
                        <div class=\"col-lg-6\">
                            <label for=\"observation\" class=\"form-label\">Observation :</label>
                            <textarea class=\"form-control\" id=\"observation\" name=\"observation\" rows=\"3\"></textarea>
                        </div>
                        <div class=\"col-lg-6\">
                            <label for=\"url-site\" class=\"form-label\">URL du site :</label>
                            <input type=\"url\" class=\"form-control\" id=\"url-site\" name=\"site_entreprise\">
                        </div>
                        <div class=\"col-lg-6\">
                            <label for=\"niveau\" class=\"form-label\">Niveau :</label>
                            <select class=\"form-select\" id=\"niveau\" name=\"niveau\">
                                <option>BAC+1</option>
                                <option>BAC+2</option>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <!-- Bouton -->
                <div class=\"text-center\">
                    <button type=\"submit\" class=\"btn btn-primary btn-lg\">Créer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script de validation Bootstrap -->
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>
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
        return "entreprise/creer.html.twig";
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
        return array (  53 => 13,  51 => 12,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Créer une Entreprise</title>
    <!-- Inclusion de Bootstrap -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link rel=\"stylesheet\" href=\"/geststages/css/style.css\">
</head>
<body>
    {% include 'sidebar.html.twig' %}
    <div class=\"container-fluid d-flex flex-column align-items-center min-vh-100 py-5\">
        <!-- En-tête avec Bootstrap -->
        <div class=\"w-100 bg-primary text-white py-3 text-center rounded shadow mb-4\">
            <h1>Créer une Entreprise</h1>
        </div>

        <!-- Formulaire centré -->
        <div class=\"col-lg-8 bg-light p-5 rounded shadow\">
            <form action=\"/geststages/entreprise/traitement_creation.php\" method=\"POST\">
                
                <!-- Informations -->
                <fieldset class=\"mb-4\">
                    <legend class=\"text-primary\">Informations</legend>
                    <div class=\"row g-3\">
                        <div class=\"col-lg-4\">
                            <label for=\"nom-entreprise\" class=\"form-label\">Nom de l'entreprise :</label>
                            <input type=\"text\" class=\"form-control\" id=\"nom-entreprise\" name=\"nom_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"nom-contact\" class=\"form-label\">Nom du contact :</label>
                            <input type=\"text\" class=\"form-control\" id=\"nom-contact\" name=\"nom_contact\">
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"nom-responsable\" class=\"form-label\">Nom du responsable :</label>
                            <input type=\"text\" class=\"form-control\" id=\"nom-responsable\" name=\"nom_responsable\">
                        </div>
                    </div>
                </fieldset>
                
                <!-- Contact -->
                <fieldset class=\"mb-4\">
                    <legend class=\"text-primary\">Contact</legend>
                    <div class=\"row g-3\">
                        <div class=\"col-lg-4\">
                            <label for=\"rue\" class=\"form-label\">Rue :</label>
                            <input type=\"text\" class=\"form-control\" id=\"rue\" name=\"rue_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"code-postal\" class=\"form-label\">Code Postal :</label>
                            <input type=\"text\" class=\"form-control\" id=\"code-postal\" name=\"cp_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"ville\" class=\"form-label\">Ville :</label>
                            <input type=\"text\" class=\"form-control\" id=\"ville\" name=\"ville_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"telephone\" class=\"form-label\">Téléphone :</label>
                            <input type=\"tel\" class=\"form-control\" id=\"telephone\" name=\"tel_entreprise\" required>
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"fax\" class=\"form-label\">Fax :</label>
                            <input type=\"tel\" class=\"form-control\" id=\"fax\" name=\"fax_entreprise\">
                        </div>
                        <div class=\"col-lg-4\">
                            <label for=\"email\" class=\"form-label\">Email :</label>
                            <input type=\"email\" class=\"form-control\" id=\"email\" name=\"email\">
                        </div>
                    </div>
                </fieldset>

                <!-- Autres Informations -->
                <fieldset class=\"mb-4\">
                    <legend class=\"text-primary\">Autres Informations</legend>
                    <div class=\"row g-3\">
                        <div class=\"col-lg-6\">
                            <label for=\"observation\" class=\"form-label\">Observation :</label>
                            <textarea class=\"form-control\" id=\"observation\" name=\"observation\" rows=\"3\"></textarea>
                        </div>
                        <div class=\"col-lg-6\">
                            <label for=\"url-site\" class=\"form-label\">URL du site :</label>
                            <input type=\"url\" class=\"form-control\" id=\"url-site\" name=\"site_entreprise\">
                        </div>
                        <div class=\"col-lg-6\">
                            <label for=\"niveau\" class=\"form-label\">Niveau :</label>
                            <select class=\"form-select\" id=\"niveau\" name=\"niveau\">
                                <option>BAC+1</option>
                                <option>BAC+2</option>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <!-- Bouton -->
                <div class=\"text-center\">
                    <button type=\"submit\" class=\"btn btn-primary btn-lg\">Créer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script de validation Bootstrap -->
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>
</body>
</html>
", "entreprise/creer.html.twig", "/Applications/XAMPP/xamppfiles/htdocs/geststages/templates/entreprise/creer.html.twig");
    }
}
