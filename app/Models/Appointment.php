<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
//base ka sa unsa gi butang nimo sa models table
           protected $fillable = ['service_id',
                                  'customer_name',
                                  'customer_contact',
                                  'appointment_date',
                                  'appointment_time'];

            public function service()
            {
                        return $this->belongsTo(Service::class);
            }
// since connected siya sa payment, dapat ma connect siya like sa mysql. tas kani kay one to one ra siya sa payment
             public function payment()
             {
                     return $this->hasOne(Payment::class);
             }
}
