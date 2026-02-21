<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = ['name'];
    public function services()
    {
        return $this->hasMany(Service::class);
    }
    public function statusHistories()
    {
        return $this->hasMany(ServiceStatusHistory::class);
    }
}
