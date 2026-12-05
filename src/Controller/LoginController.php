<?php

namespace Dreamstats\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class LoginController extends DefaultController
{
    public function showLoginPage(Response $response): Response
    {
        $message = null;
        if (isset($_SESSION['loginMessage'])) {
            $message = $_SESSION['loginMessage'];
            unset($_SESSION['loginMessage']);
        }

        $this->options['message'] = $message;

        return $this->render($response, 'login.twig');
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $username = $data['username'];
        $password = $data['password'];

        if ($this->userService->verifyCredentials($username, $password)) {
            session_regenerate_id(true);
            unset($_SESSION['password']);
            $_SESSION['username'] = $username;
            $_SESSION['loginMessage'] = "Logged in";
        } else {
            $_SESSION['loginMessage'] = "No such user or password is invalid";
        }

        return $response->withHeader('Location', '/login')->withStatus(302);
    }

    public function logout(Response $response): Response
    {
        session_destroy();
        session_start();
        $_SESSION['loginMessage'] = "Logged out";

        return $response->withHeader('Location', '/login')->withStatus(302);
    }

}