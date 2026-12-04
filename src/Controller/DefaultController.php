<?php

namespace Dreamstats\Controller;

use Dreamstats\Model\User;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Views\Twig;

abstract class DefaultController
{
    /**
     * @var Twig
     */
    protected $view;
    protected $options;

    public function __construct($container)
    {
        $this->view = $container['view'];
        $this->options = [
            'currentUser' => User::getCurrentUser()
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
        if (!User::getCurrentUser()->admin) {
            $response->getBody()->write("Forbidden");
            return $response->withStatus(403);
        }

        return null;
    }
}