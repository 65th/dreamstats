<?php

namespace Dreamstats\Service;

use Dreamstats\Model\User;

class UserService
{
    private const USERS = [
        'qwe' => [
            'username' => 'qwe',
            'password' => 'woMuOQOGEkIds', // 123, i hope i'll implement normal users db if decide to deploy it somewhere
            'admin' => true
        ]
    ];

    public function getCurrentUser(): User
    {
        $username = $_SESSION['username'] ?? null;
        unset($_SESSION['password']);
        $username = is_string($username) ? $username : null;
        $authorized = $username !== null && isset(self::USERS[$username]);
        $admin = $authorized ? self::USERS[$username]['admin'] : false;

        return new User($username, $admin, $authorized);
    }

    public function verifyCredentials(mixed $username, mixed $password): bool
    {
        return is_string($username)
            && is_string($password)
            && isset(self::USERS[$username])
            && password_verify($password, self::USERS[$username]['password']);
    }
}