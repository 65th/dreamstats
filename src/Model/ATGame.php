<?php


namespace Dreamstats\Model;


class ATGame
{
    public int $id;
    public Race $p1Race;
    public Race $p2Race;
    public Race $op1Race;
    public Race $op2Race;
    public string $map;
    public bool $win;

    public function __construct(int $id, Race $p1Race, Race $p2Race, Race $op1Race, Race $op2Race, string $map, bool $win)
    {
        $this->id = $id;
        $this->p1Race = $p1Race;
        $this->p2Race = $p2Race;
        $this->op1Race = $op1Race;
        $this->op2Race = $op2Race;
        $this->map = $map;
        $this->win = $win;
    }
}