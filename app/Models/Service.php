<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
     protected $fillable = [ 'name',
                           'price',
                           'duration',
                           'description',];
// since ang service is connected sa appointment, dapat ma connect siya. Pero dapat kabalo ka kung unsa iya relationship if one to many siya etc. Panghuta sa ai kung unsa unsa ang mga relation diria

       public function appointments()
       {
          return $this->hasMany(Appointment::class);
       }
}