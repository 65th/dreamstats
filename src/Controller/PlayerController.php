<?php

namespace Dreamstats\Controller;

use Dreamstats\Model\Countries;
use Dreamstats\Model\Player;
use Dreamstats\Model\Race;
use Dreamstats\Model\Statistics;
use Dreamstats\Service\SoloMatchService;
use Dreamstats\Service\PlayerService;
use Dreamstats\Service\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class PlayerController extends DefaultController
{
    /**
     * @var PlayerService
     */
    private $playerService;
    /**
     * @var SoloMatchService
     */
    private $matchService;


    public function __construct(Twig $view, UserService $userService, PlayerService $playerService, SoloMatchService $matchService)
    {
        parent::__construct($view, $userService);
        $this->playerService = $playerService;
        $this->matchService = $matchService;
    }

    public function show(Request $request, Response $response): Response
    {
        $id = $request->getAttribute('id');
        $player = $this->playerService->findById($id);
        $matches = $this->matchService->findByPlayer($player);
        $statistics = new Statistics($matches);
        $player->statistics = $statistics->get();
        $dreamsPlayers = $this->playerService->findAll(true);

        $this->options += ["player" => $player, "matches" => $matches, "dreamsPlayers" => $dreamsPlayers];

        return $this->render($response, 'player.twig');
    }

    public function showRegisterForm(Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $this->options += ['countries' => Countries::all()];
        return $this->render($response, 'playerRegister.twig');
    }

    public function showEditForm(Request $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $id = $request->getAttribute('id');
        $player = $this->playerService->findById($id);
        $this->options += ['player' => $player, 'countries' => Countries::all()];

        return $this->render($response, 'playerRegister.twig');
    }

    public function register(Request $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $data = $request->getParsedBody();
        $player = new Player();
        $player->nickname = $data['nickname'];
        $player->race = Race::from($data['race']);
        $player->country = $data['country'];
        $player->isFromDreams = !empty($data['isFromDreams']);

        if (empty($data['id'])) {
            $this->playerService->insert($player);
        } else {
            $player->id = $data['id'];
            $this->playerService->update($player);
        }

        $this->options += ["player" => $player, "countries" => Countries::all()];

        return $response->withHeader('Location', "/player/$player->id/edit")->withStatus(302);
    }

    public function compare(Request $request, Response $response): Response
    {
        $player = $this->playerService->findById($request->getAttribute("playerId"));
        $enemy = $this->playerService->findById($request->getAttribute("enemyId"));
        $matches = $this->matchService->findByPlayers($player, $enemy);
        $statistics = new Statistics($matches);

        $this->options += ["player" => $player, "enemy" => $enemy, "matches" => $matches, "statistics" => $statistics->get()];

        return $this->render($response, "playerCompare.twig");
    }
}