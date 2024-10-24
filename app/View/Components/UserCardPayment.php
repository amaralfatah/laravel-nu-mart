<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserCardPayment extends Component
{
    public $status;
    public $date;
    public $badgeClass;
    public $total;
    public $route;
    public $name;
    public $variant;
    public $price;
    public $image;

    public function __construct($status, $date, $badgeClass, $total, $route, $name, $variant, $price, $image)
    {
        $this->status = $status;
        $this->date = $date;
        $this->badgeClass = $badgeClass;
        $this->total = $total;
        $this->route = $route;
        $this->name = $name;
        $this->variant = $variant;
        $this->price = $price;
        $this->image = $image;
    }

    public function render()
    {
        return view('components.user-card-payment');
    }
}
