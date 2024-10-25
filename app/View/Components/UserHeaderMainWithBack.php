<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserHeaderMainWithBack extends Component
{
    public $action;
    public $href;

    public function __construct($action = '#', $href = null)
    {
        $this->action = $action;
        $this->href = $href;
    }

    public function render()
    {
        return view('components.user-header-main-with-back');
    }
}