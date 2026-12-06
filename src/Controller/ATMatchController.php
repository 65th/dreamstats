<?php


namespace Dreamstats\Controller;


use Dreamstats\Model\ATGame;
use Dreamstats\Model\ATMatch;
use Dreamstats\Model\Race;
use Dreamstats\Service\ATMatchService;
use Dreamstats\Service\EventService;
use Dreamstats\Service\PlayerService;
use Dreamstats\Service\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Views\Twig;

class ATMatchController extends DefaultController
{
    private ATMatchService $atMatchService;
    private PlayerService $playerService;
    private EventService $eventService;

    public function __construct(Twig $view, UserService $userService, ATMatchService $atMatchService, PlayerService $playerService, EventService $eventService)
    {
        parent::__construct($view, $userService);
        $this->atMatchService = $atMatchService;
        $this->playerService = $playerService;
        $this->eventService = $eventService;
    }

    public function showPlayerATMatches(ResponseInterface $response, int $id): ResponseInterface
    {
        if (!$id) {
            return $response->withStatus(401);
        }
        $player = $this->playerService->findById($id);
        if (!$player) {
            return $response->withStatus(404);
        }
        $atMatches = $this->atMatchService->findByPlayer($id);
        $allies = [];
        foreach ($atMatches as $atMatch) {
            $atMatch->setMainPlayer($player->id);
            $allies[] = $atMatch->player2;
        }
        $allies = array_unique($allies, SORT_REGULAR);
        $this->options += ['player' => $player, 'atMatches' => $atMatches, 'allies' => $allies];

        return $this->render($response, 'playerAtMatches.twig');
    }

    public function showPairAtMatches(ResponseInterface $response, string $name, string $ally): ResponseInterface {
        $player = $this->playerService->findByName($name);
        $allyPlayer = $this->playerService->findByName($ally);
        if (!$player || !$allyPlayer) {
            return $response->withStatus(404);
        }
        $atMatches = $this->atMatchService->findByPair($player->id, $allyPlayer->id);
        foreach ($atMatches as $atMatch) {
            $atMatch->setMainPlayer($player->id);
        }
        $this->options += ['player' => $player, 'ally' => $allyPlayer, 'atMatches' => $atMatches];

        return $this->render($response, 'atPairMatches.twig');
    }

    public function showAllAt(ResponseInterface $response): ResponseInterface
    {
        $this->options += ['atMatches' => $this->atMatchService->findAll()];
        return $this->render($response, 'atMainPage.twig');
    }

    public function showAtMatchForm(ResponseInterface $response, ?int $id = null): ResponseInterface
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        if ($id) {
            $atMatch = $this->atMatchService->findById($id);
            if (!$atMatch) {
                return $response->withStatus(404);
            }
            $this->options['atMatch'] = $atMatch;
        }

        $this->options += [
            'events' => $this->eventService->findAll(),
            'players' => $this->playerService->findAll()
        ];
        return $this->render($response, 'atMatchNewForm.twig');
    }

    public function updateAtMatch(ServerRequestInterface $request, Response $response): Response {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $form = $request->getParsedBody();
        $atMatch = $this->atMatchService->findById($form['id']);
        if (!$atMatch) {
            return $response->withStatus(404);
        }
        if ($form['eventId'] != $atMatch->event->id) {
            $atMatch->event = $this->eventService->findById($form['eventId']);
        }
        if ($form['player1Id'] != $atMatch->player1->id) {
            $atMatch->player1 = $this->playerService->findById($form['player1Id']);
        }
        if ($form['player2Id'] != $atMatch->player2->id) {
            $atMatch->player2 = $this->playerService->findById($form['player2Id']);
        }
        if ($form['opponent1Id'] != $atMatch->opponent1->id) {
            $atMatch->opponent1 = $this->playerService->findById($form['opponent1Id']);
        }
        if ($form['opponent2Id'] != $atMatch->opponent2->id) {
            $atMatch->opponent2 = $this->playerService->findById($form['opponent2Id']);
        }
        $this->atMatchService->update($atMatch);

        return $this->jsonResponse($response, $atMatch, 201);
    }

    public function registerNewATMatch(ServerRequestInterface $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $form = $request->getParsedBody();
        $atMatch = new ATMatch(
            0,
            $this->eventService->findById($form['eventId']),
            $this->playerService->findById($form['player1Id']),
            $this->playerService->findById($form['player2Id']),
            $this->playerService->findById($form['opponent1Id']),
            $this->playerService->findById($form['opponent2Id'])
        );
        foreach ($form['games'] as $game) {
            $atMatch->games[] = new ATGame(
                0,
                Race::from($game['player1Race']),
                Race::from($game['player2Race']),
                Race::from($game['opponent1Race']),
                Race::from($game['opponent2Race']),
                trim($game['map']) ?: '?',
                $game['win'] === 'true'
            );
        }
        $this->atMatchService->insert($atMatch);
        return $this->jsonResponse($response, $atMatch, 201);
    }

    public function deleteAtMatch(ResponseInterface $response, int $id): ResponseInterface
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        if (!$id) {
            return $response->withStatus(401);
        }
        $this->atMatchService->delete($id);
        return $response->withStatus(202);
    }
}