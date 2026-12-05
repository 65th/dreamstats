<?php

namespace Dreamstats\Service;

use Dreamstats\Model\Player;
use PDO;

class PlayerService extends PdoService
{
    /**
     * @param bool $onlyFromDreams
     * @return Player[]
     */
    public function findAll(bool $onlyFromDreams = false): array
    {
        $sql = "SELECT * FROM player";
        if ($onlyFromDreams) {
            $sql .= " WHERE is_from_dreams = :isFromDreams";
        }
        $sql .= " ORDER BY nickname";
        $statement = $this->pdo->prepare($sql);
        if ($onlyFromDreams) {
            $statement->bindValue(':isFromDreams', true, PDO::PARAM_BOOL);
        }
        $statement->execute();
        $result = $statement->fetchAll();
        $players = [];
        foreach ($result as $row) {
            $player = $this->extractPlayer($row, "");
            $players[] = $player;
        }

        return $players;
    }

    public function findById(int $id): ?Player
    {
        $sql = "SELECT * FROM player WHERE id = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        $result = $statement->fetchAll();

        return $this->buildPlayer($result);
    }

    public function findByName(string $name): ?Player {
        $sql = 'SELECT * FROM player WHERE nickname = :nickname';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nickname' => $name]);
        $result = $stmt->fetchAll();

        return $this->buildPlayer($result);
    }

    public function insert(Player $player): void
    {
        $options = $this->resolvePlayerOptions($player);
        unset($options['id']);
        $id = $this->insertWithGeneratedId('player', [
            'nickname' => $options[':nickname'],
            'race' => $options[':race'],
            'country' => $options[':country'],
            'is_from_dreams' => $options[':isFromDreams'],
        ], 'player_id_seq');
        $player->id = $id === false ? null : (int) $id;
    }

    public function update(Player $player): void
    {
        $sql = "UPDATE player SET nickname = :nickname, race = :race, country = :country, is_from_dreams = :isFromDreams
                WHERE id = :id";
        $this->pdo->prepare($sql)->execute($this->resolvePlayerOptions($player));
    }

    /** @return array<string, int|string|bool|null> */
    private function resolvePlayerOptions(Player $player): array
    {
        $options = [
            ":nickname" => $player->nickname,
            ":race" => $player->race,
            ":country" => $player->country,
            ":isFromDreams" => $player->isFromDreams
        ];
        if ($player->id) {
            $options['id'] = $player->id;
        }

        return $options;
    }

    /**
     * @param array<int, array<string, mixed>> $result
     * @return Player|null
     */
    public function buildPlayer(array $result): ?Player
    {
        $player = null;
        if ($result) {
            $player = new Player();
            foreach ($result as $row) {
                $player = $this->extractPlayer($row);
            }
        }

        return $player;
    }
}