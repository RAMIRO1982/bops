<?php

namespace App\Observers;

use App\Models\Product;

class ProductObserver
{
    public function created(Product $product): void
    {

    }

    public function updated(Product $product): void
    {
    }

    public function deleting(Product $product): void
    {
        $product->companies()->detach();
    }

    public function deleted(Product $product): void
    {
    }
}
