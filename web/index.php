<?php

use Dreamstats\Controller\ATMatchController;
use Dreamstats\Controller\EventController;
use Dreamstats\Controller\IndexController;
use Dreamstats\Controller\LoginController;
use Dreamstats\Controller\MatchController;
use Dreamstats\Controller\PlayerController;
use Dreamstats\Service\ATMatchService;
use Dreamstats\Service\EventService;
use Dreamstats\Service\MatchService;
use Dreamstats\Service\PlayerService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;

if ($_SERVER['SERVER_NAME'] !== "localhost") {
    header('Strict-Transport-Security:max-age=31536000;');
}
require_once __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();
$dbDriver = strtolower(getenv('DB_DRIVER') ?: 'pgsql');
$pdo = null;
$services = [
    'view' => Twig::create(__DIR__ . '/../view', ['cache' => false])
];
$serviceFactories = [
    'pdo' => function () use ($dbDriver, &$pdo) {
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        if ($dbDriver === 'sqlite') {
            $dbPath = getenv('DB_SQLITE_PATH') ?: __DIR__ . '/../db/dreamstats.dev.db';
            $connection = new PDO('sqlite:' . $dbPath);
            $connection->exec('PRAGMA foreign_keys = ON');
        } elseif ($dbDriver === 'pgsql') {
            $connection = new PDO(sprintf("pgsql:host=%s;port=%d;dbname=%s;user=%s;password=%s",
                getenv('DB_HOST'), getenv('DB_PORT'), getenv('DB_NAME'), getenv('DB_USER'), getenv('DB_PWD')));
        } else {
            throw new RuntimeException(sprintf('Unsupported DB_DRIVER "%s". Use "pgsql" or "sqlite".', $dbDriver));
        }
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $pdo = $connection;
    }
];

$getService = function (string $name) use (&$services, &$serviceFactories) {
    if (!array_key_exists($name, $services)) {
        $services[$name] = $serviceFactories[$name]();
    }

    return $services[$name];
};

$serviceFactories['playerService'] = function () use ($getService) {
    return new PlayerService($getService('pdo'));
};
$serviceFactories['eventService'] = function () use ($getService) {
    return new EventService($getService('pdo'));
};
$serviceFactories['matchService'] = function () use ($getService) {
    return new MatchService($getService('pdo'));
};
$serviceFactories['atMatchService'] = function () use ($getService) {
    return new ATMatchService($getService('pdo'));
};

$controllerServices = [
    IndexController::class => ['view', 'playerService', 'matchService'],
    ATMatchController::class => ['view', 'atMatchService', 'playerService', 'eventService'],
    EventController::class => ['view', 'eventService', 'matchService', 'atMatchService'],
    LoginController::class => ['view'],
    MatchController::class => ['view', 'playerService', 'eventService', 'matchService'],
    PlayerController::class => ['view', 'playerService', 'matchService']
];
$routeAction = function (string $controllerClass, string $method) use ($controllerServices, $getService) {
    return function (ServerRequestInterface $request, ResponseInterface $response, array $args) use ($controllerClass, $method, $controllerServices, $getService) {
        $dependencies = [];
        foreach ($controllerServices[$controllerClass] as $serviceName) {
            $dependencies[$serviceName] = $getService($serviceName);
        }

        $controller = new $controllerClass($dependencies);
        return $controller->$method($request, $response, $args);
    };
};

$app->get("/", $routeAction(IndexController::class, 'index'));

$app->get('/at/new', $routeAction(ATMatchController::class, 'showAtMatchForm'));
$app->post('/at/register', $routeAction(ATMatchController::class, 'registerNewATMatch'));
$app->get('/at/{id}', $routeAction(ATMatchController::class, 'showAtMatchForm'));
$app->put('/at/{id}', $routeAction(ATMatchController::class, 'updateAtMatch'));
$app->get('/at', $routeAction(ATMatchController::class, 'showAllAt'));
$app->delete('/at/{id}', $routeAction(ATMatchController::class, 'deleteAtMatch'));

$app->get("/player/new", $routeAction(PlayerController::class, 'showRegisterForm'));
$app->post("/player/new", $routeAction(PlayerController::class, 'register'));
$app->get("/player/{playerId}/vs/{enemyId}", $routeAction(PlayerController::class, 'compare'));
$app->get("/player/{id}/edit", $routeAction(PlayerController::class, 'showEditForm'));
$app->get("/player/{name}/and/{ally}", $routeAction(ATMatchController::class, 'showPairAtMatches'));
$app->get("/player/{id}/at", $routeAction(ATMatchController::class, 'showPlayerATMatches'));
$app->get("/player/{id}", $routeAction(PlayerController::class, 'show'));

$app->get("/event/new", $routeAction(EventController::class, 'showRegisterPage'));
$app->post("/event/new", $routeAction(EventController::class, 'register'));
$app->get("/event/{id}", $routeAction(EventController::class, 'show'));
$app->delete("/event/{id}", $routeAction(EventController::class, 'deleteEvent'));
$app->get("/events", $routeAction(EventController::class, 'showAll'));

$app->get("/match/new", $routeAction(MatchController::class, 'showRegisterForm'));
$app->post("/api/match", $routeAction(MatchController::class, 'registerApi'));
$app->get("/match/{id}/edit", $routeAction(MatchController::class, 'showEditForm'));

$app->get("/login", $routeAction(LoginController::class, 'showLoginPage'));
$app->post("/login", $routeAction(LoginController::class, 'login'));
$app->post("/logout", $routeAction(LoginController::class, 'logout'));

session_start();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware($_SERVER['SERVER_NAME'] === "localhost", true, true);

$app->run();

function pre_print_r($x)
{
    echo "<pre>";
    print_r($x);
    echo "</pre>";
}