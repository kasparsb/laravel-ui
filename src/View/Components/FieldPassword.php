<?php

namespace Kasparsb\Ui\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Http\Request;
use Kasparsb\Ui\Traits\Menuable;
use Kasparsb\Ui\ComponentWithError;
use Kasparsb\Ui\ComponentWithLengthLimits;
use Kasparsb\Ui\ComponentWithRequestOldValue;


class FieldPassword extends Component
{
    use Menuable;
    use ComponentWithError;
    use ComponentWithLengthLimits;
    use ComponentWithRequestOldValue;

    public function __construct(
        public $label='',
        public $name='',
        // Lauka vārds modelī? Tas ir gadījumā, ja field name atšķiras no model name
        public $nameModel='',
        public $value='',
        public $description='',
        public $placeholder='',
        public $model=null,
        public $disabled=false,
        public $readonly=false,
        // HTML maxlength/minlength. Tikai nenegatīvs vesels skaitlis, citādi atribūts netiek renderēts (spec: vērtība tiek ignorēta)
        public $maxLength=null,
        public $minLength=null,

        public $errorMessage='',
        public $hasError=false,
        // Laravel errors, nevar likt tipu, jo tad tas tiks izvilkts no container un būs tukšs
        public $errors=null,

        // No šī ņems vērtību, kura tika iepostēta
        public ?Request $request=null,

        public $menu = '',
        public $menuShow = '',
        public $menuFocus=false, // ko iefokusēt, kad menu atveras. Default pats menu | firstFocusable | querySelector
        /**
         * Tukšs string nozīmē, ka vajag slēpt automātiski
         * onclick.outside
         * onfocusout
         * boolean false nozīmē, ka nevajag automātiski slēpt
         *     explicitly ar menuHide="{menuName}" tiks aizvērts
         */
        public $menuHide = null,
        public $menuResetForm = false,

        /**
         * Custom position coordinates
         * *Skatīties DropdownMenu aprakstu par to kā veidojas koordinātes
         */
        public $menuPositionX = false,
        public $menuPositionY = false,
        public $menuPositionDir = null,
        public $menuPositionXOffset = false,
        public $menuPositionYOffset = false,
        // Elements pret kuru pozicionēt ir pati poga
        public $menuPositionAt = '',
        // Dir tiek ņemts no Dropdown defaults
        public $menuPositionAtDir = 'left bottom',
    )
    {
        if (!$this->setOldValue()) {
            if ($this->model) {
                $this->value = $this->model->{$this->nameModel ? $this->nameModel : $this->name};
            }
        }

        $this->setError();

        $this->setMenuDefaults();

        $this->setLengthLimits();
    }

    public function render(): View|Closure|string
    {
        return view('ui::components.field-password');
    }
}
