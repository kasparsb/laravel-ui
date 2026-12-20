<?php

namespace Kasparsb\Ui\Examples\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public $casts = [
        'date' => 'date',
    ];
}
