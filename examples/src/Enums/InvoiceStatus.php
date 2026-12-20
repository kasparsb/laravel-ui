<?php

namespace Kasparsb\Ui\Examples\Enums;

enum InvoiceStatus: String
{
    case Temp = 'Temporary';
    case InProgress = 'In progress';
    case Completed = 'Pabeigts';
}

// enum InvoiceStatus
// {
//     case Temp;
//     case InProgress;
//     case Completed;
// }