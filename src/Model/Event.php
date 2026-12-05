<?php

namespace Dreamstats\Model;
class Event
{
    public $id;
    public $name;
    public $date;

    public function __toString()
    {
        return sprintf('%s (%s)', $this->name, $this->date);
    }
}
