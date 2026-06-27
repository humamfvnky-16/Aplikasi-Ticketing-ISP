<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'address', 'phone', 'service_type'];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
