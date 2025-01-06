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

/* entreprise/description.html.twig */
class __TwigTemplate_ebefe2d3538711880992405e9747c5292db9bd00798bf161f2118bda204ea5b0 extends Template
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
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Détails Entreprise - <?= \$entreprise['raison_sociale'] ?></title>
    <link rel=\"stylesheet\" href=\"../css/style.css\">
</head>
<body>
    <?php include '../sidebar.php'; ?>
    <div class=\"main-content\">
        <h1><?= \$entreprise['raison_sociale'] ?></h1>
        <div class=\"details\">
            <p><strong>Contact :</strong> <?= \$entreprise['nom_contact'] ?></p>
            <p><strong>Responsable :</strong> <?= \$entreprise['nom_resp'] ?></p>
            <p><strong>Adresse :</strong> <?= \$entreprise['rue_entreprise'] ?>, <?= \$entreprise['ville_entreprise'] ?> (<?= \$entreprise['cp_entreprise'] ?>)</p>
            <p><strong>Email :</strong> <?= \$entreprise['email'] ?></p>
            <p><strong>Niveau :</strong> <?= \$entreprise['niveau'] ?></p>
            <p><strong>Observation :</strong> <?= \$entreprise['observation'] ?></p>
        </div>
    </div>
</body>
</html>";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "entreprise/description.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array ();
    }

    public function getSourceContext()
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Détails Entreprise - <?= \$entreprise['raison_sociale'] ?></title>
    <link rel=\"stylesheet\" href=\"../css/style.css\">
</head>
<body>
    <?php include '../sidebar.php'; ?>
    <div class=\"main-content\">
        <h1><?= \$entreprise['raison_sociale'] ?></h1>
        <div class=\"details\">
            <p><strong>Contact :</strong> <?= \$entreprise['nom_contact'] ?></p>
            <p><strong>Responsable :</strong> <?= \$entreprise['nom_resp'] ?></p>
            <p><strong>Adresse :</strong> <?= \$entreprise['rue_entreprise'] ?>, <?= \$entreprise['ville_entreprise'] ?> (<?= \$entreprise['cp_entreprise'] ?>)</p>
            <p><strong>Email :</strong> <?= \$entreprise['email'] ?></p>
            <p><strong>Niveau :</strong> <?= \$entreprise['niveau'] ?></p>
            <p><strong>Observation :</strong> <?= \$entreprise['observation'] ?></p>
        </div>
    </div>
</body>
</html>", "entreprise/description.html.twig", "/Applications/XAMPP/xamppfiles/htdocs/geststages/templates/entreprise/description.html.twig");
    }
}
