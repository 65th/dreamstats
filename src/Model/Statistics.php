<?php

namespace Dreamstats\Model;
class Statistics
{

    /**
     * @var TheMatch[]
     */
    private $matches;

    /**
     * Statistics constructor.
     * @param TheMatch[] $matches
     */
    public function __construct($matches)
    {
        $this->matches = $matches;
    }

    /**
     * @return array{byRace: array<string, array{total: Score, maps: Score}>, maps: Score, total: Score}
     */
    public function get()
    {
        $statistics = [
            "byRace" => [
                "h" => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ],
                "o" => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ],
                "u" => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ],
                "n" => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ]
            ],
            "total" => new Score(0, 0),
            "maps" => new Score(0, 0)
        ];

        foreach ($this->matches as $matchx) {
            $score = $matchx->score;
            $statistics['maps']->wins += $score->wins;
            $statistics['maps']->loses += $score->loses;
            $statistics['byRace'][$matchx->enemy->race]['maps']->wins += $score->wins;
            $statistics['byRace'][$matchx->enemy->race]['maps']->loses += $score->loses;
            if ($score->wins > $score->loses) {
                $statistics['byRace'][$matchx->enemy->race]['total']->wins++;
                $statistics['total']->wins++;
            } elseif ($score->wins < $score->loses) {
                $statistics['byRace'][$matchx->enemy->race]['total']->loses++;
                $statistics['total']->loses++;
            }
        }

        return $statistics;
    }
}