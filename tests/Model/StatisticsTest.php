<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\Player;
use Dreamstats\Model\Race;
use Dreamstats\Model\Score;
use Dreamstats\Model\SoloMatch;
use Dreamstats\Model\Statistics;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class StatisticsTest extends TestCase
{
    #[Test]
    public function get_aggregatesTotalsMapsAndEnemyRace(): void
    {
        $statistics = new Statistics([
            $this->createMatch(Race::HUMAN, new Score(3, 1)),
            $this->createMatch(Race::HUMAN, new Score(1, 2)),
            $this->createMatch(Race::ORC, new Score(2, 2)),
        ]);

        $result = $statistics->get();

        $this->assertEquals(new Score(1, 1), $result['total']);
        $this->assertEquals(new Score(6, 5), $result['maps']);
        $this->assertEquals(new Score(1, 1), $result['byRace']['h']['total']);
        $this->assertEquals(new Score(4, 3), $result['byRace']['h']['maps']);
        $this->assertEquals(new Score(0, 0), $result['byRace']['o']['total']);
        $this->assertEquals(new Score(2, 2), $result['byRace']['o']['maps']);
        $this->assertEquals(new Score(0, 0), $result['byRace']['u']['total']);
        $this->assertEquals(new Score(0, 0), $result['byRace']['n']['maps']);
    }

    #[Test]
    public function get_emptyMatchesReturnsZeroScores(): void
    {
        $result = (new Statistics([]))->get();

        $this->assertEquals(new Score(0, 0), $result['total']);
        $this->assertEquals(new Score(0, 0), $result['maps']);
        $this->assertEquals(new Score(0, 0), $result['byRace']['h']['total']);
        $this->assertEquals(new Score(0, 0), $result['byRace']['n']['maps']);
    }

    private function createMatch(Race $enemyRace, Score $score): SoloMatch
    {
        $enemy = new Player();
        $enemy->race = $enemyRace;

        $match = new SoloMatch();
        $match->enemy = $enemy;
        $match->score = $score;

        return $match;
    }
}
