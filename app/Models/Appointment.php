<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['cliente_id','funcionario_id','service_id','inicio','fim','status'];

    public function service() { return $this->belongsTo(Service::class,'service_id'); }
    public function cliente() { return $this->belongsTo(User::class,'cliente_id'); }
    public function funcionario() { return $this->belongsTo(User::class,'funcionario_id'); }
}
