<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UserHeaderMainWithBack extends Component
{
    public $action;
    public $backRoute;

    public function __construct($action = '#', $backRoute = 'user.dashboard')
    {
        $this->action = $action;
        $this->backRoute = $backRoute;
    }

    public function render()
    {
        return view('components.user-header-main-with-back');
    }
}
