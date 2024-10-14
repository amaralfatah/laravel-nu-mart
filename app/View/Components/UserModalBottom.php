<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserModalBottom extends Component
{
    public $title;
    public $hasFooter;
    public $id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($title, $hasFooter = false, $id = 'customModal')
    {
        $this->title = $title;
        $this->hasFooter = $hasFooter;
        $this->id = $id; // This allows you to pass a dynamic ID
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-modal-bottom');
    }
}