<?php

namespace App\Observers;

use App\Models\Sale;

class SalesObserver
{
    public function created(Sale $sale): void
    {

    }

    public function updated(Sale $sale): void
    {
    }

    public function deleting(Sale $sale): void
    {
        $sale->searchConditions()->each(fn ($condition) => $condition->delete());
    }

    public function deleted(Sale $sale): void
    {
    }
}
