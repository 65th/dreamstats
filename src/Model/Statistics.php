<?php

namespace Dreamstats\Model;
class Statistics
{

    /**
     * @var SoloMatch[]
     */
    private $matches;

    /**
     * Statistics constructor.
     * @param SoloMatch[] $matches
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
                Race::HUMAN->value => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ],
                Race::ORC->value => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ],
                Race::UNDEAD->value => [
                    "total" => new Score(0, 0),
                    "maps" => new Score(0, 0)
                ],
                Race::NIGHT_ELF->value => [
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
            $race = $matchx->enemy->race->value;
            $statistics['byRace'][$race]['maps']->wins += $score->wins;
            $statistics['byRace'][$race]['maps']->loses += $score->loses;
            if ($score->wins > $score->loses) {
                $statistics['byRace'][$race]['total']->wins++;
                $statistics['total']->wins++;
            } elseif ($score->wins < $score->loses) {
                $statistics['byRace'][$race]['total']->loses++;
                $statistics['total']->loses++;
            }
        }

        return $statistics;
    }
}