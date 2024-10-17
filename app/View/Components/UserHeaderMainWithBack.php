<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserHeaderMainWithBack extends Component
{
    public $action;
    public $backRoute;
    public $onClick;

    public function __construct($action = '#', $backRoute = '#', $onClick = null)
    {
        $this->action = $action;
        $this->onClick = $onClick;

        // Jika onClick tersedia, abaikan backRoute
        $this->backRoute = $onClick ? null : $backRoute;
    }

    public function render()
    {
        return view('components.user-header-main-with-back');
    }
}