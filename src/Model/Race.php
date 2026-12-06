<?php

namespace Dreamstats\Model;

enum Race: string
{
    case HUMAN = 'h';
    case ORC = 'o';
    case UNDEAD = 'u';
    case NIGHT_ELF = 'n';
    case RANDOM = 'r';
}
