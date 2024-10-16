<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserHeaderBackTitle extends Component
{
    public $backUrl;
    public $title;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($backUrl, $title)
    {
        $this->backUrl = $backUrl;
        $this->title = $title;


    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.user-header-back-title');
    }
}

// pindah ke halman sebelumnya :backUrl="url()->previous()"