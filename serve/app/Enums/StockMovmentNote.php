<?php

namespace App\Enums;


enum StockMovmentNote: string
{
    case In = 'Compra de reposição';
    case Adjustment = 'Consumo interno';
    case Cerveja_Choca = 'Cerveja choca';
    case Quebra_Vasilhame = 'Quebra de vasilhame cheio';
    case Produto_Danificado = 'Produto danificado';
    case Gasosa_Sem_Gas = 'Gasosa sem gás';
    case Cerveja_Quente = 'Cerveja fora da temperatura adequada';
    case Sumo_Vencido = 'Sumo vencido';
    case Gasosa_Vencida = 'Gasosa vencida';
    case Produto_Vencido = 'Produto vencido';
    case Cigarro_Danificado = 'Cigarro ou embalagem danificada';
    case Sumo_Danificado = 'Sumo com embalagem danificada';
    case Vinho_Alterado = 'Vinho com sabor ou qualidade alterada';
    case Vinho_Danificado = 'Vinho com embalagem danificada';
    case Devolucao_Fornecedor = 'Devolução ao fornecedor';
}
