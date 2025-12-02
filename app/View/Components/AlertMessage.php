<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AlertMessage extends Component
{
    public $type;
    public $dismissible;
    public $icon;
    
    public function __construct($type = 'info', $dismissible = true, $icon = null)
    {
        $this->type = $type;
        $this->dismissible = $dismissible;
        $this->icon = $icon;
    }
    
    public function render(): View|Closure|string
    {
        return view('components.alert-message');
    }
}