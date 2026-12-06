<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\Event;
use Dreamstats\Model\Player;
use Dreamstats\Model\Score;
use Dreamstats\Model\SoloMatch;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class SoloMatchTest extends TestCase
{
    #[Test]
    public function toString_formatsMatchDetails(): void
    {
        $player = new Player();
        $player->nickname = 'Alice';
        $enemy = new Player();
        $enemy->nickname = 'Bob';
        $event = new Event();
        $event->name = 'Cup';
        $event->date = '2026-02-03';

        $match = new SoloMatch();
        $match->player = $player;
        $match->enemy = $enemy;
        $match->score = new Score(3, 1);
        $match->event = $event;

        $this->assertSame('Alice 3:1 Bob @ Cup (2026-02-03)', (string)$match);
    }
}
