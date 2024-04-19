<?php

namespace App\Observers;

use App\Models\Client;

class ClientObserver
{
    public function created(Client $client): void
    {

    }

    public function updated(Client $client): void
    {
    }

    public function deleting(Client $client): void
    {
        $client->companies()->detach();
    }

    public function deleted(Client $client): void
    {
    }
}
