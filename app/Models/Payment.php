<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['appointment_id','valor','status','metodo','transacao_id'];

    public function appointment() { return $this->belongsTo(Appointment::class,'appointment_id'); }
}
