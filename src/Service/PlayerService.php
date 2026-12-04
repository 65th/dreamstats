<?php

namespace Dreamstats\Service;

use Dreamstats\Model\Player;
use PDO;

class PlayerService extends PdoService
{
    /**
     * @param $onlyFromDreams
     * @return Player[]
     */
    public function findAll($onlyFromDreams = false)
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

    public function findById($id)
    {
        $sql = "SELECT * FROM player WHERE id = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        $result = $statement->fetchAll();

        return $this->buildPlayer($result);
    }

    public function findByName($name) {
        $sql = 'SELECT * FROM player WHERE nickname = :nickname';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nickname' => $name]);
        $result = $stmt->fetchAll();

        return $this->buildPlayer($result);
    }

    public function insert(Player $player)
    {
        $options = $this->resolvePlayerOptions($player);
        unset($options['id']);
        $player->id = $this->insertWithGeneratedId('player', [
            'nickname' => $options[':nickname'],
            'race' => $options[':race'],
            'country' => $options[':country'],
            'is_from_dreams' => $options[':isFromDreams'],
        ], 'player_id_seq');
    }

    public function update(Player $player)
    {
        $sql = "UPDATE player SET nickname = :nickname, race = :race, country = :country, is_from_dreams = :isFromDreams
                WHERE id = :id";
        $this->pdo->prepare($sql)->execute($this->resolvePlayerOptions($player));
    }

    private function resolvePlayerOptions(Player $player)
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
     * @param array $result
     * @return Player|null
     */
    public function buildPlayer(array $result)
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