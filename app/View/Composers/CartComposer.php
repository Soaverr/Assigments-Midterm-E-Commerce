<?php

namespace App\View\Composers;

use App\Services\CartService;
use Illuminate\View\View;

class CartComposer
{
    public function __construct(protected CartService $cartService) {}

    public function compose(View $view): void
    {
        $view->with('cartCount', $this->cartService->count());
    }
}
