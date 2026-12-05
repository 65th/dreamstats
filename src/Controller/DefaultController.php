<?php

namespace Dreamstats\Controller;

use Dreamstats\Service\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Views\Twig;

abstract class DefaultController
{
    /**
     * @var Twig
     */
    protected Twig $view;
    protected $options;
    protected UserService $userService;

    public function __construct(Twig $view, UserService $userService)
    {
        $this->view = $view;
        $this->userService = $userService;
        $this->options = [
            'currentUser' => $this->userService->getCurrentUser()
        ];
    }

    protected function render(Response $response, $template)
    {
        return $this->view->render($response, $template, $this->options);
    }

    protected function jsonResponse(Response $response, $data, int $status = 200)
    {
        $response->getBody()->write(json_encode($data, JSON_THROW_ON_ERROR));
        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }

    protected function forbidIfNotAdmin(Response $response)
    {
        if (!$this->userService->getCurrentUser()->admin) {
            $response->getBody()->write("Forbidden");
            return $response->withStatus(403);
        }

        return null;
    }
}