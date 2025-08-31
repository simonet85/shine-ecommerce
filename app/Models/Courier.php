<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'vehicle_type',
        'vehicle_number',
        'status',
        'availability',
    ];

    protected $casts = [
        'availability' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-red-100 text-red-800',
            'on_delivery' => 'bg-blue-100 text-blue-800',
        ];

        return $statuses[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}
