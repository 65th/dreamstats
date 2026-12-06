<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\ATGame;
use Dreamstats\Model\ATMatch;
use Dreamstats\Model\Event;
use Dreamstats\Model\Player;
use Dreamstats\Model\Race;
use Dreamstats\Model\Score;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ATMatchTest extends TestCase
{
    #[Test]
    public function calcScore_countsWinsAndLosses(): void
    {
        $match = $this->createMatch();
        $match->games = [
            $this->createGame(true),
            $this->createGame(false),
            $this->createGame(true),
        ];

        $this->assertEquals(new Score(2, 1), $match->calcScore());
    }

    #[Test]
    public function setMainPlayer_swapsPlayerPairWhenSecondPlayerIsSelected(): void
    {
        $match = $this->createMatch();
        $game = $this->createGame(true);
        $match->games = [$game];

        $match->setMainPlayer(2);

        $this->assertSame(2, $match->player1->id);
        $this->assertSame(1, $match->player2->id);
        $this->assertSame(Race::ORC, $game->p1Race);
        $this->assertSame(Race::HUMAN, $game->p2Race);
    }

    #[Test]
    public function setMainPlayer_reorientsMatchForFirstOpponent(): void
    {
        $match = $this->createMatch();
        $game = $this->createGame(true);
        $match->games = [$game];

        $match->setMainPlayer(3);

        $this->assertSame(3, $match->player1->id);
        $this->assertSame(4, $match->player2->id);
        $this->assertSame(1, $match->opponent1->id);
        $this->assertSame(2, $match->opponent2->id);
        $this->assertFalse($game->win);
        $this->assertSame(Race::UNDEAD, $game->p1Race);
        $this->assertSame(Race::HUMAN, $game->p2Race);
        $this->assertSame(Race::HUMAN, $game->op1Race);
        $this->assertSame(Race::ORC, $game->op2Race);
    }

    #[Test]
    public function setMainPlayer_reorientsMatchForSecondOpponent(): void
    {
        $match = $this->createMatch();
        $game = $this->createGame(true);
        $match->games = [$game];

        $match->setMainPlayer(4);

        $this->assertSame(4, $match->player1->id);
        $this->assertSame(3, $match->player2->id);
        $this->assertSame(1, $match->opponent1->id);
        $this->assertSame(2, $match->opponent2->id);
        $this->assertFalse($game->win);
        $this->assertSame(Race::HUMAN, $game->p1Race);
        $this->assertSame(Race::UNDEAD, $game->p2Race);
    }

    #[Test]
    public function setMainPlayer_unknownPlayerLeavesMatchUnchanged(): void
    {
        $match = $this->createMatch();
        $game = $this->createGame(true);
        $match->games = [$game];

        $match->setMainPlayer(99);

        $this->assertSame(1, $match->player1->id);
        $this->assertSame(2, $match->player2->id);
        $this->assertTrue($game->win);
        $this->assertSame(Race::HUMAN, $game->p1Race);
        $this->assertSame(Race::ORC, $game->p2Race);
    }

    private function createMatch(): ATMatch
    {
        $event = new Event();
        $event->id = 10;
        $event->name = 'Test Event';
        $event->date = '2026-01-01';

        return new ATMatch(
            20,
            $event,
            $this->createPlayer(1, 'Player 1'),
            $this->createPlayer(2, 'Player 2'),
            $this->createPlayer(3, 'Opponent 1'),
            $this->createPlayer(4, 'Opponent 2')
        );
    }

    private function createPlayer(int $id, string $nickname): Player
    {
        $player = new Player();
        $player->id = $id;
        $player->nickname = $nickname;
        $player->race = Race::HUMAN;
        $player->country = 'US';
        $player->isFromDreams = false;

        return $player;
    }

    private function createGame(bool $win): ATGame
    {
        return new ATGame(30, Race::HUMAN, Race::ORC, Race::UNDEAD, Race::HUMAN, 'Test Map', $win);
    }
}
