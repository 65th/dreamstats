<?php

namespace Dreamstats\Model;

class User
{
    public function __construct(
        public ?string $username,
        public bool $admin,
        public bool $authorized
    ) {
    }
}