<?php

namespace Kasparsb\Ui\Examples;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class InvoicesTable
{

    public function colDon($row) {
        return '|'.data_get($row, 'don').'|';
    }

}
