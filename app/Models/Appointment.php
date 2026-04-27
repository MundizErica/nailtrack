<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'customer_name', 'customer_contact', 'service_id', 'scheduled_at'
    ];

    protected $casts = ['scheduled_at' => 'datetime'];

    public function service() {
        return $this->belongsTo(Service::class);
    }

    public function payment() {
        return $this->hasOne(Payment::class);
    }

}
