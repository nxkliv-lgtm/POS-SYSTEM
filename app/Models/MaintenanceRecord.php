<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'asset_name',
        'maintenance_type',
        'description',
        'cost',
        'status',
        'scheduled_date',
        'completed_date',
        'service_provider',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'scheduled_date' => 'date',
            'completed_date' => 'date',
        ];
    }
}
