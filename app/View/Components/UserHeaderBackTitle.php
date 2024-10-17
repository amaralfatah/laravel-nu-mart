<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserHeaderBackTitle extends Component
{
    public $backUrl;
    public $title;
    public $onClick;

    /**
     * Create a new component instance.
     *
     * @param string $backUrl
     * @param string $title
     * @param string|null $onClick
     */
    public function __construct($backUrl = '#', $title = 'Dashboard', $onClick = null)
    {
        $this->title = $title;
        $this->onClick = $onClick;

        // Prioritaskan onClick, jika ada maka backUrl akan diabaikan
        $this->backUrl = $onClick ? null : $backUrl;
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