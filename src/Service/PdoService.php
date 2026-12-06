<?php

namespace Dreamstats\Service;

use Dreamstats\Exception\InsertedIdIsNotIntegerException;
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
     * @param ?string $sequence
     * @return int
     */
    protected function insertWithGeneratedId(string $table, array $values, ?string $sequence = null): int
    {
        $columns = array_keys($values);
        $columnList = implode(', ', $columns);
        $placeholders = implode(', ', array_map(static fn(string $column) => ':' . $column, $columns));

        if ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $sql = sprintf(
                'INSERT INTO %1$s (id, %2$s) SELECT COALESCE(MAX(id), 0) + 1, %3$s FROM %1$s',
                $table,
                $columnList,
                $placeholders
            );
            $this->pdo->prepare($sql)->execute($values);

            $statement = $this->pdo->prepare(sprintf('SELECT id FROM %s WHERE rowid = :rowid', $table));
            $statement->execute(['rowid' => $this->pdo->lastInsertId()]);

            return $this->toInt($statement->fetchColumn());
        }

        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $table, $columnList, $placeholders);
        $this->pdo->prepare($sql)->execute($values);

        $id = $sequence === null ? $this->pdo->lastInsertId() : $this->pdo->lastInsertId($sequence);
        return $this->toInt($id);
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
        $player->race = $row[$prefix . 'race'];
        $player->isFromDreams = isset($row[$prefix . 'is_from_dreams']) && $row[$prefix . 'is_from_dreams'];

        return $player;
    }
}
