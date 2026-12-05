<?php

namespace Dreamstats\Model;
class Event
{
    public int $id;
    public string $name;
    public string $date;

    public function __toString()
    {
        return sprintf('%s (%s)', $this->name, $this->date);
    }
}
