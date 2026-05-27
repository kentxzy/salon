<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
//unsa tong gi butang nimo payment table model
             protected $fillable = ['appointment_id', 
                                  'amount',
                                  'payment_status'];
//since connected ni siya sa appointment, need nato siya ih connect kung isa iyang relationship sa appointment. kini siya nga payment kay belongs to one specific appointment
             public function appointment()
             { 
                           return $this->belongsTo(Appointment::class);
              }
}


