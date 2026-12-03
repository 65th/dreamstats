<?php

namespace Dreamstats\Model;

class Score
{
    public function __construct(
        public int $wins,
        public int $loses
    ) {
    }

    public function isZatasheno(): bool
    {
        return $this->wins > $this->loses;
    }
}