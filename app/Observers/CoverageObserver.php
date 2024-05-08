<?php

namespace App\Observers;

use App\Models\Coverage;

class CoverageObserver
{
    public function deleting(Coverage $coverage): void
    {
        $coverage->companies()->detach();
        $coverage->supplierRequests()->detach();
    }
}
