<?php

namespace App\Enum;

enum ProviderType: string
{
    case HOTEL = 'Hotel';
    case CRUCERO = 'Crucero';
    case ESQUI = 'Estación de Esquí';
    case PARQUE = 'Parque Temático';
}
