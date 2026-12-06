<?php

namespace Dreamstats\Exception;

use RuntimeException;

class InsertedIdIsNotIntegerException extends RuntimeException
{
    public function __construct(mixed $id)
    {
        $strValue = json_encode($id);
        parent::__construct(sprintf('Inserted ID "%s" is not an integer (given type: %s).', $strValue, gettype($id)));
    }
}
