<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserProductCard extends Component
{
    public $id; // Add this line
    public $title;
    public $salePrice;
    public $originalPrice;
    public $rating;
    public $ratingCount;
    public $imageUrl;
    public $link;
    public $isFavorite;

    public function __construct(
        $id, // Add this parameter
        $title,
        $salePrice,
        $originalPrice,
        $rating,
        $ratingCount,
        $imageUrl,
        $link,
        $isFavorite = false
    ) {
        $this->id = $id; // Initialize the id property
        $this->title = $title;
        $this->salePrice = $salePrice;
        $this->originalPrice = $originalPrice;
        $this->rating = $rating;
        $this->ratingCount = $ratingCount;
        $this->imageUrl = $imageUrl;
        $this->link = $link;
        $this->isFavorite = $isFavorite;
    }

    public function render()
    {
        return view('components.user-product-card');
    }
}