<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserProductCard extends Component
{
    public $title;
    public $salePrice;
    public $originalPrice;
    public $rating;
    public $ratingCount;
    public $imageUrl;
    public $link;

    public function __construct($title, $salePrice, $originalPrice, $rating, $ratingCount, $imageUrl, $link)
    {
        $this->title = $title;
        $this->salePrice = $salePrice;
        $this->originalPrice = $originalPrice;
        $this->rating = $rating;
        $this->ratingCount = $ratingCount;
        $this->imageUrl = $imageUrl;
        $this->link = $link;
    }

    public function render()
    {
        return view('components.user-product-card');
    }
}
