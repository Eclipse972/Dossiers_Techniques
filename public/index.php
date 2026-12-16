<?php

# le site est en développement si le dossier qui contient public/
# commence par "dev" (ex : devDossier-technique)
$dossierSite = basename(dirname(__DIR__));
$modeDev     = str_starts_with($dossierSite, 'dev');

# forcer l'affichage des erreurs pour le site de developpement
if ($modeDev) {
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
}

require_once __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use DossiersTechniques\Controleur\AutrePageControleur;
use Slim\Exception\HttpNotFoundException;
use Slim\Views\Twig;

// --- Conteneur de dépendances ---
$conteneur = require __DIR__ . '/../src/config/dependances.php';

// --- Création de l'application Slim ---
AppFactory::setContainer($conteneur);
$app = AppFactory::create();

// --- Enregistrement des routes ---
require __DIR__ . '/../src/config/routes.php';

// --- Gestion des erreurs ---
$pageErreur = new AutrePageControleur($conteneur->get(Twig::class));
$factory    = $app->getResponseFactory();
$errorMiddleware = $app->addErrorMiddleware($modeDev, true, true);

$errorMiddleware->setErrorHandler(
	HttpNotFoundException::class,
	$pageErreur->creerHandlerErreur($factory, 404, "Page introuvable")
);

# toujours en dernier pour capturer toutes les erreurs inconnues
$errorMiddleware->setDefaultErrorHandler(
	$pageErreur->creerHandlerErreur($factory, 500, "Erreur inconnue")
);

// --- Lancement ---
$app->run();
