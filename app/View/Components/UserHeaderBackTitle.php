<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserHeaderBackTitle extends Component
{
    public $href;
    public $title;

    /**
     * Create a new component instance.
     *
     * @param string $backUrl
     * @param string $title
     * @param string|null $onClick
     */
    public function __construct($href = '#', $title = 'Dashboard')
    {
        $this->href = $href;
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