<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    protected $guarded = [];
    
    protected $with = ['city:id,name,country_id'];

    public function city()
    {
        return $this->belongsTo(City::class)->withTrashed();
    }

    /**
     * Get the country through the city relationship
     */
    public function country()
    {
        return $this->hasOneThrough(
            Country::class,
            City::class,
            'id',           // Foreign key on cities table
            'id',           // Foreign key on countries table
            'city_id',      // Local key on airports table
            'country_id'    // Local key on cities table
        );
    }
}
