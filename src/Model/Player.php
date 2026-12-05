<?php

namespace Dreamstats\Model;
class Player
{
    public ?int $id = null;
    public string $nickname;
    public string $race;
    public string $country;
    public bool $isFromDreams;
    /**
     * @var mixed[]
     */
    public array $statistics = [];
}