<?php

namespace Dreamstats\Controller;

use Dreamstats\Model\Statistics;
use Dreamstats\Service\SoloMatchService;
use Dreamstats\Service\PlayerService;
use Dreamstats\Service\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Views\Twig;

class IndexController extends DefaultController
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


    public function index(Response $response): Response
    {
        $players = $this->playerService->findAll(true);
        foreach ($players as $player) {
            $matches = $this->matchService->findByPlayer($player);
            $stats = new Statistics($matches);
            $player->statistics = $stats->get();
        }

        $this->options['players'] = $players;

        return $this->render($response, 'index.twig');
    }
}
