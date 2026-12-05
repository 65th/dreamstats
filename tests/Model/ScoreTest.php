<?php

namespace Dreamstats\Tests\Model;

use Dreamstats\Model\Score;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ScoreTest extends TestCase
{
    #[Test]
    #[DataProvider('isZatashenoCases')]
    public function isZatasheno_returnsExpectedResult(int $wins, int $loses, bool $expected): void
    {
        $this->assertSame($expected, (new Score($wins, $loses))->isZatasheno());
    }
    
    public static function isZatashenoCases(): array
    {
        return [
            'wins exceed loses' => [2, 1, true],
            'loses exceed wins' => [1, 2, false],
            'tie' => [1, 1, false],
        ];
    }
}
