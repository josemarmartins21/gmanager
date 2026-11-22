<?php

namespace App\Exceptions;

use Exception;

class InvalidProductPriceException extends Exception
{
    public function __construct()
    {
        parent::__construct("O preço da caixa deve ser maior ou igual ao preço do produto");
    }
}
