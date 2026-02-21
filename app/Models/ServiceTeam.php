<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTeam extends Model
{
    protected $fillable = ['name', 'man_power', 'current_job_counts', 'available_job_counts'];
     protected $attributes = [
        'current_job_counts' => 0,
        'available_job_counts' => 0,
    ];

    public function services()
    {        return $this->hasMany(Service::class);
    }
     public function users()
    {
        return $this->hasMany(User::class);
    }
    public function incrementJobCounts()
    {
        $this->increment('current_job_counts');
        $this->decrement('available_job_counts');
    }

    public function decrementJobCounts()
    {
        $this->decrement('current_job_counts');
        $this->increment('available_job_counts');
    }
}
