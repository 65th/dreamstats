<?php

namespace Dreamstats\Service;

use Dreamstats\Exception\InsertedIdIsNotIntegerException;
use Dreamstats\Model\Race;
use Dreamstats\Model\Player;
use PDO;

abstract class PdoService
{
    /**
     * @var PDO
     */
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @param string $table
     * @param array<string, mixed> $values
     * @return int
     */
    protected function insertWithGeneratedId(string $table, array $values): int
    {
        $columns = array_keys($values);
        $columnList = implode(', ', $columns);
        $placeholders = implode(', ', array_map(static fn(string $column) => ':' . $column, $columns));
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $table, $columnList, $placeholders);
        $this->pdo->prepare($sql)->execute($values);
        return $this->toInt($this->pdo->lastInsertId());
    }

    private function toInt(mixed $generatedId): int
    {
        if (!ctype_digit(strval($generatedId))) {
            throw new InsertedIdIsNotIntegerException($generatedId);
        }

        return (int) $generatedId;
    }

    /**
     * @param array<string, mixed> $row
     * @param string $prefix
     * @return Player
     */
    protected function extractPlayer(array $row, string $prefix = ""): Player
    {
        $player = new Player();
        $player->id = (int) $row[$prefix . 'id'];
        $player->nickname = $row[$prefix . 'nickname'];
        $player->country = $row[$prefix . 'country'];
        $player->race = Race::from($row[$prefix . 'race']);
        $player->isFromDreams = isset($row[$prefix . 'is_from_dreams']) && $row[$prefix . 'is_from_dreams'];

        return $player;
    }
}
