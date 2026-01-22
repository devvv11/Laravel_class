<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormGroup extends Component
{
    public $label;
    public $name;
    public $type;
    public $options;
    public function __construct($label, $name, $type = 'text', $options = [])
    {
        $this->label = $label;
        $this->name = $name;
        $this->type = $type;
        $this->options = $options;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-group');
    }
}
