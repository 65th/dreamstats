<?php

namespace Dreamstats\Tests\Service;

use Dreamstats\Model\ATGame;
use Dreamstats\Model\ATMatch;
use Dreamstats\Model\Event;
use Dreamstats\Model\Player;
use Dreamstats\Model\Race;
use Dreamstats\Model\Score;
use Dreamstats\Model\SoloMatch;
use Dreamstats\Service\ATMatchService;
use Dreamstats\Service\EventService;
use Dreamstats\Service\SoloMatchService;
use Dreamstats\Service\PlayerService;
use PDO;
use PHPUnit\Framework\TestCase;

class SqliteServicesTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo->exec('CREATE TABLE player (
            id INTEGER PRIMARY KEY NOT NULL,
            nickname VARCHAR(20) NOT NULL UNIQUE,
            race VARCHAR NOT NULL,
            country VARCHAR(2) NOT NULL,
            is_from_dreams INTEGER NOT NULL DEFAULT 0
        )');
        $this->pdo->exec('CREATE TABLE event (
            id INTEGER PRIMARY KEY NOT NULL,
            name VARCHAR(100) NOT NULL UNIQUE,
            date DATE NOT NULL
        )');
        $this->pdo->exec('CREATE TABLE solo_match (
            id INTEGER PRIMARY KEY NOT NULL,
            player_id INTEGER NOT NULL REFERENCES player (id),
            enemy_id INTEGER NOT NULL REFERENCES player (id),
            player_wins INTEGER NOT NULL,
            enemy_wins INTEGER NOT NULL,
            event_id INTEGER NOT NULL REFERENCES event (id)
        )');
        $this->pdo->exec('CREATE TABLE at_match (
            id INTEGER PRIMARY KEY NOT NULL,
            event_id INTEGER NOT NULL REFERENCES event (id),
            player1_id INTEGER NOT NULL REFERENCES player (id),
            player2_id INTEGER NOT NULL REFERENCES player (id),
            opponent1_id INTEGER NOT NULL REFERENCES player (id),
            opponent2_id INTEGER NOT NULL REFERENCES player (id)
        )');
        $this->pdo->exec('CREATE TABLE at_game (
            id INTEGER PRIMARY KEY NOT NULL,
            player1_race VARCHAR NOT NULL,
            player2_race VARCHAR NOT NULL,
            opponent1_race VARCHAR NOT NULL,
            opponent2_race VARCHAR NOT NULL,
            map VARCHAR NOT NULL,
            win INTEGER NOT NULL,
            at_match_id INTEGER REFERENCES at_match (id)
        )');
    }

    public function testPlayerBooleanBindingsAndGeneratedIdWorkWithSqlite(): void
    {
        $this->pdo->exec("INSERT INTO player (id, nickname, race, country, is_from_dreams) VALUES (40, 'ExistingPlayer', 'h', 'US', 0)");
        $service = new PlayerService($this->pdo);
        $dreamPlayer = $this->createPlayer($service, 'DreamPlayer', true);
        $this->createPlayer($service, 'OtherPlayer', false);

        $this->assertSame(41, (int)$dreamPlayer->id);
        $loadedPlayer = $service->findById($dreamPlayer->id);
        $this->assertTrue($loadedPlayer->isFromDreams);
        $this->assertSame(Race::HUMAN, $loadedPlayer->race);
        $this->assertSame(['DreamPlayer'], array_map(
            fn(Player $player) => $player->nickname,
            $service->findAll(true)
        ));
    }

    public function testMatchIdsAndRepeatedNamedPlaceholdersWorkWithSqlite(): void
    {
        $players = $this->createPlayers(2);
        $event = $this->createEvent();
        $match = new SoloMatch();
        $match->player = $players[0];
        $match->enemy = $players[1];
        $match->event = $event;
        $match->score = new Score(2, 1);

        $service = new SoloMatchService($this->pdo);
        $matchId = $service->insert($match);

        $this->assertSame(1, (int)$matchId);
        $this->assertCount(1, $service->findByPlayer($players[0]));
        $this->assertCount(1, $service->findByPlayers($players[0], $players[1]));
    }

    public function testAtMatchBooleanAndRepeatedNamedPlaceholdersWorkWithSqlite(): void
    {
        $players = $this->createPlayers(4);
        $match = new ATMatch(0, $this->createEvent(), $players[0], $players[1], $players[2], $players[3]);
        $match->games[] = new ATGame(0, Race::HUMAN, Race::ORC, Race::UNDEAD, Race::HUMAN, 'Test Map', true);

        $service = new ATMatchService($this->pdo);
        $service->insert($match);
        $matches = array_values($service->findByPlayer((int)$players[0]->id));

        $this->assertSame(1, $match->id);
        $this->assertCount(1, $matches);
        $this->assertTrue($matches[0]->games[0]->win);
        $this->assertSame(Race::HUMAN, $matches[0]->games[0]->p1Race);
        $this->assertSame(Race::ORC, $matches[0]->games[0]->p2Race);
        $this->assertSame(Race::UNDEAD, $matches[0]->games[0]->op1Race);
        $this->assertSame(Race::HUMAN, $matches[0]->games[0]->op2Race);
    }

    private function createPlayer(PlayerService $service, string $nickname, bool $isFromDreams): Player
    {
        $player = new Player();
        $player->nickname = $nickname;
        $player->race = Race::HUMAN;
        $player->country = 'US';
        $player->isFromDreams = $isFromDreams;
        $service->insert($player);

        return $player;
    }

    private function createPlayers(int $count): array
    {
        $service = new PlayerService($this->pdo);
        $players = [];
        for ($index = 1; $index <= $count; $index++) {
            $players[] = $this->createPlayer($service, 'Player' . $index, false);
        }

        return $players;
    }

    private function createEvent(): Event
    {
        $event = new Event();
        $event->name = 'Test Event';
        $event->date = '2026-01-01';
        (new EventService($this->pdo))->insert($event);
        $statement = $this->pdo->prepare('SELECT id FROM event WHERE name = :name');
        $statement->execute(['name' => $event->name]);
        $event->id = (int)$statement->fetchColumn();

        return $event;
    }
}