<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBadge extends Component
{
    public $status;
    public $pill;
    public $icon;
    
    public function __construct($status = 'active', $pill = true, $icon = null)
    {
        $this->status = $status;
        $this->pill = $pill;
        $this->icon = $icon;
    }
    
    public function render(): View|Closure|string
    {
        return view('components.status-badge');
    }
}