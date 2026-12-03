<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\Score;
use PHPUnit\Framework\TestCase;

class ScoreTest extends TestCase
{
    public function testConstructorSetsWinsAndLoses(): void
    {
        $score = new Score(3, 1);

        $this->assertSame(3, $score->wins);
        $this->assertSame(1, $score->loses);
    }

    public function testIsZatashenoReturnsTrueWhenWinsExceedLoses(): void
    {
        $this->assertTrue((new Score(2, 1))->isZatasheno());
    }

    public function testIsZatashenoReturnsFalseWhenLosesExceedWins(): void
    {
        $this->assertFalse((new Score(1, 2))->isZatasheno());
    }

    public function testIsZatashenoReturnsFalseForTie(): void
    {
        $this->assertFalse((new Score(1, 1))->isZatasheno());
    }
}
