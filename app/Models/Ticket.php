<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $with = ['flight', "user"];
    
    protected static function booted()
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->booking_reference)) {
                $ticket->booking_reference = (string) Str::uuid();
            }
        });
    }

    public function getStatusAttribute($value)
    {
        switch ($value) {
            case 0:
                return "pending";
                break;
            case 1:
                return "approved";
                break;

            case 2:
                return "cancelled";
                break;

            default:
                return "not defined";
                break;
        }
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
