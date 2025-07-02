<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Specialty extends Model
{
    protected $table = 'specialtys';
    
    public $timestamps = false;
    protected $fillable = ['name'];

    public function doctors() { 
        return $this->belongsToMany(Doctor::class, 'doctor_specialty'); 
    }

}
