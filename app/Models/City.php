<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];

    protected $with = ['country:id,name'];

    public function country()
    {
        return $this->belongsTo(Country::class)->withTrashed();
    }

    /**
     * Check if this city is in Nepal
     * 
     * @return bool
     */
    public function isInNepal()
    {
        return $this->country && $this->country->name === 'Nepal';
    }

    /**
     * Get airports in this city
     */
    public function airports()
    {
        return $this->hasMany(Airport::class);
    }
}
