<?php

use Dreamstats\Controller\ATMatchController;
use Dreamstats\Controller\EventController;
use Dreamstats\Controller\IndexController;
use Dreamstats\Controller\LoginController;
use Dreamstats\Controller\MatchController;
use Dreamstats\Controller\PlayerController;
use DI\Bridge\Slim\Bridge;
use DI\ContainerBuilder;
use Slim\Views\Twig;

if ($_SERVER['SERVER_NAME'] !== "localhost") {
    header('Strict-Transport-Security:max-age=31536000;');
}
require_once __DIR__ . '/../vendor/autoload.php';

$dbDriver = strtolower(getenv('DB_DRIVER') ?: 'pgsql');
$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions([
    PDO::class => function () use ($dbDriver) {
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

        return $connection;
    },
    Twig::class => function () {
        return Twig::create(__DIR__ . '/../view', ['cache' => false]);
    }
]);
$container = $containerBuilder->build();
$app = Bridge::create($container);

$app->get('/', [IndexController::class, 'index']);

$app->get('/at/new', [ATMatchController::class, 'showAtMatchForm']);
$app->post('/at/register', [ATMatchController::class, 'registerNewATMatch']);
$app->get('/at/{id}', [ATMatchController::class, 'showAtMatchForm']);
$app->put('/at/{id}', [ATMatchController::class, 'updateAtMatch']);
$app->get('/at', [ATMatchController::class, 'showAllAt']);
$app->delete('/at/{id}', [ATMatchController::class, 'deleteAtMatch']);

$app->get('/player/new', [PlayerController::class, 'showRegisterForm']);
$app->post('/player/new', [PlayerController::class, 'register']);
$app->get('/player/{playerId}/vs/{enemyId}', [PlayerController::class, 'compare']);
$app->get('/player/{id}/edit', [PlayerController::class, 'showEditForm']);
$app->get('/player/{name}/and/{ally}', [ATMatchController::class, 'showPairAtMatches']);
$app->get('/player/{id}/at', [ATMatchController::class, 'showPlayerATMatches']);
$app->get('/player/{id}', [PlayerController::class, 'show']);

$app->get('/event/new', [EventController::class, 'showRegisterPage']);
$app->post('/event/new', [EventController::class, 'register']);
$app->get('/event/{id}', [EventController::class, 'show']);
$app->delete('/event/{id}', [EventController::class, 'deleteEvent']);
$app->get('/events', [EventController::class, 'showAll']);

$app->get('/match/new', [MatchController::class, 'showRegisterForm']);
$app->post('/api/match', [MatchController::class, 'registerApi']);
$app->get('/match/{id}/edit', [MatchController::class, 'showEditForm']);

$app->get('/login', [LoginController::class, 'showLoginPage']);
$app->post('/login', [LoginController::class, 'login']);
$app->post('/logout', [LoginController::class, 'logout']);

session_start();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware($_SERVER['SERVER_NAME'] === "localhost", true, true);

$app->run();

function pre_print_r(mixed $x): void
{
    echo "<pre>";
    print_r($x);
    echo "</pre>";
}