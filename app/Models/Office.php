<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class Office extends Model
{
    use HasFactory;

    protected $fillable = [
        'office_name',
        'description',
    ];

    /**
     * One Office has many Bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
