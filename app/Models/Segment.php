<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Segment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'service_id'
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeServices($query, $services)
    {
        if (count($services) > 0) {
            $query->whereIn('service_id', $services);
        }

        return $query;
    }

    public function scopeService($query, $serviceId)
    {
        if (!empty($serviceId)) {
            $query->where('service_id', $serviceId);
        }

        return $query;
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function scopeId($query, $id)
    {
        if ($id) {
            $query->where('id', $id);
        }

        return $query;
    }
}
