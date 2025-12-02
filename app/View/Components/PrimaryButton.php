<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PrimaryButton extends Component
{
    public $type;
    public $size;
    public $outline;
    public $icon;
    
    public function __construct($type = 'button', $size = 'md', $outline = false, $icon = null)
    {
        $this->type = $type;
        $this->size = $size;
        $this->outline = $outline;
        $this->icon = $icon;
    }
    
    public function render(): View|Closure|string
    {
        return view('components.primary-button');
    }
}