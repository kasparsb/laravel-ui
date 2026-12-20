<?php

namespace Kasparsb\Ui\Examples\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use Kasparsb\Ui\Helpers;

class ProductsFieldSelect extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        app(Helpers::class)->registerFieldSelectOptionsRoute('products');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.products-field-select');
    }
}
