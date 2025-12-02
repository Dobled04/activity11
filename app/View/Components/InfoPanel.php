<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InfoPanel extends Component
{
    public $title;
    public $icon;
    public $color;
    
    public function __construct($title = null, $icon = null, $color = null)
    {
        $this->title = $title;
        $this->icon = $icon;
        $this->color = $color;
    }
    
    public function render(): View|Closure|string
    {
        return view('components.info-panel');
    }
}