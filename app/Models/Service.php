<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'latitude',
        'longitude',
        'service_type_id',
        'status_id',
        'service_team_id',
        'description'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function serviceTeam()
    {
        return $this->belongsTo(ServiceTeam::class);
    }
    public function statusHistories()
    {
        return $this->hasMany(ServiceStatusHistory::class)->latest();
    }
}
