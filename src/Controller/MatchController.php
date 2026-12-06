<?php

namespace Dreamstats\Controller;

use Dreamstats\Model\Score;
use Dreamstats\Model\SoloMatch;
use Dreamstats\Service\EventService;
use Dreamstats\Service\SoloMatchService;
use Dreamstats\Service\PlayerService;
use Dreamstats\Service\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class MatchController extends DefaultController
{
    /**
     * @var PlayerService
     */
    private $playerService;
    /**
     * @var EventService
     */
    private $eventService;
    /**
     * @var SoloMatchService
     */
    private $matchService;

    public function __construct(Twig $view, UserService $userService, PlayerService $playerService, EventService $eventService, SoloMatchService $matchService)
    {
        parent::__construct($view, $userService);
        $this->playerService = $playerService;
        $this->eventService = $eventService;
        $this->matchService = $matchService;
    }

    public function showRegisterForm(Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $players = $this->playerService->findAll();
        $events = $this->eventService->findAll();

        $this->options += [
            'players' => $players,
            'events' => $events
        ];

        return $this->render($response, 'matchNew.twig');
    }

    public function showEditForm(Request $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $matchId = $request->getAttribute('id');
        $matchx = $this->matchService->findById($matchId);

        $players = $this->playerService->findAll();
        $events = $this->eventService->findAll();

        $this->options += [
            'match' => $matchx,
            'players' => $players,
            'events' => $events
        ];

        return $this->render($response, 'matchNew.twig');
    }

    public function registerApi(Request $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $data = $request->getParsedBody();
        $matchx = new SoloMatch();
        $matchx->id = !empty($data['id']) ? $data['id'] : null;
        $matchx->player = $this->playerService->findById($data['player']);
        $matchx->enemy = $this->playerService->findById($data['enemy']);
        $matchx->event = $this->eventService->findById($data['event']);
        $matchx->score = new Score($data['wins'], $data['loses']);

        if ($matchx->id) {
            $this->matchService->update($matchx);
        } else {
            $matchx->id = $this->matchService->insert($matchx);
        }

        return $this->jsonResponse($response, ["match" => $matchx]);
    }

}