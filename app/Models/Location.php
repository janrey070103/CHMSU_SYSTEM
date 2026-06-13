<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['campus', 'building', 'room'];

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }
}
