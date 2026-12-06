<?php

namespace Dreamstats\Controller;

use Dreamstats\Model\Event;
use Dreamstats\Service\ATMatchService;
use Dreamstats\Service\EventService;
use Dreamstats\Service\SoloMatchService;
use Dreamstats\Service\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class EventController extends DefaultController
{

    /**
     * @var EventService
     */
    private $eventService;
    private SoloMatchService $matchService;
    private ATMatchService $atMatchService;

    public function __construct(Twig $view, UserService $userService, EventService $eventService, SoloMatchService $matchService, ATMatchService $atMatchService)
    {
        parent::__construct($view, $userService);
        $this->eventService = $eventService;
        $this->matchService = $matchService;
        $this->atMatchService = $atMatchService;
    }

    public function show(Request $request, Response $response): Response
    {
        $id = (int)$request->getAttribute('id');
        $event = $this->eventService->findById($id);
        if (!$event) {
            $response->getBody()->write('Not found');
            return $response->withStatus(404);
        }
        $this->options += [
            'event' => $event,
            'matches' => $this->matchService->findByEventId($id),
            'atMatches' => $this->atMatchService->findByEventId($id)
        ];
        return $this->render($response, 'event.twig');
    }

    public function showAll(Response $response): Response
    {
        $this->options['events'] = $this->eventService->findAll();
        return $this->render($response, 'events.twig');
    }

    public function deleteEvent(Request $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $id = (int)$request->getAttribute('id');
        $this->matchService->deleteByEventId($id);
        $this->atMatchService->deleteByEventId($id);
        $this->eventService->delete($id);
        return $response->withStatus(202);
    }

    public function showRegisterPage(Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        return $this->render($response, 'eventRegister.twig');
    }

    public function register(Request $request, Response $response): Response
    {
        $forbidden = $this->forbidIfNotAdmin($response);
        if ($forbidden) return $forbidden;

        $data = $request->getParsedBody();
        $event = new Event();
        $event->name = $data['name'];
        $event->date = $data['date'];

        $this->eventService->insert($event);

        $this->options['event'] = $event;
        return $this->render($response, 'eventRegister.twig');
    }

}