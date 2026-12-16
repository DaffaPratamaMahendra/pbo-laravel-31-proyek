<?php

namespace App\Exceptions;

use InvalidArgumentException;

class InvalidProgressException extends InvalidArgumentException
{
    public function __construct(int $progress)
    {
        parent::__construct(
            "Progres {$progress}% tidak valid. Progres harus berada antara 0 sampai 100."
        );
    }
}
