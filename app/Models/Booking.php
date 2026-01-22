<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'booked_by',
        'email',
        'contact_number',  
        'event_name',
        'event_venue',
        'booking_date',
        'time_start',
        'time_end',
        'purpose_of_event',
        'office_id',
        'photo',
    ];

    public function office()
    {
        return $this->belongsTo(Office::class);
    }
}
