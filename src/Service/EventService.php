<?php

namespace Dreamstats\Service;

use Dreamstats\Model\Event;
use PDO;

class EventService extends PdoService
{
    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare("DELETE FROM event WHERE id = :id");
        $statement->execute([':id' => $id]);
    }

    public function insert(Event $event): void
    {
        $this->insertWithGeneratedId('event', ['name' => $event->name, 'date' => $event->date]);
    }

    /** @return Event[] */
    public function findAll(): array
    {
        $query = "SELECT * FROM event ORDER BY id DESC";
        $statement = $this->pdo->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, Event::class);
    }

    public function findById(int $id): ?Event
    {
        $sql = "SELECT * FROM event WHERE id = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        $result = $statement->fetchAll(PDO::FETCH_CLASS, Event::class);
        return $result[0] ?? null;
    }
}
