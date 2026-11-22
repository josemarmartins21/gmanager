<?php

namespace App\Enums;


enum StockMovmentNote: string
{
    case Quebra_Vasilhame = 'Quebra de vasilhame cheio';
    case Cerveja_Choca = 'Cerveja choca';
    case Adjustment = 'Consumo interno';
    case In = 'Compra de reposição';
}